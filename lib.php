<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Library functions for theme_meutema.
 *
 * @package    theme_meutema
 * @copyright  2026 Arlindo Wilson
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the main SCSS content for the theme.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_meutema_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';
    $boostpreset = $CFG->dirroot . '/theme/boost/scss/preset/default.scss';
    if (file_exists($boostpreset)) {
        $scss .= file_get_contents($boostpreset);
    }

    $post = file_get_contents($CFG->dirroot . '/theme/meutema/scss/post.scss');

    return $scss . "\n" . $post;
}

/**
 * Serves files uploaded in theme settings (such as the custom logo).
 *
 * @param stdClass $course The course object.
 * @param stdClass $cm The course module object.
 * @param context $context The context.
 * @param string $filearea The name of the file area.
 * @param array $args Extra arguments.
 * @param bool $forcedownload Whether or not force download.
 * @param array $options Additional options affecting the file serving.
 * @return bool
 */
function theme_meutema_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel == CONTEXT_SYSTEM && $filearea === 'logo') {
        $theme = theme_config::load('meutema');
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }

    send_file_not_found();
}

