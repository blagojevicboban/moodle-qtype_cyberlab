<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests of the step grader and of the form conversion.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Tests of the step grader and of the form conversion.
 *
 * @covers \qtype_cyberlab\local\grader
 * @covers \qtype_cyberlab\local\stepform
 */
final class grader_test extends \basic_testcase {
    /**
     * A composite question gives partial credit by weight.
     */
    public function test_composite_partial_credit(): void {
        $steps = [
            ['id' => 'exploit', 'type' => 'flag', 'weight' => 50, 'answers' => ['FLAG{x}']],
            ['id' => 'patch', 'type' => 'code_fix_pattern', 'weight' => 50, 'must' => ['prepare\s*\('], 'mustnot' => ['\+\s*\$']],
        ];
        $r = grader::grade($steps, ['step_exploit' => 'flag{X}', 'step_patch' => 'query("a" . $x)'], null);
        $this->assertEqualsWithDelta(0.5, $r['fraction'], 1e-9);
        $this->assertSame(['exploit' => true, 'patch' => false], $r['results']);
        $r = grader::grade($steps, ['step_exploit' => 'flag{X}', 'step_patch' => '$db->prepare("select ?")'], null);
        $this->assertEqualsWithDelta(1.0, $r['fraction'], 1e-9);
        $this->assertEqualsWithDelta(0.0, grader::grade($steps, [], null)['fraction'], 1e-9);
    }

    /**
     * The personal flag is derived per attempt and the challenge decodes back to it.
     */
    public function test_dynamic_flag_and_challenge(): void {
        $g = new generator('secret', 5, 'n1');
        $step = ['id' => 'flag', 'type' => 'dynamic_flag', 'weight' => 100, 'encoding' => 'caesar'];
        $this->assertTrue(grader::check_step($step, ['step_flag' => $g->flag('flag')], $g));
        $this->assertFalse(grader::check_step($step, ['step_flag' => $g->flag('flag')], new generator('secret', 5, 'n2')));
        $this->assertFalse(grader::check_step($step, ['step_flag' => $g->flag('flag')], null));
        $caesar = grader::challenge($g, 'flag', 'caesar');
        $this->assertNotSame($g->flag('flag'), $caesar);
        $this->assertSame($g->flag('flag'), generator::caesar_shift($caesar, -$g->int('shift/flag', 1, 25)));
        $this->assertSame($g->flag('flag'), base64_decode(grader::challenge($g, 'flag', 'base64')));
        $this->assertSame($g->flag('flag'), hex2bin(grader::challenge($g, 'flag', 'hex')));
    }

    /**
     * Placeholders become personal values; unknown ones stay.
     */
    public function test_placeholders(): void {
        $g = new generator('secret', 5, 'n1');
        $steps = [['id' => 'f', 'type' => 'dynamic_flag', 'weight' => 100, 'encoding' => 'hex']];
        $out = grader::apply_placeholders('a {challenge:f} b {ip:att} c {challenge:zz}', $steps, $g);
        $this->assertStringContainsString(bin2hex($g->flag('f')), $out);
        $this->assertStringContainsString($g->ip('ip/att'), $out);
        $this->assertStringContainsString('{challenge:zz}', $out);
        $this->assertSame('a ?', grader::apply_placeholders('a {ip:x}', $steps, null));
        $this->assertStringNotContainsString($g->flag('f'), $out);
    }

    /**
     * Selected items are compared as a set.
     */
    public function test_forensics_select(): void {
        $items = ['203.0.113.7', '03:14'];
        $this->assertTrue(grader::check_set($items, "03:14, 203.0.113.7"));
        $this->assertFalse(grader::check_set($items, '203.0.113.7'));
        $this->assertFalse(grader::check_set($items, '203.0.113.7, 03:14, 1.1.1.1'));
        $this->assertFalse(grader::check_set([], ''));
    }

    /**
     * A calculation needs every field; numbers use the tolerance.
     */
    public function test_crypto_calc(): void {
        $step = ['id' => 'rsa', 'type' => 'crypto_calc', 'weight' => 100, 'fields' => [
            ['id' => 'n', 'expected' => '143', 'tolerance' => 0], ['id' => 'phi', 'expected' => '120', 'tolerance' => 0]]];
        $this->assertTrue(grader::check_step($step, ['step_rsa__n' => '143', 'step_rsa__phi' => ' 120 '], null));
        $this->assertFalse(grader::check_step($step, ['step_rsa__n' => '143'], null));
        $this->assertFalse(grader::check_step($step, ['step_rsa__n' => '143', 'step_rsa__phi' => '121'], null));
        $this->assertTrue(grader::check_value('3.14', '3.1', 0.05));
        $this->assertTrue(grader::check_value('AB cd', 'abCD', 0));
        $this->assertFalse(grader::check_value('', '', 0));
        $this->assertSame(['step_rsa__n', 'step_rsa__phi'], grader::field_names([$step]));
    }

