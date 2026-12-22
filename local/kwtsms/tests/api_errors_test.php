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
 * Tests for the kwtSMS error code map.
 *
 * @package    local_kwtsms
 * @copyright  2026 kwtSMS <support@kwtsms.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_kwtsms;

/**
 * Tests for the error code map.
 *
 * @covers \KwtSMS\ApiErrors
 */
final class api_errors_test extends \basic_testcase {
    /**
     * Codes ERR034 to ERR037 have a description and an action.
     */
    public function test_new_codes_are_mapped(): void {
        global $CFG;
        require_once($CFG->dirroot . '/local/kwtsms/lib/kwtsms/ApiErrors.php');
        foreach (['ERR034', 'ERR035', 'ERR036', 'ERR037'] as $code) {
            $this->assertNotEmpty(\KwtSMS\ApiErrors::ERRORS[$code]['description'], $code);
            $this->assertNotEmpty(\KwtSMS\ApiErrors::ERRORS[$code]['action'], $code);
        }
    }
}
