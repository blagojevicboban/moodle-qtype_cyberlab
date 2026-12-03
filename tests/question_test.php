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
 * Tests of the CyberLab question in the question engine: saving, an attempt, grading and the rendering.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab;

use qtype_cyberlab\local\generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');

/**
 * Tests of the CyberLab question in the question engine.
 *
 * @covers \qtype_cyberlab
 * @covers \qtype_cyberlab_question
 * @covers \qtype_cyberlab_renderer
 */
final class question_test extends \advanced_testcase {
    /**
     * Create a saved question with a personal flag and a code fix.
     *
     * @return \stdClass the question data
     */
    private function make_question(): \stdClass {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $context = \context_course::instance($course->id);
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category(
            ['contextid' => $context->id]
        );
        $form = new \stdClass();
        $form->category = $category->id . ',' . $context->id;
        $form->contextid = $context->id;
        $form->name = 'CTF';
        $form->questiontext = ['text' => '<p>Break {challenge:flag} from {ip:att}</p>', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
        $form->defaultmark = 1;
        $form->penalty = 0.3333333;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        $form->module = 'crypto_classic';
        $form->steptype = ['dynamic_flag', 'code_fix_pattern'];
        $form->stepid = ['flag', 'patch'];
        $form->stepweight = [60, 40];
        $form->stepoption = ['caesar', ''];
        $form->steptext = ['', "+prepare\n-concat"];
        $question = new \stdClass();
        $question->qtype = 'cyberlab';
        $question->createdby = 2;
        $saved = \question_bank::get_qtype('cyberlab')->save_question($question, $form);
        return $saved;
    }

    /**
     * The form rows are stored as a cyberlab-v1 scenario and a loaded question knows its steps.
     */
    public function test_save_and_load(): void {
        $saved = $this->make_question();
        $question = \question_bank::load_question($saved->id);
        $config = $question->get_config();
        $this->assertSame('cyberlab-v1', $config['schema']);
        $this->assertSame('crypto_classic', $config['module']);
        $this->assertCount(2, $question->get_steps());
        $this->assertSame(['step_flag' => PARAM_RAW_TRIMMED, 'step_patch' => PARAM_RAW_TRIMMED], $question->get_expected_data());
    }

    /**
     * A full attempt: personal text, partial credit and the per-step feedback; the clear flag never appears.
     */
    public function test_attempt_and_grading(): void {
        $saved = $this->make_question();
        set_config('secret', 'unit-test-secret', 'qtype_cyberlab');
        $question = \question_bank::load_question($saved->id);
        $quba = \question_engine::make_questions_usage_by_activity('qtype_cyberlab', \context_system::instance());
        $quba->set_preferred_behaviour('immediatefeedback');
        $slot = $quba->add_question($question, 1);
        $quba->start_all_questions();
        $nonce = $quba->get_question_attempt($slot)->get_step(0)->get_qt_var('_nonce');
        $this->assertNotEmpty($nonce);
        $gen = new generator('unit-test-secret', (int)$question->id, $nonce);

        $options = new \question_display_options();
        $html = $quba->render_question($slot, $options);
        $this->assertStringNotContainsString('{challenge:', $html);
        $this->assertStringNotContainsString('{ip:', $html);
        $this->assertStringNotContainsString($gen->flag('flag'), $html);
        $this->assertStringContainsString($gen->ip('ip/att'), $html);
        $field = $quba->get_question_attempt($slot)->get_qt_field_name('step_patch');
        $this->assertStringContainsString('name="' . $field . '"', $html);

        $quba->process_action($slot, ['step_flag' => $gen->flag('flag'), 'step_patch' => 'echo 1', '-submit' => 1]);
        $quba->finish_all_questions();
        $this->assertEqualsWithDelta(0.6, $quba->get_question_mark($slot), 1e-9);
        $html = $quba->render_question($slot, $options);
        $this->assertStringContainsString(get_string('stepcorrect', 'qtype_cyberlab'), $html);
        $this->assertStringContainsString(get_string('stepwrong', 'qtype_cyberlab'), $html);
    }

    /**
     * Another attempt has another flag, so a copied flag is wrong.
     */
    public function test_copied_flag_fails(): void {
        $saved = $this->make_question();
        set_config('secret', 'unit-test-secret', 'qtype_cyberlab');
        $question = \question_bank::load_question($saved->id);
        $marks = [];
        $flags = [];
        foreach ([0, 1] as $i) {
            $quba = \question_engine::make_questions_usage_by_activity('qtype_cyberlab', \context_system::instance());
            $quba->set_preferred_behaviour('deferredfeedback');
            $slot = $quba->add_question(\question_bank::load_question($saved->id), 1);
            $quba->start_all_questions();
            $nonce = $quba->get_question_attempt($slot)->get_step(0)->get_qt_var('_nonce');
            $flags[$i] = (new generator('unit-test-secret', (int)$question->id, $nonce))->flag('flag');
            $quba->process_action($slot, ['step_flag' => $flags[0]]);
            $quba->finish_all_questions();
            $marks[$i] = $quba->get_question_mark($slot);
        }
        $this->assertNotSame($flags[0], $flags[1]);
        $this->assertEqualsWithDelta(0.6, $marks[0], 1e-9);
        $this->assertEqualsWithDelta(0.0, $marks[1], 1e-9);
    }

    /**
     * Copying a question keeps its scenario.
     */
    public function test_copy_keeps_steps(): void {
        $saved = $this->make_question();
        $data = \question_bank::load_question_data($saved->id);
        $copy = clone $data;
        unset($copy->id);
        $copy->name = 'Copy';
        $new = \question_bank::get_qtype('cyberlab')->save_question((object)['qtype' => 'cyberlab', 'createdby' => 2], $copy);
        $this->assertCount(2, \question_bank::load_question($new->id)->get_steps());
    }
}
