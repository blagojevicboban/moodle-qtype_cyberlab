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
 * Conversion between the rows of the editing form and the grading steps, and validation of the steps.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * The form has one row per step: type, id, weight, an option and a text (one entry per line). This class turns the rows
 * into the step definitions grader understands and back, and reports errors as language string identifiers.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stepform {
    /** @var string[] Modules a scenario can use (the same list as amd/src/schema.js of filter_cyberlab). */
    public const MODULES = [
        'crypto_classic', 'crypto_modern', 'password_lab', 'appsec_sqli', 'appsec_xss', 'appsec_jwt', 'appsec_idor',
        'appsec_cookies', 'forensics_logs', 'forensics_headers', 'phishing_lab',
    ];

    /** @var string Pattern of step and field ids. */
    public const ID_PATTERN = '/^[a-z][a-z0-9]{0,15}$/';

    /**
     * Lines of a text without empty ones.
     *
     * @param string $text
     * @return string[]
     */
    public static function lines(string $text): array {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $text) ?: []), 'strlen'));
    }

    /**
     * The step of a form row.
     *
     * Text by type: flag and forensics_select one entry per line; code_fix_pattern lines starting with + (must match) or -
     * (must not match); crypto_calc lines id=expected, id=expected~tolerance or id=calc:formula; password_policy lines
     * minlength=, minentropy= and classes=; dynamic_flag has no text. The option is the encoding of a dynamic flag
     * or casesensitive for a case-sensitive flag.
     *
     * @param string $type
     * @param string $id
     * @param int $weight
     * @param string $option
     * @param string $text
     * @return array
     */
    public static function step_from_row(string $type, string $id, int $weight, string $option, string $text): array {
        $step = ['id' => $id, 'type' => $type, 'weight' => $weight];
        $lines = self::lines($text);
        switch ($type) {
            case 'flag':
                $step['answers'] = $lines;
                $step['casesensitive'] = $option === 'casesensitive';
                break;
            case 'dynamic_flag':
                $step['encoding'] = in_array($option, grader::ENCODINGS, true) ? $option : 'caesar';
                break;
            case 'forensics_select':
                $step['items'] = $lines;
                break;
            case 'code_fix_pattern':
                $step['must'] = [];
                $step['mustnot'] = [];
                foreach ($lines as $line) {
                    $key = $line[0] === '-' ? 'mustnot' : 'must';
                    $step[$key][] = ltrim(in_array($line[0], ['+', '-'], true) ? substr($line, 1) : $line);
                }
                break;
            case 'crypto_calc':
                $step['fields'] = [];
                foreach ($lines as $line) {
                    $parts = explode('=', $line, 2);
                    $value = $parts[1] ?? '';
                    $tolerance = 0;
                    if (strpos($value, '~') !== false) {
                        [$value, $tol] = explode('~', $value, 2);
                        $tolerance = is_numeric($tol) ? (float)$tol : 0;
                    }
                    $step['fields'][] = ['id' => trim($parts[0]), 'label' => trim($parts[0]), 'expected' => trim($value),
                        'tolerance' => $tolerance];
                }
                break;
            case 'password_policy':
                $step['minlength'] = 8;
                $step['minentropy'] = 0;
                $step['classes'] = 1;
                foreach ($lines as $line) {
                    $parts = explode('=', $line, 2);
                    if (isset($parts[1]) && in_array(trim($parts[0]), ['minlength', 'minentropy', 'classes'], true)) {
                        $step[trim($parts[0])] = (int)$parts[1];
                    }
                }
                break;
            case 'hash_crack':
                $step['hashtype'] = in_array($option, grader::HASH_TYPES, true) ? $option : 'md5';
                break;
            case 'matrix':
                $step['triples'] = $lines;
                break;
            case 'order':
                $step['items'] = $lines;
                break;
        }
        return $step;
    }

    /**
     * The form row of a step (the reverse of step_from_row).
     *
     * @param array $step
     * @return array ['type', 'id', 'weight', 'option', 'text']
     */
    public static function row_from_step(array $step): array {
        $type = (string)($step['type'] ?? 'flag');
        $option = '';
        $lines = [];
        switch ($type) {
            case 'flag':
                $option = !empty($step['casesensitive']) ? 'casesensitive' : '';
                $lines = $step['answers'] ?? [];
                break;
            case 'dynamic_flag':
                $option = (string)($step['encoding'] ?? 'caesar');
                break;
            case 'forensics_select':
                $lines = $step['items'] ?? [];
                break;
            case 'code_fix_pattern':
                foreach ($step['must'] ?? [] as $p) {
                    $lines[] = '+' . $p;
                }
                foreach ($step['mustnot'] ?? [] as $p) {
                    $lines[] = '-' . $p;
                }
                break;
            case 'crypto_calc':
                foreach ($step['fields'] ?? [] as $f) {
                    $lines[] = $f['id'] . '=' . $f['expected'] . (!empty($f['tolerance']) ? '~' . $f['tolerance'] : '');
                }
                break;
            case 'password_policy':
                foreach (['minlength', 'minentropy', 'classes'] as $key) {
                    $lines[] = $key . '=' . (int)($step[$key] ?? 0);
                }
                break;
            case 'hash_crack':
                $option = (string)($step['hashtype'] ?? 'md5');
                break;
            case 'matrix':
                $lines = $step['triples'] ?? [];
                break;
            case 'order':
                $lines = $step['items'] ?? [];
                break;
        }
        return ['type' => $type, 'id' => (string)($step['id'] ?? ''), 'weight' => (int)($step['weight'] ?? 0),
            'option' => $option, 'text' => implode("\n", array_map('strval', $lines))];
    }

    /**
     * The steps of the submitted rows; rows without an id and text are skipped.
     *
     * @param array $data form data with the arrays steptype, stepid, stepweight, stepoption and steptext
     * @return array[]
     */
    public static function steps_from_data(array $data): array {
        $steps = [];
        foreach ($data['steptype'] ?? [] as $i => $type) {
            $id = trim((string)($data['stepid'][$i] ?? ''));
            $text = (string)($data['steptext'][$i] ?? '');
            if ($id === '' && trim($text) === '') {
                continue;
            }
            $steps[] = self::step_from_row(
                (string)$type,
                $id,
                (int)($data['stepweight'][$i] ?? 0),
                (string)($data['stepoption'][$i] ?? ''),
                $text
            );
        }
        return $steps;
    }

    /**
     * The cyberlab-v1 scenario to store.
     *
     * @param string $module
     * @param array[] $steps
     * @return string JSON
     */
    public static function config_json(string $module, array $steps): string {
        return json_encode(['schema' => 'cyberlab-v1', 'module' => $module, 'mode' => 'ctf', 'seed' => 'dynamic',
            'grading' => ['type' => 'composite', 'steps' => $steps]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Validate the steps and return error string keys indexed by MoodleQuickForm field name.
     *
     * @param array[] $steps
     * @return array<string, string[]> map of field name (e.g. stepid[0], steptext[1]) to error string keys
     */
    public static function validate_indexed(array $steps): array {
        if (!$steps) {
            return ['steptype[0]' => ['error_nosteps']];
        }
        $errors = [];
        $ids = [];
        $total = 0;
        foreach ($steps as $i => $step) {
            $id = (string)$step['id'];
            if (!preg_match(self::ID_PATTERN, $id) || in_array($id, $ids, true)) {
                $errors["stepid[{$i}]"][] = 'error_stepid';
            }
            $ids[] = $id;
            if ($step['weight'] <= 0) {
                $errors["stepweight[{$i}]"][] = 'error_stepweight';
            }
            $total += $step['weight'];
            foreach (self::validate_step($step) as $err) {
                $errors["steptext[{$i}]"][] = $err;
            }
        }
        if ($total !== 100) {
            $errors['stepweight[0]'][] = 'error_weightssum';
        }
        return array_map(fn($list) => array_values(array_unique($list)), $errors);
    }

    /**
     * Validate the steps.
     *
     * @param array[] $steps
     * @return string[] language string identifiers of the errors, empty when valid
     */
    public static function validate(array $steps): array {
        $flat = [];
        foreach (self::validate_indexed($steps) as $list) {
            $flat = array_merge($flat, $list);
        }
        return array_values(array_unique($flat));
    }

    /**
     * Validate the content of one step.
     *
     * @param array $step
     * @return string[]
     */
    private static function validate_step(array $step): array {
        switch ($step['type']) {
            case 'flag':
                return $step['answers'] ? [] : ['error_stepempty'];
            case 'forensics_select':
                return $step['items'] ? [] : ['error_stepempty'];
            case 'code_fix_pattern':
                if (!$step['must'] && !$step['mustnot']) {
                    return ['error_stepempty'];
                }
                foreach (array_merge($step['must'], $step['mustnot']) as $pattern) {
                    if (grader::match($pattern, 'test') === null) {
                        return ['error_pattern'];
                    }
                }
                return [];
            case 'crypto_calc':
                $ids = [];
                foreach ($step['fields'] as $f) {
                    if (!preg_match(self::ID_PATTERN, $f['id']) || in_array($f['id'], $ids, true) || $f['expected'] === '') {
                        return ['error_fields'];
                    }
                    if (calc::is_formula($f['expected']) && !calc::is_valid($f['expected'])) {
                        return ['error_formula'];
                    }
                    $ids[] = $f['id'];
                }
                return $ids ? [] : ['error_stepempty'];
            case 'dynamic_flag':
            case 'password_policy':
            case 'hash_crack':
                return [];
            case 'matrix':
                return grader::parse_matrix(implode("\n", $step['triples'] ?? [])) ? [] : ['error_stepempty'];
            case 'order':
                return ($step['items'] ?? []) ? [] : ['error_stepempty'];
        }
        return ['error_steptype'];
    }
}
