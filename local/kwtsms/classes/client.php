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
 * API client for the saved login. Every answer updates the login state.
 *
 * @package    local_kwtsms
 * @copyright  2026 kwtSMS <support@kwtsms.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_kwtsms;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../lib/kwtsms/KwtSMS.php');

/**
 * The kwtsms-php client, with a note when kwtSMS refuses the login.
 */
class client extends \KwtSMS\KwtSMS {
    /**
     * Send one API request and note whether kwtSMS accepted the login.
     *
     * @param string $endpoint API endpoint name.
     * @param array $payload Request fields without the login.
     * @return array The decoded answer.
     */
    protected function post(string $endpoint, array $payload): array {
        $response = parent::post($endpoint, $payload);
        api_client::note_login($response);
        return $response;
    }
}
