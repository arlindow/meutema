<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Theme Configuration for theme_meutema.
 * 
 * @package    theme_meutema
 * @copyright  2026 Arlindo Wilson 
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$THEME->name = 'meutema';
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->parents = ['boost']; // Herda do tema Boost.
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->haseditswitches = true;
$THEME->usescourseindex = true;
$THEME->scss = function($theme) {
    return theme_meutema_get_main_scss_content($theme);
};