    /**
     * A broken or hostile expression never passes and never throws.
     */
    public function test_patterns_are_safe(): void {
        $this->assertNull(grader::match('(unclosed', 'x'));
        $this->assertFalse(grader::check_patterns(['(unclosed'], [], 'x'));
        $this->assertTrue(grader::match('a~b', 'xa~by'));
        $this->assertNotTrue(grader::match('(a+)+$', str_repeat('a', 5000) . '!'));
        $this->assertFalse(grader::check_patterns([], [], 'code'));
    }

    /**
     * Password policy: length, entropy, classes and the common list.
     */
    public function test_password_policy(): void {
        $step = ['minlength' => 10, 'minentropy' => 60, 'classes' => 3];
        $this->assertFalse(grader::check_password($step, 'password'));
        $this->assertFalse(grader::check_password($step, 'Short1a'));
        $this->assertFalse(grader::check_password($step, 'alllowercaseletters'));
        $this->assertTrue(grader::check_password($step, 'Tr4in-Pl4tform-9'));
        $this->assertGreaterThan(grader::entropy('abc'), grader::entropy('aB3$xyz'));
    }

    /**
     * Rows of the form become steps and back, and the steps are validated.
     */
    public function test_stepform_round_trip_and_validation(): void {
        $rows = [
            ['flag', 'a', 20, 'casesensitive', "FLAG{1}\nFLAG{2}"],
            ['dynamic_flag', 'b', 20, 'hex', ''],
            ['forensics_select', 'c', 20, '', "1.2.3.4\n03:14"],
            ['code_fix_pattern', 'd', 20, '', "+prepare\n-concat"],
            ['crypto_calc', 'e', 10, '', "n=143\nphi=120~0.5"],
            ['password_policy', 'f', 10, '', "minlength=12\nminentropy=70\nclasses=3"],
        ];
        $data = ['steptype' => [], 'stepid' => [], 'stepweight' => [], 'stepoption' => [], 'steptext' => []];
        foreach ($rows as $i => $row) {
            foreach (['steptype', 'stepid', 'stepweight', 'stepoption', 'steptext'] as $k => $name) {
                $data[$name][$i] = $row[$k];
            }
        }
        $steps = stepform::steps_from_data($data);
        $this->assertSame([], stepform::validate($steps));
        $this->assertTrue($steps[0]['casesensitive']);
        $this->assertSame(['prepare'], $steps[3]['must']);
        $this->assertSame(0.5, $steps[4]['fields'][1]['tolerance']);
        foreach ($steps as $i => $step) {
            $row = stepform::row_from_step($step);
            $this->assertSame($rows[$i], [$row['type'], $row['id'], $row['weight'], $row['option'], $row['text']]);
        }
        $json = json_decode(stepform::config_json('appsec_sqli', $steps), true);
        $this->assertSame('cyberlab-v1', $json['schema']);
        $this->assertSame($steps, grader::steps($json));

        $steps[1]['id'] = 'a';
        $this->assertContains('error_stepid', stepform::validate($steps));
        $this->assertContains('error_nosteps', stepform::validate([]));
        $bad = stepform::steps_from_data(['steptype' => ['flag', 'code_fix_pattern'], 'stepid' => ['x', 'y'],
            'stepweight' => [30, 30], 'stepoption' => ['', ''], 'steptext' => ['', '+(oops']]);
        $errors = stepform::validate($bad);
        $this->assertContains('error_weightssum', $errors);
        $this->assertContains('error_stepempty', $errors);
        $this->assertContains('error_pattern', $errors);
    }

