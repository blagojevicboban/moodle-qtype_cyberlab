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
 * Tests of the per-student generator and the verifier.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Tests of the per-student generator and the verifier.
 *
 * @covers \qtype_cyberlab\local\generator
 * @covers \qtype_cyberlab\local\verifier
 */
final class generator_test extends \basic_testcase {
    /**
     * The same inputs give the same values.
     */
    public function test_deterministic(): void {
        $a = new generator('secret', 7, 'nonce1');
        $b = new generator('secret', 7, 'nonce1');
        $this->assertSame($a->flag('x'), $b->flag('x'));
        $this->assertSame($a->ip('attacker'), $b->ip('attacker'));
        $this->assertMatchesRegularExpression('/^FLAG\{[0-9a-f]{16}\}$/', $a->flag('x'));
    }

    /**
     * Another attempt, question or secret gives another flag.
     */
    public function test_per_student(): void {
        $base = (new generator('secret', 7, 'nonce1'))->flag('x');
        $this->assertNotSame($base, (new generator('secret', 7, 'nonce2'))->flag('x'));
        $this->assertNotSame($base, (new generator('secret', 8, 'nonce1'))->flag('x'));
        $this->assertNotSame($base, (new generator('other', 7, 'nonce1'))->flag('x'));
        $this->assertNotSame($base, (new generator('secret', 7, 'nonce1'))->flag('y'));
    }

    /**
     * Integers stay in range and the Caesar challenge decrypts back.
     */
    public function test_int_and_caesar(): void {
        $g = new generator('secret', 1, 'n');
        for ($i = 0; $i < 50; $i++) {
            $v = $g->int('v' . $i, 3, 9);
            $this->assertGreaterThanOrEqual(3, $v);
            $this->assertLessThanOrEqual(9, $v);
        }
        $c = $g->caesar('Attack at Dawn, 5pm!');
        $this->assertGreaterThanOrEqual(1, $c['shift']);
        $this->assertLessThanOrEqual(25, $c['shift']);
        $this->assertSame('Attack at Dawn, 5pm!', generator::caesar_shift($c['ciphertext'], -$c['shift']));
        $this->assertSame('Khoor', generator::caesar_shift('Hello', 3));
    }

    /**
     * Addresses come from the documentation ranges only.
     */
    public function test_ip_is_documentation_range(): void {
        $g = new generator('secret', 1, 'n');
        for ($i = 0; $i < 20; $i++) {
            $this->assertMatchesRegularExpression('/^(192\.0\.2|198\.51\.100|203\.0\.113)\.\d+$/', $g->ip('ip' . $i));
        }
    }

    /**
     * An empty secret is refused.
     */
    public function test_empty_secret(): void {
        $this->expectException(\coding_exception::class);
        new generator('', 1, 'n');
    }

    /**
     * The flag check ignores case and space and rejects everything else.
     */
    public function test_check_flag(): void {
        $this->assertTrue(verifier::check_flag('FLAG{abc}', '  flag{ABC} '));
        $this->assertFalse(verifier::check_flag('FLAG{abc}', 'FLAG{abd}'));
        $this->assertFalse(verifier::check_flag('FLAG{abc}', ''));
        $this->assertFalse(verifier::check_flag('FLAG{abc}', str_repeat('a', 5000)));
    }

    /**
     * Weights decide the composite grade.
     */
    public function test_composite_fraction(): void {
        $steps = [['id' => 'exploit', 'weight' => 50], ['id' => 'patch', 'weight' => 50]];
        $this->assertEqualsWithDelta(0.5, verifier::composite_fraction($steps, ['exploit']), 1e-9);
        $this->assertEqualsWithDelta(1.0, verifier::composite_fraction($steps, ['exploit', 'patch']), 1e-9);
        $this->assertEqualsWithDelta(0.0, verifier::composite_fraction($steps, []), 1e-9);
        $this->assertEqualsWithDelta(0.0, verifier::composite_fraction([], ['x']), 1e-9);
    }
}
