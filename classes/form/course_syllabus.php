<?php
// This file is part of Moodle - http://moodle.org/

namespace local_catalogoselecao\form;

use local_catalogoselecao\details;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/** Form for the catalogue-specific course outline preference. */
final class course_syllabus extends \moodleform {
    /** Define the form elements. */
    protected function definition(): void {
        $mform = $this->_form;

        $mform->addElement('select', 'showsyllabus', get_string('coursesyllabusvisibility', 'local_catalogoselecao'), [
            details::SYLLABUS_INHERIT => get_string('coursesyllabusinherit', 'local_catalogoselecao'),
            details::SYLLABUS_SHOW => get_string('coursesyllabusshow', 'local_catalogoselecao'),
            details::SYLLABUS_HIDE => get_string('coursesyllabushide', 'local_catalogoselecao'),
        ]);
        $mform->setType('showsyllabus', PARAM_INT);
        $mform->addHelpButton('showsyllabus', 'coursesyllabusvisibility', 'local_catalogoselecao');

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}
