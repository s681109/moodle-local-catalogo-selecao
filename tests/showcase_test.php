<?php
// This file is part of Moodle - http://moodle.org/

namespace local_catalogoselecao;

defined('MOODLE_INTERNAL') || die();

/** Regression tests for the public catalogue showcase. */
final class showcase_test extends \advanced_testcase {
    /** Test configured public labels fall back to their language strings. */
    public function test_configured_labels(): void {
        $this->resetAfterTest(true);

        $this->assertSame(get_string('catalogtitle', 'local_catalogoselecao'),
            \local_catalogoselecao\output\showcase::catalog_title());
        $this->assertSame(get_string('searchcourses', 'local_catalogoselecao'),
            \local_catalogoselecao\output\showcase::search_label());

        set_config('catalogtitle', 'Automated catalogue title', 'local_catalogoselecao');
        set_config('searchlabel', 'Find a training course', 'local_catalogoselecao');

        $this->assertSame('Automated catalogue title', \local_catalogoselecao\output\showcase::catalog_title());
        $this->assertSame('Find a training course', \local_catalogoselecao\output\showcase::search_label());
    }

    /** Test long summaries are bounded in cards while retaining the details route. */
    public function test_cards_limit_long_summaries(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Automated catalogue regression course',
            'summary' => str_repeat('a', 260),
            'summaryformat' => FORMAT_HTML,
        ]);
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));
        $card = null;
        foreach ($data['courses'] as $candidate) {
            if ($candidate['title'] === 'Automated catalogue regression course') {
                $card = $candidate;
                break;
            }
        }

        $this->assertNotNull($card);
        $this->assertTrue($card['hasmore']);
        $this->assertSame(250, \core_text::strlen($card['summary']));
        $this->assertStringEndsWith('…', $card['summary']);
        $this->assertStringContainsString('details.php?id=' . $course->id, $card['detailsurl']);
    }

    /** Test that parent categories and descendants are exported as native select groups. */
    public function test_category_filter_groups_hierarchy(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $parent = $generator->create_category(['name' => 'Automated parent category']);
        $child = $generator->create_category(['name' => 'Automated child category', 'parent' => $parent->id]);
        $grandchild = $generator->create_category(['name' => 'Automated grandchild category', 'parent' => $child->id]);
        $generator->create_course(['category' => $grandchild->id]);
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));
        $group = null;
        foreach ($data['categorygroups'] as $candidate) {
            if ($candidate['label'] === 'Automated parent category') {
                $group = $candidate;
                break;
            }
        }

        $this->assertNotNull($group);
        $this->assertSame('All in Automated parent category', $group['options'][0]['label']);
        $this->assertSame((int)$parent->id, $group['options'][0]['id']);
        $this->assertSame("\u{2003}Automated child category", $group['options'][1]['label']);
        $this->assertSame((int)$child->id, $group['options'][1]['id']);
        $this->assertSame("\u{2003}\u{2003}Automated grandchild category", $group['options'][2]['label']);
        $this->assertSame((int)$grandchild->id, $group['options'][2]['id']);
    }

    /** Course tags are included in the public catalogue search. */
    public function test_search_matches_course_tags(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Course without the search term',
            'summary' => '',
        ]);
        \core_tag_tag::set_item_tags(
            'core',
            'course',
            (int)$course->id,
            \context_course::instance((int)$course->id),
            ['automation selection tag']
        );
        $PAGE->set_url('/local/catalogoselecao/index.php');
        $_GET['q'] = 'selection tag';

        try {
            $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));
        } finally {
            unset($_GET['q']);
        }

        $titles = array_column($data['courses'], 'title');
        $this->assertContains('Course without the search term', $titles);
        $this->assertTrue($data['hasfilters']);
    }

    /** The selection catalogue intentionally has no level filter. */
    public function test_level_filter_is_not_exported(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));

        $this->assertArrayNotHasKey('haslevels', $data);
        $this->assertArrayNotHasKey('levels', $data);
    }

    /** The catalogue does not duplicate the favourites navigation link in its content area. */
    public function test_favorites_link_is_not_exported(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));

        $this->assertArrayNotHasKey('showfavoriteslink', $data);
        $this->assertArrayNotHasKey('favoritesurl', $data);
    }

    /** Selection-catalogue cards intentionally omit metadata and favourite controls. */
    public function test_cards_do_not_export_metadata_or_favorite_controls(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Minimal selection card']);
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));
        $card = current(array_filter($data['courses'], static fn(array $card): bool => $card['title'] === 'Minimal selection card'));

        $this->assertNotFalse($card);
        $this->assertArrayNotHasKey('metadata', $card);
        $this->assertArrayNotHasKey('favoriteaction', $card);
    }

    /** Status filters place each selection notice in one mutually exclusive status. */
    public function test_status_filters_follow_enrolment_and_course_end_dates(): void {
        global $PAGE;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        $now = time();
        $generator = $this->getDataGenerator();
        $open = $generator->create_course([
            'fullname' => 'Selection status open',
            'startdate' => $now - DAYSECS,
            'enddate' => $now + DAYSECS,
        ]);
        $ongoing = $generator->create_course([
            'fullname' => 'Selection status ongoing',
            'startdate' => $now - DAYSECS,
            'enddate' => $now + DAYSECS,
        ]);
        $closed = $generator->create_course([
            'fullname' => 'Selection status closed',
            'enddate' => $now - DAYSECS,
        ]);
        $this->add_active_self_enrolment($open->id, $now - DAYSECS, $now + DAYSECS);
        $this->add_active_self_enrolment($ongoing->id, $now - (2 * DAYSECS), $now - DAYSECS);
        $PAGE->set_url('/local/catalogoselecao/index.php');

        $openstatus = $this->titles_for_status('open');
        $this->assertContains('Selection status open', $openstatus);
        $this->assertNotContains('Selection status ongoing', $openstatus);
        $this->assertNotContains('Selection status closed', $openstatus);

        $ongoingstatus = $this->titles_for_status('ongoing');
        $this->assertContains('Selection status ongoing', $ongoingstatus);
        $this->assertNotContains('Selection status open', $ongoingstatus);
        $this->assertNotContains('Selection status closed', $ongoingstatus);

        $closedstatus = $this->titles_for_status('closed');
        $this->assertContains('Selection status closed', $closedstatus);
        $this->assertNotContains('Selection status open', $closedstatus);
        $this->assertNotContains('Selection status ongoing', $closedstatus);
    }

    /** Return catalogue titles for a requested public status. */
    private function titles_for_status(string $status): array {
        global $PAGE;

        $_GET['status'] = $status;
        try {
            $data = (new \local_catalogoselecao\output\showcase())->export_for_template($PAGE->get_renderer('core'));
        } finally {
            unset($_GET['status']);
        }
        return array_column($data['courses'], 'title');
    }

    /** Adds a currently configurable native self-enrolment instance to a course. */
    private function add_active_self_enrolment(int $courseid, int $startdate, int $enddate): void {
        global $DB;

        $DB->insert_record('enrol', (object)[
            'enrol' => 'self',
            'status' => \ENROL_INSTANCE_ENABLED,
            'courseid' => $courseid,
            'sortorder' => 0,
            'enrolstartdate' => $startdate,
            'enrolenddate' => $enddate,
            'roleid' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }
}
