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
 * Tests of the personal parameters and formulas.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Tests of the personal parameters and formulas.
 *
 * @covers \qtype_cyberlab\local\calc
 * @covers \qtype_cyberlab\local\aes
 */
final class calc_test extends \basic_testcase {
    /**
     * Calculate a formula without parameters.
     *
     * @param string $formula
     * @param array $params
     * @return string|null
     */
    private function calculate(string $formula, array $params = []): ?string {
        return calc::expected(calc::PREFIX . $formula, $params);
    }

    /**
     * AES against FIPS 197 appendix C.1 and NIST SP 800-38A.
     */
    public function test_aes_known_vectors(): void {
        $key = '000102030405060708090a0b0c0d0e0f';
        $plain = '00112233445566778899aabbccddeeff';
        $this->assertSame('69c4e0d86a7b0430d8cdb78070b4c55a', $this->calculate("aesecb('$key', '$plain')"));
        $this->assertSame('89d810e8855ace682d1843d8cb128fe4', $this->calculate("aesround(1, '$key', '$plain')"));
        $this->assertSame('00102030405060708090a0b0c0d0e0f0', $this->calculate("aesround(0, '$key', '$plain')"));
        $this->assertSame('dda97ca4864cdfe06eaf70a0ec0d7191', $this->calculate(
            "aesecb('000102030405060708090a0b0c0d0e0f1011121314151617', '$plain')"
        ));
        $this->assertSame('8ea2b7ca516745bfeafc49904b496089', $this->calculate(
            "aesecb('000102030405060708090a0b0c0d0e0f101112131415161718191a1b1c1d1e1f', '$plain')"
        ));
        $this->assertSame('7649abac8119b246cee98e9b12e9197d', $this->calculate(
            "aescbc('2b7e151628aed2a6abf7158809cf4f3c', '000102030405060708090a0b0c0d0e0f', '6bc1bee22e409f96e93d7e117393172a')"
        ));
    }

    /**
     * Two blocks of ECB are independent, CBC chains them. The same as OpenSSL when it is there.
     */
    public function test_aes_modes_match_openssl(): void {
        if (!function_exists('openssl_encrypt')) {
            $this->markTestSkipped('No OpenSSL.');
        }
        $key = str_repeat('0a1b2c3d', 4);
        $iv = '0f0e0d0c0b0a09080706050403020100';
        $data = str_repeat('00112233445566778899aabbccddeeff', 2);
        foreach (['aesecb', 'aescbc'] as $mode) {
            $formula = $mode === 'aesecb' ? "aesecb('$key', '$data')" : "aescbc('$key', '$iv', '$data')";
            $ours = $this->calculate($formula);
            $theirs = openssl_encrypt(
                hex2bin($data),
                $mode === 'aesecb' ? 'aes-128-ecb' : 'aes-128-cbc',
                hex2bin($key),
                OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
                $mode === 'aesecb' ? '' : hex2bin($iv)
            );
            $this->assertSame(bin2hex($theirs), $ours);
        }
    }

    /**
     * Modular arithmetic, a curve, hashes and RC4 against known values.
     */
    public function test_functions(): void {
        $this->assertSame('10', $this->calculate('modpow(5, 3, 23)'));
        $this->assertSame('4', $this->calculate('modinv(3, 11)'));
        $this->assertSame('6', $this->calculate('gcd(48, 18)'));
        $this->assertSame('3', $this->calculate('mod(-4, 7)'));
        $this->assertSame('6,3', $this->calculate('ecmul(2, 5, 1, 2, 17)'));
        $this->assertSame('10,6', $this->calculate('ecmul(3, 5, 1, 2, 17)'));
        $this->assertSame('O', $this->calculate('ecmul(19, 5, 1, 2, 17)'));
        $this->assertSame('6,3', $this->calculate('ecadd(5, 1, 5, 1, 2, 17)'));
        $this->assertSame('900150983cd24fb0d6963f7d28e17f72', $this->calculate("md5('abc')"));
        $this->assertSame('a9993e364706816aba3e25717850c26c9cd0d89d', $this->calculate('sha1("abc")'));
        $this->assertSame('bbf316e8d940af0ad3', $this->calculate("rc4('4b6579', '506c61696e74657874')"));
        $this->assertSame('QUJD', $this->calculate("b64('ABC')"));
        $this->assertSame('0f', $this->calculate("xor('ff', 'f0')"));
        $this->assertSame('Khoor', $this->calculate("caesar('Hello', 3)"));
        $this->assertSame('7', $this->calculate('(2 + 3) * 4 % 13'));
        $this->assertSame('-3', $this->calculate('-3'));
    }

