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

namespace local_kwtsms;

/**
 * Tests for the event observers.
 *
 * @package    local_kwtsms
 * @copyright  2026 kwtSMS <support@kwtsms.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_kwtsms\observer
 */
final class observer_test extends \advanced_testcase {
    /**
     * Grade one student and return how many times the plugin tried to notify.
     *
     * @param int $itemhidden Hidden value of the grade item.
     * @param int $gradehidden Hidden value of the single grade.
     * @param int $showgrades Course setting "Show gradebook to students".
     * @param int $visible Course visibility.
     * @return int Number of log rows for the graded event.
     */
    private function grade(int $itemhidden, int $gradehidden, int $showgrades, int $visible = 1): int {
        global $CFG, $DB;
        require_once($CFG->libdir . '/gradelib.php');
        $this->resetAfterTest();
        set_config('event_user_graded', 1, 'local_kwtsms');
        set_config('gateway_enabled', 0, 'local_kwtsms');

        $gen = $this->getDataGenerator();
        $course = $gen->create_course(['showgrades' => $showgrades, 'visible' => $visible]);
        $user = $gen->create_and_enrol($course, 'student', ['phone1' => '96550000000']);
        $item = new \grade_item($gen->create_grade_item(['courseid' => $course->id, 'itemname' => 'Quiz']), false);
        $item->set_hidden($itemhidden);
        if ($gradehidden) {
            $grade = new \grade_grade(['itemid' => $item->id, 'userid' => $user->id, 'hidden' => $gradehidden], false);
            $grade->insert();
        }
        $DB->delete_records('local_kwtsms_log');
        $item->update_final_grade($user->id, 50, 'test');
        return $DB->count_records('local_kwtsms_log', ['event_type' => 'user_graded']);
    }

    /**
     * A visible grade is notified, without any developer notice about missing name fields.
     */
    public function test_visible_grade_is_notified(): void {
        $this->assertSame(1, $this->grade(0, 0, 1));
        $this->assertDebuggingNotCalled();
    }

    /**
     * Hidden item, hidden until later, hidden single grade, hidden gradebook: nothing is sent.
     *
     * @dataProvider hidden_provider
     * @param int $itemhidden Hidden value of the grade item.
     * @param int $gradehidden Hidden value of the single grade.
     * @param int $showgrades Course setting.
     * @param int $visible Course visibility.
     */
    public function test_hidden_grade_is_not_notified(int $itemhidden, int $gradehidden, int $showgrades, int $visible = 1): void {
        $this->assertSame(0, $this->grade($itemhidden, $gradehidden, $showgrades, $visible));
    }

    /**
     * Ways to hide a grade.
     *
     * @return array
     */
    public static function hidden_provider(): array {
        return [
            'item hidden' => [1, 0, 1],
            'item hidden until later' => [time() + DAYSECS, 0, 1],
            'single grade hidden' => [0, 1, 1],
            'gradebook hidden in the course' => [0, 0, 0],
            'course hidden' => [0, 0, 1, 0],
        ];
    }
}
