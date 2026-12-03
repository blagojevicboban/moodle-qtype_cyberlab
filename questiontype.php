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
        return ['qtype_cyberlab_options', 'config'];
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
     * There is no single right answer to show in the response analysis.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        return [];
    }
}