    /**
     * Vigenere partner challenge, personal hash crack list, access matrix and ordered steps.
     */
    public function test_pair_hash_matrix_and_order(): void {
        $gen = new generator('secret-salt', 77, 'nonce-pair');
        $flag = $gen->flag('pair');
        $key = $gen->pair_key('pair');
        $cipher = generator::vigenere_shift($flag, $key);
        $this->assertSame($flag, generator::vigenere_shift($cipher, $key, true));

        $steps = [
            ['id' => 'pair', 'type' => 'dynamic_flag', 'weight' => 25, 'encoding' => 'vigenere'],
            ['id' => 'crack', 'type' => 'hash_crack', 'weight' => 25, 'hashtype' => 'sha256salt'],
            ['id' => 'acl', 'type' => 'matrix', 'weight' => 25, 'triples' => ['teacher: grades=w, exams=f', 'student: grades=r']],
            ['id' => 'seq', 'type' => 'order', 'weight' => 25, 'items' => ['recon', 'scan', 'access', 'persist', 'cover']],
        ];
        $this->assertSame([], stepform::validate($steps));

        $text = grader::apply_placeholders('Pair: {challenge:pair} Hashes: {hashes:crack}', $steps, $gen);
        $this->assertStringContainsString($key, $text);
        $this->assertStringContainsString($cipher, $text);
        $this->assertStringNotContainsString($flag, $text);
        $this->assertStringContainsString('alice:', $text);

        $hashes = $gen->hash_list('crack', 'sha256salt');
        $response = [
            'step_pair' => $flag,
            'step_crack' => implode(', ', array_reverse($hashes['passwords'])),
            'step_acl' => "student:grades=r\nteacher:exams=f\nteacher:grades=w\nguest:grades=-",
            'step_seq' => 'recon -> scan -> access -> persist -> cover',
        ];
        $grade = grader::grade($steps, $response, $gen);
        $this->assertEqualsWithDelta(1.0, $grade['fraction'], 1e-6);

        $wrong = $response;
        $wrong['step_seq'] = 'scan -> recon -> access -> persist -> cover';
        $this->assertEqualsWithDelta(0.75, grader::grade($steps, $wrong, $gen)['fraction'], 1e-6);
    }

    /**
     * NTLM, bcrypt and NetNTLMv2 give the same values as filter_cyberlab's crack tool (vectors from its lib/attacks.js
     * and lib/bcrypt.js).
     */
    public function test_windows_and_bcrypt_hashes(): void {
        $this->assertSame('8846f7eaee8fb117ad06bdd830b7586c', generator::ntlm('password'));
        $blob = '0101000000000000c0a8d9e2b4f1d701aa11bb22cc33dd440000000002000800';
        $proof = generator::netntlmv2('Summer2024', 'jmilic', 'FIRMA', '1a2b3c4d5e6f7081', $blob);
        $this->assertSame('383b2bc78c116744b1958ad0bcd11c00', $proof);
        $bcrypt = generator::bcrypt('dragon', 'Qf3kLpXz9mNc1VrS0TbhWe');
        $this->assertSame('$2a$04$Qf3kLpXz9mNc1VrS0TbhWeMyQGP9cdGPOGAH4NL026yxTEEpqHE1.', $bcrypt);
    }

    /**
     * Every hash type makes a personal list in the crack tool's format, and the cracked passwords pass.
     */
    public function test_hash_crack_types(): void {
        $patterns = [
            'md5' => '/^alice:[0-9a-f]{32}$/',
            'ntlm' => '/^alice:[0-9a-f]{32}$/',
            'sha256salt' => '/^alice:[0-9a-f]{6}:[0-9a-f]{64}$/',
            'bcrypt' => '/^alice:[.\/A-Za-z0-9]{21}[.Oeu]:[.\/A-Za-z0-9]{31}$/',
            'netntlmv2' => '/^alice::FIRMA:[0-9a-f]{16}:[0-9a-f]{32}:0101000000000000[0-9a-f]{48}$/',
        ];
        foreach ($patterns as $type => $pattern) {
            $gen = new generator('secret-salt', 78, 'nonce-' . $type);
            $list = $gen->hash_list('crack', $type);
            $this->assertCount(3, $list['lines']);
            $this->assertMatchesRegularExpression($pattern, $list['lines'][0], $type);
            $this->assertSame($list, $gen->hash_list('crack', $type), $type);

            $steps = [['id' => 'crack', 'type' => 'hash_crack', 'weight' => 100, 'hashtype' => $type]];
            $text = grader::apply_placeholders('{hashes:crack}', $steps, $gen);
            $this->assertStringContainsString(htmlspecialchars($list['lines'][1], ENT_QUOTES), $text, $type);
            $right = grader::grade($steps, ['step_crack' => implode("\n", $list['passwords'])], $gen);
            $this->assertEqualsWithDelta(1.0, $right['fraction'], 1e-6, $type);
            $one = grader::grade($steps, ['step_crack' => $list['passwords'][0]], $gen);
            $this->assertEqualsWithDelta(0.0, $one['fraction'], 1e-6, $type);
        }
    }
}
