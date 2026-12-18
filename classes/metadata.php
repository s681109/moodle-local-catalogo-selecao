<?php
// This file is part of Moodle - http://moodle.org/

namespace local_catalogoselecao;

use core_course\customfield\course_handler;

/** Publicly visible, explicitly mapped native course custom fields. */
class metadata {
    private const KEYS = ['duration', 'audience', 'certificate', 'tutor'];

    /** Return configured fields only if they are public to every visitor. */
    private static function fields(): array {
        $mapped = [];
        $handler = course_handler::create();
        foreach ($handler->get_fields() as $field) {
            $visibility = $field->get_configdata_property('visibility') ?? course_handler::VISIBLETOALL;
            if ((int)$visibility !== course_handler::VISIBLETOALL || $field->get_configdata_property('ispassword')) {
                continue;
            }
            foreach (self::KEYS as $key) {
                $shortname = get_config('local_catalogoselecao', 'metadata' . $key);
                if ($shortname !== false && $shortname !== '' && $field->get('shortname') === $shortname) {
                    $mapped[$key] = $field;
                }
            }
        }
        return $mapped;
    }

    /** Export only saved, populated values, without manufacturing defaults. */
    public static function for_course(int $courseid, array $keys = self::KEYS): array {
        $fields = self::fields();
        if (!$fields) {
            return [];
        }
        $handler = course_handler::create();
        $byid = [];
        foreach ($fields as $field) {
            $byid[$field->get('id')] = $field;
        }
        $data = \core_customfield\api::get_instance_fields_data($byid, $courseid, false);
        $result = [];
        foreach (self::KEYS as $key) {
            if (!in_array($key, $keys, true) || !isset($fields[$key])) {
                continue;
            }
            $id = $fields[$key]->get('id');
            if (!isset($data[$id])) {
                continue;
            }
            $value = $data[$id]->export_value();
            if ($value === null || trim(strip_tags((string)$value)) === '') {
                continue;
            }
            $result[] = [
                'key' => $key,
                'label' => get_string('metadata' . $key, 'local_catalogoselecao'),
                'value' => format_text((string)$value, FORMAT_HTML, ['context' => \context_course::instance($courseid)]),
            ];
        }
        return $result;
    }

    /** Card metadata: only explicit affirmative certificate values imply a certificate. */
    public static function for_card(int $courseid): array {
        $result = [];
        foreach (self::for_course($courseid, ['duration', 'certificate']) as $item) {
            if ($item['key'] === 'certificate') {
                $value = \core_text::strtolower(trim(html_entity_decode(strip_tags($item['value']), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                $yes = \core_text::strtolower(get_string('yes'));
                if (!in_array($value, [$yes, 'sim', 'yes'], true)) {
                    continue;
                }
                $item['iscertificate'] = true;
            } else {
                $item['isduration'] = $item['key'] === 'duration';
            }
            $result[] = $item;
        }
        return $result;
    }

}
