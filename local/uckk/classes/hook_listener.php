<?php
// This file is part of Moodle - https://moodle.org/

namespace local_uckk;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook listeners for local_uckk.
 *
 * @package    local_uckk
 */
final class hook_listener {
    /**
     * Split the institutional mark from Boost's existing home link.
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook Output hook.
     */
    public static function wormhole(\core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        global $PAGE;
        if (!in_array($PAGE->theme->name, ['uckk', 'ucc', 'ucmath'], true) ||
                in_array($PAGE->pagelayout, [
                    'login', 'maintenance', 'embedded', 'popup', 'print', 'secure', 'safebrowser', 'redirect',
                ], true)) {
            return;
        }

        $PAGE->requires->js(new \moodle_url('/local/uckk/wormhole.js'));
    }

    /**
     * Configure container hook.
     *
     * This listener is intentionally conservative. Standalone-core local_uckk
     * does not require service-container rewrites to function, so discovery can
     * safely call this method with no side effects.
     *
     * @param mixed $hook Hook object.
     * @return void
     */
    public static function configure_container($hook): void {
        // No-op by design for standalone-core.
        // The class exists so Moodle hook discovery succeeds and future
        // connected-mode bindings can be added without changing db/hooks.php.
    }
}
