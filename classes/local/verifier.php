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
 * Server side verification of CyberLab answers.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Checks the answer of a student against values the server derives itself.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /** Largest accepted answer in bytes. */
    public const MAX_BYTES = 4096;

    /** Step types of a grading definition. */
    public const STEP_TYPES = ['flag', 'dynamic_flag', 'forensics_select', 'code_fix_pattern', 'crypto_calc', 'password_policy'];

    /**
     * Compare a submitted flag with the expected one, in constant time and ignoring case and surrounding space.
     *
     * @param string $expected
     * @param string $given
     * @return bool
     */
    public static function check_flag(string $expected, string $given): bool {
        $given = trim($given);
        if ($given === '' || strlen($given) > self::MAX_BYTES) {
            return false;
        }
        return hash_equals(strtolower($expected), strtolower($given));
    }

    /**
     * Grade a composite scenario: each step has a weight, the grade is the sum of the weights of the passed steps.
     *
     * @param array $steps list of ['id', 'weight'] from the scenario
     * @param array $passed step ids that passed
     * @return float fraction between 0 and 1
     */
    public static function composite_fraction(array $steps, array $passed): float {
        $total = 0;
        $earned = 0;
        foreach ($steps as $step) {
            $weight = (int)($step['weight'] ?? 0);
            $total += $weight;
            if (in_array($step['id'] ?? null, $passed, true)) {
                $earned += $weight;
            }
        }
        return $total > 0 ? $earned / $total : 0.0;
    }
}
