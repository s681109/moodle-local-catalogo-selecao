<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Upgrade steps for local_catalogoselecao.
 *
 * @param int $oldversion The version being upgraded from.
 * @return bool
 */
function xmldb_local_catalogoselecao_upgrade($oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026121700) {
        $table = new xmldb_table('local_catalogoselecao_course');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('showsyllabus', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid_uniq', XMLDB_KEY_UNIQUE, ['courseid']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026121700, 'local', 'catalogoselecao');
    }

    return true;
}
