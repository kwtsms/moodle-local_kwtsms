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
 * Database upgrade steps for local_kwtsms.
 *
 * @package    local_kwtsms
 * @copyright  2026 kwtSMS <support@kwtsms.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the local_kwtsms plugin.
 *
 * @param int $oldversion The old version of the plugin.
 * @return bool
 */
function xmldb_local_kwtsms_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    // 2026-12-03 22:02 +03: credits_used becomes number(10,4) so decimal credits are kept (#2172).
    if ($oldversion < 2026120300) {
        $table = new xmldb_table('local_kwtsms_log');
        $field = new xmldb_field('credits_used', XMLDB_TYPE_NUMBER, '10, 4', null, XMLDB_NOTNULL, null, '0', 'error_code');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_type($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026120300, 'local', 'kwtsms');
    }

    return true;
}
