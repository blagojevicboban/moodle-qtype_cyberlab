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
 * Server side grading of the steps of a CyberLab question.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Grades a composite scenario: every step is checked on the server and the grade is the sum of the weights of the
 * passed steps. The expected values are never sent to the browser.
 *
 * Step definition (a list inside grading.steps of the cyberlab-v1 scenario): id (a-z0-9, starts with a letter),
 * type, weight (whole numbers adding up to 100) and, by type:
 * - flag: answers (list of accepted answers), casesensitive (bool);
 * - dynamic_flag: encoding (caesar, base64 or hex), how the personal flag is shown in the question text;
 * - forensics_select: items (the correct set, the student lists them in any order);
 * - code_fix_pattern: must (regular expressions that all have to match), mustnot (none may match);
 * - crypto_calc: fields (list of id, label, expected, tolerance); expected is a number, a text or, after calc:, a formula
 *   of the personal parameters of the question text (see calc);
 * - password_policy: minlength, minentropy (bits), classes (how many of lower, upper, digit, symbol).
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class grader {
    /** Separator between a step id and a field id in a response variable name. */
    public const FIELD_SEPARATOR = '__';

    /** Encodings of a personal flag. */
    public const ENCODINGS = ['caesar', 'base64', 'hex', 'png'];

    /** Passwords that never pass a password policy. */
    private const COMMON_PASSWORDS = ['password', 'password1', '123456', '12345678', 'qwerty', 'letmein', 'welcome', 'admin',
        'iloveyou', 'dragon', 'monkey', 'abc123', 'summer2024', 'football', 'sunshine'];

    /**
     * The steps of a scenario.
     *
     * @param array $config the cyberlab-v1 scenario
     * @return array[] list of steps
     */
    public static function steps(array $config): array {
        $steps = $config['grading']['steps'] ?? [];
        return is_array($steps) ? array_values(array_filter($steps, 'is_array')) : [];
    }

    /**
     * Names of the response variables of the steps.
     *
     * @param array[] $steps
     * @return string[]
     */
    public static function field_names(array $steps): array {
        $names = [];
        foreach ($steps as $step) {
            $id = (string)($step['id'] ?? '');
            if (($step['type'] ?? '') === 'crypto_calc') {
                foreach ($step['fields'] ?? [] as $field) {
                    $names[] = 'step_' . $id . self::FIELD_SEPARATOR . ($field['id'] ?? '');
                }
            } else {
                $names[] = 'step_' . $id;
            }
        }
        return $names;
    }

    /**
     * Grade a response.
     *
     * @param array[] $steps
     * @param array $response response variables by name
     * @param generator|null $generator the generator of the attempt, null when there is none
     * @param string $text the question text, where the personal parameters are defined
     * @return array ['fraction' => float, 'results' => bool[] by step id]
     */
    public static function grade(array $steps, array $response, ?generator $generator, string $text = ''): array {
        $results = [];
        $passed = [];
        $params = calc::params($text, $generator);
        foreach ($steps as $step) {
            $id = (string)($step['id'] ?? '');
            $ok = self::check_step($step, $response, $generator, $params);
            $results[$id] = $ok;
            if ($ok) {
                $passed[] = $id;
            }
        }
        return ['fraction' => verifier::composite_fraction($steps, $passed), 'results' => $results];
    }

    /**
     * Check one step.
     *
     * @param array $step
     * @param array $response
     * @param generator|null $generator
     * @param array $params the personal parameters of the question text (see calc::params)
     * @return bool
     */
    public static function check_step(array $step, array $response, ?generator $generator, array $params = []): bool {
        $id = (string)($step['id'] ?? '');
        $given = static function (string $name) use ($response): string {
            $value = $response[$name] ?? '';
            return is_string($value) ? substr(trim($value), 0, verifier::MAX_BYTES) : '';
        };
        switch ($step['type'] ?? '') {
            case 'flag':
                return self::check_answers($step['answers'] ?? [], $given('step_' . $id), !empty($step['casesensitive']));
            case 'dynamic_flag':
                return $generator !== null && verifier::check_flag($generator->flag($id), $given('step_' . $id));
            case 'forensics_select':
                return self::check_set($step['items'] ?? [], $given('step_' . $id));
            case 'code_fix_pattern':
                return self::check_patterns($step['must'] ?? [], $step['mustnot'] ?? [], $given('step_' . $id));
            case 'crypto_calc':
                $fields = $step['fields'] ?? [];
                foreach ($fields as $field) {
                    $name = 'step_' . $id . self::FIELD_SEPARATOR . ($field['id'] ?? '');
                    $expected = (string)($field['expected'] ?? '');
                    if (calc::is_formula($expected)) {
                        $expected = (string)calc::expected($expected, $params);
                    }
                    if (!self::check_value($expected, $given($name), (float)($field['tolerance'] ?? 0))) {
                        return false;
                    }
                }
                return count($fields) > 0;
            case 'password_policy':
                return self::check_password($step, $given('step_' . $id));
        }
        return false;
    }

    /**
     * Is the answer one of the accepted answers?
     *
     * @param array $answers
     * @param string $given
     * @param bool $casesensitive
     * @return bool
     */
    public static function check_answers(array $answers, string $given, bool $casesensitive): bool {
        if ($given === '') {
            return false;
        }
        foreach ($answers as $answer) {
            $expected = trim((string)$answer);
            if ($expected === '') {
                continue;
            }
            if ($casesensitive ? hash_equals($expected, $given) : hash_equals(mb_strtolower($expected), mb_strtolower($given))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Split a list the student typed into a sorted set of lower-case items.
     *
     * @param string $text items separated by commas, semicolons, spaces or new lines
     * @return string[]
     */
    public static function to_set(string $text): array {
        $items = preg_split('/[,;\s]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);
        $items = array_values(array_unique($items === false ? [] : $items));
        sort($items);
        return $items;
    }

    /**
     * Is the list of the student exactly the expected set?
     *
     * @param array $expected
     * @param string $given
     * @return bool
     */
    public static function check_set(array $expected, string $given): bool {
        $want = self::to_set(implode(' ', array_map('strval', $expected)));
        return $want !== [] && $want === self::to_set($given);
    }

    /**
     * Do all required patterns match and none of the forbidden ones?
     *
     * @param array $must
     * @param array $mustnot
     * @param string $code
     * @return bool
     */
    public static function check_patterns(array $must, array $mustnot, string $code): bool {
        if ($code === '' || (!$must && !$mustnot)) {
            return false;
        }
        foreach ($must as $pattern) {
            if (self::match((string)$pattern, $code) !== true) {
                return false;
            }
        }
        foreach ($mustnot as $pattern) {
            if (self::match((string)$pattern, $code) !== false) {
                return false;
            }
        }
        return true;
    }

    /**
     * Match a teacher's regular expression (case-insensitive, Unicode) with a small backtracking limit.
     *
     * @param string $pattern the expression without delimiters
     * @param string $subject
     * @return bool|null null when the expression is invalid or too expensive
     */
    public static function match(string $pattern, string $subject): ?bool {
        $limit = ini_set('pcre.backtrack_limit', '20000');
        $result = @preg_match('~' . str_replace('~', '\\~', $pattern) . '~iu', $subject);
        if ($limit !== false) {
            ini_set('pcre.backtrack_limit', $limit);
        }
        return $result === false ? null : $result === 1;
    }

    /**
     * Compare a calculated value: numbers within the tolerance, anything else ignoring case and space.
     *
     * @param string $expected
     * @param string $given
     * @param float $tolerance
     * @return bool
     */
    public static function check_value(string $expected, string $given, float $tolerance): bool {
        $expected = trim($expected);
        if ($expected === '' || $given === '') {
            return false;
        }
        if (is_numeric($expected) && is_numeric($given)) {
            return abs((float)$expected - (float)$given) <= max(0.0, $tolerance) + 1e-9;
        }
        return mb_strtolower(preg_replace('/\s+/u', '', $expected)) === mb_strtolower(preg_replace('/\s+/u', '', $given));
    }

    /**
     * Estimated entropy of a password in bits (length times the size of the character pool it uses).
     *
     * @param string $password
     * @return float
     */
    public static function entropy(string $password): float {
        $pool = 0;
        $pool += preg_match('/[a-z]/', $password) ? 26 : 0;
        $pool += preg_match('/[A-Z]/', $password) ? 26 : 0;
        $pool += preg_match('/[0-9]/', $password) ? 10 : 0;
        $pool += preg_match('/[^a-zA-Z0-9]/', $password) ? 33 : 0;
        return $pool > 0 ? mb_strlen($password) * log($pool, 2) : 0.0;
    }

    /**
     * Does a password meet the policy of a step?
     *
     * @param array $step
     * @param string $password
     * @return bool
     */
    public static function check_password(array $step, string $password): bool {
        if ($password === '' || in_array(mb_strtolower($password), self::COMMON_PASSWORDS, true)) {
            return false;
        }
        if (mb_strlen($password) < (int)($step['minlength'] ?? 8) || self::entropy($password) < (float)($step['minentropy'] ?? 0)) {
            return false;
        }
        $classes = (preg_match('/[a-z]/', $password) ? 1 : 0) + (preg_match('/[A-Z]/', $password) ? 1 : 0)
            + (preg_match('/[0-9]/', $password) ? 1 : 0) + (preg_match('/[^a-zA-Z0-9]/', $password) ? 1 : 0);
        return $classes >= (int)($step['classes'] ?? 1);
    }

    /**
     * The personal flag of a step as it is shown to the student: encoded, never in the clear.
     *
     * @param generator $generator
     * @param string $stepid
     * @param string $encoding one of ENCODINGS
     * @return string
     */
    public static function challenge(generator $generator, string $stepid, string $encoding): string {
        $flag = $generator->flag($stepid);
        switch ($encoding) {
            case 'base64':
                return base64_encode($flag);
            case 'hex':
                return bin2hex($flag);
            case 'png':
                return stego::image($generator, $stepid, get_string('stegoalt', 'qtype_cyberlab'));
            default:
                return generator::caesar_shift($flag, $generator->int('shift/' . $stepid, 1, 25));
        }
    }

    /**
     * Replace the placeholders of the question text: {challenge:stepid} with the personal encoded flag, {ip:name} with
     * a personal address from a documentation range and the personal parameters of calc ({num:a}, {prime:p}, {hex:k},
     * {word:w}). Without a generator they become a question mark.
     *
     * @param string $text question text (HTML)
     * @param array[] $steps
     * @param generator|null $generator
     * @return string
     */
    public static function apply_placeholders(string $text, array $steps, ?generator $generator): string {
        $encodings = [];
        foreach ($steps as $step) {
            if (($step['type'] ?? '') === 'dynamic_flag') {
                $encoding = $step['encoding'] ?? '';
                $encodings[(string)$step['id']] = in_array($encoding, self::ENCODINGS, true) ? $encoding : 'caesar';
            }
        }
        $text = calc::apply($text, $generator);
        return preg_replace_callback('/\{(challenge|ip):([a-z][a-z0-9]{0,15})\}/', function ($m) use ($encodings, $generator) {
            if ($generator === null) {
                return '?';
            }
            if ($m[1] === 'ip') {
                return $generator->ip('ip/' . $m[2]);
            }
            return isset($encodings[$m[2]]) ? self::challenge($generator, $m[2], $encodings[$m[2]]) : $m[0];
        }, $text);
    }
}
