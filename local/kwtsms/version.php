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
 * Plugin version and metadata.
 *
 * @package    local_kwtsms
 * @copyright  2026 kwtSMS <support@kwtsms.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// 1.0.3 (User-Agent, placeholder number, docs).
// 1.0.4 (tested on Moodle 5.3, coding standard fixes, decimal credits upgrade step, light/dark styles.css).
// 1.0.5 (grade notifications, names in SMS, phone numbers, message log).
// 1.0.6 (notice when the saved API login is refused).
$plugin->version   = 2026123000;
$plugin->requires  = 2023100900;      // Moodle 4.3+.
$plugin->component = 'local_kwtsms';
$plugin->maturity  = MATURITY_BETA;
$plugin->release   = '1.0.6';
