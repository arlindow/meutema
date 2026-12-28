<?php
// This file is part of Moodle - http://moodle.org/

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

