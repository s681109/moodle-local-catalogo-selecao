<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

/** Add the catalogue course settings link to the native course settings navigation. */
function local_catalogoselecao_extend_navigation_course(\navigation_node $navigation, \stdClass $course,
        \context_course $context): void {
    if (!has_capability('moodle/course:update', $context)) {
        return;
    }

    $navigation->add(
        get_string('coursecatalogsettings', 'local_catalogoselecao'),
        new moodle_url('/local/catalogoselecao/course_settings.php', ['id' => $course->id]),
        \navigation_node::TYPE_SETTING,
        null,
        'catalogoselecao_course_settings'
    );
}
