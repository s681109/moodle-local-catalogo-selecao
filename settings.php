<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_catalogoselecao', get_string('pluginname', 'local_catalogoselecao'));
    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configtext(
            'local_catalogoselecao/catalogtitle',
            get_string('catalogtitlesetting', 'local_catalogoselecao'),
            get_string('catalogtitlesettingdesc', 'local_catalogoselecao'),
            '',
            PARAM_TEXT
        ));
        $settings->add(new admin_setting_configtext(
            'local_catalogoselecao/searchlabel',
            get_string('searchlabelsetting', 'local_catalogoselecao'),
            get_string('searchlabelsettingdesc', 'local_catalogoselecao'),
            '',
            PARAM_TEXT
        ));
        $settings->add(new admin_setting_heading(
            'local_catalogoselecao/detailbuttonsheading',
            get_string('detailbuttonsheading', 'local_catalogoselecao'),
            get_string('detailbuttonsheadingdesc', 'local_catalogoselecao')
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_catalogoselecao/showsyllabus',
            get_string('showsyllabussetting', 'local_catalogoselecao'),
            get_string('showsyllabussettingdesc', 'local_catalogoselecao'),
            1
        ));
        $settings->add(new admin_setting_configtext(
            'local_catalogoselecao/accessbuttontext',
            get_string('accessbuttontextsetting', 'local_catalogoselecao'),
            get_string('accessbuttontextsettingdesc', 'local_catalogoselecao'),
            '',
            PARAM_TEXT
        ));
        $settings->add(new admin_setting_configtext(
            'local_catalogoselecao/backbuttontext',
            get_string('backbuttontextsetting', 'local_catalogoselecao'),
            get_string('backbuttontextsettingdesc', 'local_catalogoselecao'),
            '',
            PARAM_TEXT
        ));
        foreach (['duration', 'level', 'audience', 'certificate', 'tutor'] as $key) {
            $settings->add(new admin_setting_configtext(
                'local_catalogoselecao/metadata' . $key,
                get_string('metadata' . $key, 'local_catalogoselecao'),
                get_string($key === 'level' ? 'levelmappinghelp' : 'mappinghelp', 'local_catalogoselecao'),
                '',
                PARAM_ALPHANUMEXT
            ));
        }
    }
    $ADMIN->add('localplugins', $settings);
}
