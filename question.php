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
 * CyberLab question definition class.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_cyberlab\local\generator;
use qtype_cyberlab\local\grader;
use qtype_cyberlab\local\verifier;

/**
 * A CyberLab question: the student works in a security exercise and the server checks the answer.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_cyberlab_question extends question_graded_automatically {
    /** @var string cyberlab-v1 JSON scenario. */
    public $config = '';

    /**
     * The scenario as an array.
     *
     * @return array
     */
    public function get_config(): array {
        $config = json_decode($this->config ?: '[]', true);
        return is_array($config) ? $config : [];
    }

    /** @var string Random value of the current attempt (a hidden step variable); the flag is derived from it. */
    public $nonce = '';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /**
     * Create the nonce of a new attempt. Variables starting with an underscore are never sent to the browser.
     *
     * @param question_attempt_step $step
     * @param int $variant
     */
    public function start_attempt(question_attempt_step $step, $variant) {
        $this->nonce = bin2hex(random_bytes(16));
        $step->set_qt_var('_nonce', $this->nonce);
    }

    /**
     * Restore the nonce of an existing attempt.
     *
     * @param question_attempt_step $step
     */
    public function apply_attempt_state(question_attempt_step $step) {
        $this->nonce = (string)$step->get_qt_var('_nonce');
    }

    /**
     * The generator of the current attempt, or null when there is no secret or nonce yet.
     *
     * @return generator|null
     */
    public function get_generator(): ?generator {
        $secret = (string)get_config('qtype_cyberlab', 'secret');
        return ($secret === '' || $this->nonce === '') ? null : new generator($secret, (int)$this->id, $this->nonce);
    }

    /**
     * The grading steps of the scenario.
     *
     * @return array[]
     */
    public function get_steps(): array {
        return grader::steps($this->get_config());
    }

    /**
     * The question text with the personal values ({challenge:step}, {ip:name}) of this attempt.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function format_questiontext($qa) {
        return grader::apply_placeholders(parent::format_questiontext($qa), $this->get_steps(), $this->get_generator());
    }

    /**
     * Expected response variables: one per step, one per field of a calculation step.
     *
     * @return array
     */
    public function get_expected_data(): array {
        $expected = [];
        foreach (grader::field_names($this->get_steps()) as $name) {
            $expected[$name] = PARAM_RAW_TRIMMED;
        }
        return $expected;
    }

    /**
     * The non-empty values of a response (only the variables of this question).
     *
     * @param array $response
     * @return string[] by variable name
     */
    private function filled(array $response): array {
        $filled = [];
        foreach (array_keys($this->get_expected_data()) as $name) {
            $value = $response[$name] ?? '';
            if (is_string($value) && trim($value) !== '') {
                $filled[$name] = $value;
            }
        }
        return $filled;
    }

    /**
     * Complete when every variable is filled in and within the size limit.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        $filled = $this->filled($response);
        foreach ($filled as $value) {
            if (strlen($value) > verifier::MAX_BYTES) {
                return false;
            }
        }
        return $filled && count($filled) === count($this->get_expected_data());
    }

    /**
     * Gradable when at least one variable is filled in, so a partly solved exercise gets partial credit.
     *
     * @param array $response
     * @return bool
     */
    public function is_gradable_response(array $response): bool {
        return (bool)$this->filled($response);
    }

    /**
     * Validation message for an empty response.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        return $this->is_gradable_response($response) ? '' : get_string('pleaseenteranswer', 'qtype_cyberlab');
    }

    /**
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        foreach (array_keys($this->get_expected_data()) as $name) {
            if (!question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, $name)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Plain-text summary of the response.
     *
     * @param array $response
     * @return string
     */
    public function summarise_response(array $response): string {
        $parts = [];
        foreach ($this->filled($response) as $name => $value) {
            $parts[] = substr($name, 5) . ': ' . $value;
        }
        return implode('; ', $parts);
    }

    /**
     * The expected answers are per student or secret and are never shown here.
     *
     * @return array|null
     */
    public function get_correct_response() {
        return null;
    }

    /**
     * Grade the response step by step on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $fraction = grader::grade($this->get_steps(), $response, $this->get_generator(), (string)$this->questiontext)['fraction'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * The result of every step for a response, for the feedback.
     *
     * @param array $response
     * @return bool[] by step id
     */
    public function get_step_results(array $response): array {
        return grader::grade($this->get_steps(), $response, $this->get_generator(), (string)$this->questiontext)['results'];
    }
}
