<?php
// This file is part of Moodle - http://moodle.org/
require(__DIR__ . '/../../config.php');
require_login();
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}
$PAGE->set_url(new moodle_url('/local/catalogoselecao/favorites.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('favorites', 'local_catalogoselecao'));
$PAGE->set_heading(get_string('favorites', 'local_catalogoselecao'));
echo $OUTPUT->header();
echo $OUTPUT->render(new \local_catalogoselecao\output\showcase(false, true));
echo $OUTPUT->footer();
