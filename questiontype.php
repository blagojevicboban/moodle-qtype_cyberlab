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
 * CyberLab question type class.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');

use qtype_cyberlab\local\stepform;

/**
 * The CyberLab question type: security exercises checked on the server.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_cyberlab extends question_type {
    /**
     * Extra database fields stored in qtype_cyberlab_options.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return ['qtype_cyberlab_options', 'config', 'aihints'];
    }

    /**
     * Build the cyberlab-v1 scenario from the rows of the form (a copied question already carries it), then store it.
     *
     * @param stdClass $question
     * @return stdClass|null
     */
    public function save_question_options($question) {
        if (isset($question->steptype)) {
            $module = in_array($question->module ?? '', stepform::MODULES, true) ? $question->module : stepform::MODULES[0];
            $question->config = stepform::config_json($module, stepform::steps_from_data((array)$question));
        } else if (!isset($question->config) && isset($question->options->config)) {
            $question->config = $question->options->config;
        }
        return parent::save_question_options($question);
    }

    /**
     * Writes the fields of a question to Moodle XML.
     *
     * @param object $question question data
     * @param qformat_xml $format XML format
     * @param mixed $extra unused
     * @return string
     */
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        $output = '';
        foreach (array_slice($this->extra_question_fields(), 1) as $field) {
            // In a <text> element, as the parser of Moodle drops the white space between two escaped characters.
            $output .= "    <{$field}>" . trim($format->writetext((string) $question->options->$field)) . "</{$field}>\n";
        }
        return $output;
    }

    /**
     * Reads a CyberLab question from Moodle XML.
     *
     * The base class also looks for a list of answers, which this type does not have.
     *
     * @param array $data parsed XML of one question
     * @param object|null $question unused
     * @param qformat_xml $format XML format
     * @param mixed $extra unused
     * @return object|false question form data, or false when the XML is of another type
     */
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (($data['@']['type'] ?? '') !== $this->name()) {
            return false;
        }
        $question = $format->import_headers($data);
        $question->qtype = $this->name();
        foreach (array_slice($this->extra_question_fields(), 1) as $field) {
            // A field that the file does not have keeps the default of the database.
            $value = $format->getpath($data, ['#', $field, 0, '#'], null);
            if (is_array($value)) {
                // Earlier versions wrote the value without the <text> element.
                $value = $format->getpath($value, ['text', 0, '#'], '');
            }
            if ($value !== null) {
                $question->$field = $value;
            }
        }
        return $question;
    }

    /**
     * There is no single right answer to show in the response analysis.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        return [];
    }
}
