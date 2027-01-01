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
 * Editing form for CyberLab questions.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_cyberlab\local\grader;
use qtype_cyberlab\local\stepform;

/**
 * CyberLab question editing form: the exercise goes into the question text (the CyberLab button of the editor), the steps
 * below say how the answers are graded on the server.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_cyberlab_edit_form extends question_edit_form {
    /** @var string[] Step types the form offers. */
    public const STEP_TYPES = [
        'flag', 'dynamic_flag', 'forensics_select', 'code_fix_pattern',
        'crypto_calc', 'password_policy', 'hash_crack', 'matrix', 'order',
    ];

    /**
     * Add the CyberLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        global $PAGE;
        $mform->addElement('header', 'cyberlabheader', get_string('cyberlabheader', 'qtype_cyberlab'));
        $modules = [];
        foreach (stepform::MODULES as $module) {
            $key = 'mod_' . $module;
            $modules[$module] = get_string_manager()->string_exists($key, 'qtype_cyberlab')
                ? get_string($key, 'qtype_cyberlab')
                : $module;
        }
        $mform->addElement('select', 'module', get_string('module', 'qtype_cyberlab'), $modules);
        $mform->addHelpButton('module', 'module', 'qtype_cyberlab');
        $PAGE->requires->js_call_amd('qtype_cyberlab/form-lazy', 'init', [get_string('insertexample', 'qtype_cyberlab')]);

        $types = [];
        foreach (self::STEP_TYPES as $type) {
            $types[$type] = get_string('step_' . $type, 'qtype_cyberlab');
        }
        $options = [
            '' => get_string('optionnone', 'qtype_cyberlab'),
            'casesensitive' => get_string('casesensitive', 'qtype_cyberlab'),
        ];
        foreach (grader::ENCODINGS as $encoding) {
            $options[$encoding] = get_string('encoding_' . $encoding, 'qtype_cyberlab');
        }
        foreach (grader::HASH_TYPES as $hashtype) {
            $options[$hashtype] = get_string('hashtype_' . $hashtype, 'qtype_cyberlab');
        }
        $repeated = [
            $mform->createElement('select', 'steptype', get_string('steptype', 'qtype_cyberlab'), $types),
            $mform->createElement('text', 'stepid', get_string('stepid', 'qtype_cyberlab'), ['size' => 16, 'maxlength' => 16]),
            $mform->createElement('text', 'stepweight', get_string('stepweight', 'qtype_cyberlab'), ['size' => 4]),
            $mform->createElement('select', 'stepoption', get_string('stepoption', 'qtype_cyberlab'), $options),
            $mform->createElement('textarea', 'steptext', get_string('steptext', 'qtype_cyberlab'), ['rows' => 4, 'cols' => 60,
                'class' => 'text-monospace']),
        ];
        $repeatoptions = [
            'stepid' => ['type' => PARAM_ALPHANUM],
            'stepweight' => ['type' => PARAM_INT],
            'steptext' => ['type' => PARAM_RAW, 'helpbutton' => ['steptext', 'qtype_cyberlab']],
            'steptype' => ['type' => PARAM_ALPHANUMEXT],
            'stepoption' => ['type' => PARAM_ALPHANUMEXT],
        ];
        $count = max(1, count($this->steps_of_question()));
        $this->repeat_elements(
            $repeated,
            $count,
            $repeatoptions,
            'stepcount',
            'addsteps',
            1,
            get_string('addstep', 'qtype_cyberlab'),
            true
        );

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_cyberlab'),
            get_string('aihints_desc', 'qtype_cyberlab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_cyberlab');
        $mform->setDefault('aihints', 0);
    }

    /**
     * The steps of the question being edited.
     *
     * @return array[]
     */
    private function steps_of_question(): array {
        $config = json_decode($this->question->options->config ?? '', true);
        return is_array($config) ? grader::steps($config) : [];
    }

    /**
     * Fill the rows of the steps and the module from the stored scenario.
     *
     * @param stdClass $question
     * @return stdClass
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        $config = json_decode($question->options->config ?? '', true);
        if (is_array($config)) {
            $module = $config['module'] ?? '';
            $question->module = in_array($module, stepform::MODULES, true) ? $module : stepform::MODULES[0];
            foreach (grader::steps($config) as $i => $step) {
                $row = stepform::row_from_step($step);
                $question->steptype[$i] = $row['type'];
                $question->stepid[$i] = $row['id'];
                $question->stepweight[$i] = $row['weight'];
                $question->stepoption[$i] = $row['option'];
                $question->steptext[$i] = $row['text'];
            }
        }
        return $question;
    }

    /**
     * Validate the steps.
     *
     * @param array $fromform
     * @param array $files
     * @return array errors by field
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        foreach (stepform::validate_indexed(stepform::steps_from_data($fromform)) as $field => $keys) {
            $errors[$field] = implode(' ', array_map(fn($key) => get_string($key, 'qtype_cyberlab'), $keys));
        }
        return $errors;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'cyberlab';
    }
}
