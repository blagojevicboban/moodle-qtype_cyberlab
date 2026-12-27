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
 * Unit tests for qtype_cyberlab\local\stepform::validate_indexed().
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Tests of per-step validation in stepform.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_cyberlab\local\stepform
 */
final class stepform_test extends \basic_testcase {
    /**
     * Errors are mapped to the exact failing step field rather than always steptype[0].
     */
    public function test_validate_indexed_reports_exact_step(): void {
        $steps = [
            ['id' => 'first', 'type' => 'flag', 'weight' => 50, 'answers' => ['FLAG{ok}'], 'casesensitive' => false],
            ['id' => 'second', 'type' => 'flag', 'weight' => 50, 'answers' => [], 'casesensitive' => false],
        ];
        $errors = stepform::validate_indexed($steps);
        $this->assertArrayHasKey('steptext[1]', $errors);
        $this->assertSame(['error_stepempty'], $errors['steptext[1]']);
        $this->assertArrayNotHasKey('steptext[0]', $errors);
    }

    /**
     * Duplicate step IDs and invalid weight totals report on the corresponding fields.
     */
    public function test_validate_indexed_duplicate_id_and_weight_sum(): void {
        $steps = [
            ['id' => 'dup', 'type' => 'flag', 'weight' => 40, 'answers' => ['a'], 'casesensitive' => false],
            ['id' => 'dup', 'type' => 'flag', 'weight' => 40, 'answers' => ['b'], 'casesensitive' => false],
        ];
        $errors = stepform::validate_indexed($steps);
        $this->assertSame(['error_stepid'], $errors['stepid[1]']);
        $this->assertSame(['error_weightssum'], $errors['stepweight[0]']);
    }
}