    /**
     * Wrong formulas are refused and never run anything.
     */
    public function test_bad_formulas(): void {
        foreach (
            ['system(1)', 'modpow(1, 2)', 'modpow(1, 2, 3', '1 +', 'a b', '$x', 'modpow(2, 99999999999, 7)',
                'modinv(2, 4)', '5 / 0', 'aesround(1, "00", "00")', "md5('" . str_repeat('a', 5000) . "')", 'zzz'] as $formula
        ) {
            $this->assertNull($this->calculate($formula), $formula);
        }
        $this->assertFalse(calc::is_valid('calc:system(1)'));
        $this->assertFalse(calc::is_valid('calc:modpow(1, 2)'));
        $this->assertTrue(calc::is_valid('calc:modpow(g, a, p)'));
        $this->assertTrue(calc::is_formula(' calc:1+1'));
        $this->assertFalse(calc::is_formula('42'));
    }

    /**
     * Parameters: the same attempt gives the same values, inside the ranges, and the text shows them.
     */
    public function test_params(): void {
        $text = '<p>p={prime:p:50:250}, g={num:g:2:9}, a={num:a}, a again {num:a}, key {hex:k:16}, word {word:w}</p>';
        $g = new generator('secret', 7, 'nonce');
        $params = calc::params($text, $g);
        $this->assertSame(['p', 'g', 'a', 'k', 'w'], array_keys($params));
        $this->assertTrue(calc::is_prime($params['p']) && $params['p'] >= 50 && $params['p'] <= 250);
        $this->assertGreaterThanOrEqual(2, $params['g']);
        $this->assertLessThanOrEqual(9, $params['g']);
        $this->assertGreaterThanOrEqual(2, $params['a']);
        $this->assertLessThanOrEqual(99, $params['a']);
        $this->assertSame(16, strlen($params['k']));
        $this->assertSame($params, calc::params($text, new generator('secret', 7, 'nonce')));
        $shown = calc::apply($text, $g);
        $this->assertStringContainsString('p=' . $params['p'] . ',', $shown);
        $this->assertStringContainsString('a again ' . $params['a'] . ',', $shown);
        $this->assertStringNotContainsString('{num', $shown);
        $this->assertSame([], calc::params($text, null));
        $this->assertStringContainsString('p=?,', calc::apply($text, null));
        // Many attempts give different values, not one.
        $seen = [];
        for ($i = 0; $i < 20; $i++) {
            $seen[calc::params($text, new generator('secret', 7, 'n' . $i))['a']] = true;
        }
        $this->assertGreaterThan(5, count($seen));
    }

    /**
     * A calculation step with a formula is graded against the personal values.
     */
    public function test_grading_with_formula(): void {
        $text = '<p>Modulus {prime:p:100:250}, base {num:g:2:9}, secret {num:a:2:50}.</p>';
        $steps = [['id' => 'dh', 'type' => 'crypto_calc', 'weight' => 100, 'fields' => [
            ['id' => 'y', 'label' => 'y', 'expected' => 'calc:modpow(g, a, p)', 'tolerance' => 0],
            ['id' => 'inv', 'label' => 'inv', 'expected' => 'calc:modinv(g, p)', 'tolerance' => 0],
        ]]];
        $g = new generator('secret', 3, 'attempt');
        $p = calc::params($text, $g);
        $right = ['step_dh__y' => $this->powmod($p['g'], $p['a'], $p['p']),
            'step_dh__inv' => $this->calculate('modinv(g, p)', $p)];
        $this->assertEqualsWithDelta(1.0, grader::grade($steps, $right, $g, $text)['fraction'], 1e-9);
        $wrong = $right;
        $wrong['step_dh__y'] = (string)(((int)$wrong['step_dh__y'] + 1) % $p['p']);
        $this->assertEqualsWithDelta(0.0, grader::grade($steps, $wrong, $g, $text)['fraction'], 1e-9);
        // Another attempt expects other numbers; without a generator nothing is correct.
        $other = grader::grade($steps, $right, new generator('secret', 3, 'other'), $text);
        $this->assertEqualsWithDelta(0.0, $other['fraction'], 1e-9);
        $this->assertEqualsWithDelta(0.0, grader::grade($steps, $right, null, $text)['fraction'], 1e-9);
        // The text with the placeholders replaced shows the same numbers.
        $this->assertStringContainsString('Modulus ' . $p['p'] . ',', grader::apply_placeholders($text, $steps, $g));
    }

    /**
     * The form accepts a formula only when it reads correctly.
     */
    public function test_form_validation(): void {
        $good = stepform::step_from_row('crypto_calc', 'dh', 100, '', "y=calc:modpow(g, a, p)\nz=12");
        $this->assertSame('calc:modpow(g, a, p)', $good['fields'][0]['expected']);
        $bad = stepform::step_from_row('crypto_calc', 'dh', 100, '', 'y=calc:system(1)');
        $this->assertContains('error_formula', stepform::validate([$bad]));
    }

    /**
     * Modular power of small numbers by repeated multiplication.
     *
     * @param int $base
     * @param int $exp
     * @param int $mod
     * @return string
     */
    private function powmod(int $base, int $exp, int $mod): string {
        $r = 1;
        for ($i = 0; $i < $exp; $i++) {
            $r = ($r * $base) % $mod;
        }
        return (string)$r;
    }
}
