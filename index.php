<?php
// This file is part of Moodle - http://moodle.org/

require(__DIR__ . '/../../config.php');

$PAGE->set_url(new moodle_url('/local/catalogoselecao/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$title = \local_catalogoselecao\output\showcase::catalog_title();
$PAGE->set_title($title);
$PAGE->set_heading($title);

echo $OUTPUT->header();
echo $OUTPUT->render(new \local_catalogoselecao\output\showcase());
echo $OUTPUT->footer();
