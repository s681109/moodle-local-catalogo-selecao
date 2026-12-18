<?php
// This file is part of Moodle - http://moodle.org/

require(__DIR__ . '/../../config.php');

$id = required_param('id', PARAM_INT);
$course = get_course($id);
$context = context_course::instance($course->id);

require_login($course);
require_capability('moodle/course:update', $context);

$url = new moodle_url('/local/catalogoselecao/course_settings.php', ['id' => $course->id]);
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('coursecatalogsettings', 'local_catalogoselecao'));
$PAGE->set_heading(format_string($course->fullname, true, ['context' => $context]));

$form = new \local_catalogoselecao\form\course_syllabus($url);
$form->set_data((object)[
    'showsyllabus' => \local_catalogoselecao\details::get_course_syllabus_visibility((int)$course->id),
]);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/course/view.php', ['id' => $course->id]));
}

if ($data = $form->get_data()) {
    \local_catalogoselecao\details::set_course_syllabus_visibility((int)$course->id, (int)$data->showsyllabus);
    redirect($url, get_string('changessaved'));
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('coursecatalogsettings', 'local_catalogoselecao'));
echo $OUTPUT->box(get_string('coursecatalogsettingsdesc', 'local_catalogoselecao'), 'generalbox');
$form->display();
echo $OUTPUT->footer();
