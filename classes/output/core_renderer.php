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
 * Core renderer override for theme_meutema.
 *
 * @package    theme_meutema
 * @copyright  2026 Arlindo Wilson
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_meutema\output;

use theme_config;

defined('MOODLE_INTERNAL') || die();

/**
 * Custom core renderer for theme_meutema.
 */
class core_renderer extends \theme_boost\output\core_renderer {

    /**
     * Returns custom header and footer data for Mustache templates.
     *
     * @return array
     */
    public function custom_theme_data(): array {
        $theme = theme_config::load('meutema');
        $logourl = $theme->setting_file_url('logo', 'logo');

        return [
            'haslogo' => !empty($logourl),
            'logourl' => $logourl ? (string) $logourl : '',
            'headerinfo' => (string) get_config('theme_meutema', 'headerinfo'),
            'footerinfo' => (string) get_config('theme_meutema', 'footerinfo'),
            'footercontact' => (string) get_config('theme_meutema', 'footercontact'),
        ];
    }
}

