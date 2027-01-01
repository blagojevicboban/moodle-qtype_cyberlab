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
 * CyberLab question renderer class.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_cyberlab\local\grader;

/**
 * Renders a CyberLab exercise and the answer fields of its steps in a quiz attempt.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_cyberlab_renderer extends qtype_renderer {
    /**
     * The question text (the filter turns an embedded exercise into the live module) and the answer fields of the steps.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'cyberlab', ['shown' => true]);
        }
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $results = $options->correctness ? $question->get_step_results($response) : [];
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        foreach ($question->get_steps() as $step) {
            $output .= $this->step_controls($qa, $step, $response, $results, $options->readonly);
        }
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * The answer controls of one step.
     *
     * @param question_attempt $qa
     * @param array $step
     * @param array $response
     * @param bool[] $results result by step id, empty when it must not be shown
     * @param bool $readonly
     * @return string
     */
    private function step_controls(question_attempt $qa, array $step, array $response, array $results, bool $readonly): string {
        $id = (string)$step['id'];
        $type = (string)$step['type'];
        $attrs = ['class' => 'form-control', 'autocomplete' => 'off', 'spellcheck' => 'false'];
        if ($readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $out = html_writer::tag('legend', get_string('step_' . $type, 'qtype_cyberlab'), ['class' => 'h6 mb-1']);
        if ($type === 'crypto_calc') {
            foreach ($step['fields'] ?? [] as $field) {
                $out .= $this->field(
                    $qa,
                    $id . grader::FIELD_SEPARATOR . $field['id'],
                    $field['label'] ?? $field['id'],
                    $response,
                    $attrs
                );
            }
        } else if ($type === 'code_fix_pattern') {
            $out .= $this->field($qa, $id, get_string('fixedcode', 'qtype_cyberlab'), $response, $attrs, true);
        } else if ($type === 'forensics_select') {
            $out .= $this->field($qa, $id, get_string('selectitems', 'qtype_cyberlab'), $response, $attrs);
        } else if ($type === 'password_policy') {
            $out .= $this->field($qa, $id, get_string('yourpassword', 'qtype_cyberlab'), $response, $attrs);
        } else if ($type === 'hash_crack') {
            $out .= $this->field($qa, $id, get_string('crackedpasswords', 'qtype_cyberlab'), $response, $attrs);
        } else if ($type === 'matrix') {
            $out .= $this->field($qa, $id, get_string('matrixanswer', 'qtype_cyberlab'), $response, $attrs, true);
        } else if ($type === 'order') {
            $out .= $this->field($qa, $id, get_string('orderitems', 'qtype_cyberlab'), $response, $attrs);
        } else {
            $attrs['placeholder'] = 'FLAG{...}';
            $out .= $this->field($qa, $id, get_string('answer', 'qtype_cyberlab'), $response, $attrs);
        }
        if (isset($results[$id])) {
            $out .= html_writer::div(
                get_string($results[$id] ? 'stepcorrect' : 'stepwrong', 'qtype_cyberlab'),
                'mt-1 ' . ($results[$id] ? 'text-success' : 'text-danger')
            );
        }
        return html_writer::tag('fieldset', $out, ['class' => 'cyberlab-step mb-3']);
    }

    /**
     * One labelled input.
     *
     * @param question_attempt $qa
     * @param string $name variable name without the step_ prefix
     * @param string $label
     * @param array $response
     * @param array $attrs
     * @param bool $multiline a textarea instead of a text box
     * @return string
     */
    private function field(
        question_attempt $qa,
        string $name,
        string $label,
        array $response,
        array $attrs,
        bool $multiline = false
    ): string {
        $inputname = $qa->get_qt_field_name('step_' . $name);
        $value = $response['step_' . $name] ?? '';
        $out = html_writer::tag('label', s($label), ['for' => $inputname, 'class' => 'mb-0 small']);
        if ($multiline) {
            $out .= html_writer::tag('textarea', s($value), ['name' => $inputname, 'id' => $inputname, 'rows' => 6,
                'class' => 'form-control text-monospace'] + array_diff_key($attrs, ['class' => 1]));
        } else {
            $out .= html_writer::empty_tag('input', ['type' => 'text', 'name' => $inputname, 'id' => $inputname,
                'value' => $value] + $attrs);
        }
        return html_writer::div($out, 'mb-2');
    }
}
