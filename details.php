<?php
// This file is part of Moodle - http://moodle.org/

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

$id = required_param('id', PARAM_INT);
$PAGE->set_url(new moodle_url('/local/catalogoselecao/details.php', ['id' => $id]));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');

// Use the same public eligibility conditions as the catalogue, regardless of viewer role.
$sql = "SELECT c.*, cc.name AS categoryname
          FROM {course} c
          JOIN {course_categories} cc ON cc.id = c.category
         WHERE c.id = :id AND c.id <> :siteid AND c.visible = :coursevisible AND cc.visible = :categoryvisible";
$course = $DB->get_record_sql($sql, [
    'id' => $id,
    'siteid' => $SITE->id,
    'coursevisible' => 1,
    'categoryvisible' => 1,
]);

if (!$course) {
    http_response_code(404);
    $title = get_string('coursenotfound', 'local_catalogoselecao');
    $PAGE->set_title($title);
    $PAGE->set_heading($title);
    echo $OUTPUT->header();
    echo $OUTPUT->render_from_template('local_catalogoselecao/notfound', ['title' => $title]);
    echo $OUTPUT->footer();
    exit;
}

$context = context_course::instance($course->id);
$title = format_string($course->fullname, true, ['context' => $context]);
$summary = file_rewrite_pluginfile_urls($course->summary, 'pluginfile.php', $context->id, 'course', 'summary', null);
$imageurl = \core_course\external\course_summary_exporter::get_course_image($course);
$showsyllabus = \local_catalogoselecao\details::show_syllabus((int)$course->id);
$syllabus = $showsyllabus ? \local_catalogoselecao\syllabus::for_course($course) : [];
$accessbuttontext = trim((string)get_config('local_catalogoselecao', 'accessbuttontext'));
$accessbuttontext = $accessbuttontext === '' ? get_string('accesscourse', 'local_catalogoselecao') : $accessbuttontext;
$backbuttontext = trim((string)get_config('local_catalogoselecao', 'backbuttontext'));
$backbuttontext = $backbuttontext === '' ? get_string('backtocatalog', 'local_catalogoselecao') : $backbuttontext;
$PAGE->set_title($title);
$PAGE->set_heading($title);
echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_catalogoselecao/details', [
    'title' => $title,
    'category' => format_string($course->categoryname, true, ['context' => context_coursecat::instance($course->category)]),
    'summary' => format_text($summary, $course->summaryformat, ['context' => $context]),
    'hassummary' => trim($course->summary) !== '',
    'imageurl' => $imageurl ?: $OUTPUT->image_url('course-placeholder', 'local_catalogoselecao')->out(false),
    'accessurl' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
    'accessbuttontext' => s($accessbuttontext),
    'backbuttontext' => s($backbuttontext),
    'metadata' => \local_catalogoselecao\metadata::for_course($course->id),
    'syllabus' => $syllabus,
    'hassyllabus' => $showsyllabus && !empty($syllabus),
]);
echo $OUTPUT->footer();
