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
 * Admin settings for theme_meutema.
 *
 * @package    theme_meutema
 * @copyright  2026 Arlindo Wilson
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs(
        'themesettingmeutema',
        get_string('configtitle', 'theme_meutema')
    );

    $page = new admin_settingpage(
        'theme_meutema_general',
        get_string('generalsettings', 'theme_meutema')
    );

    // Upload do logotipo.
    $name = 'theme_meutema/logo';
    $title = get_string('logo', 'theme_meutema');
    $description = get_string('logo_desc', 'theme_meutema');
    $opts = ['accepted_types' => ['.png', '.jpg', '.jpeg', '.webp']];
    $setting = new admin_setting_configstoredfile($name, $title, $description, 'logo', 0, $opts);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Informação do cabeçalho.
    $name = 'theme_meutema/headerinfo';
    $title = get_string('headerinfo', 'theme_meutema');
    $description = get_string('headerinfo_desc', 'theme_meutema');
    $default = 'Plataforma de Ensino Online';
    $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Informações institucionais do rodapé.
    $name = 'theme_meutema/footerinfo';
    $title = get_string('footerinfo', 'theme_meutema');
    $description = get_string('footerinfo_desc', 'theme_meutema');
    $default = '© 2026 Sua Instituição. Todos os direitos reservados.';
    $setting = new admin_setting_configtextarea($name, $title, $description, $default, PARAM_TEXT);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Contato do rodapé.
    $name = 'theme_meutema/footercontact';
    $title = get_string('footercontact', 'theme_meutema');
    $description = get_string('footercontact_desc', 'theme_meutema');
    $default = 'suporte@seudominio.com.br | (87) 0000-0000';
    $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}       