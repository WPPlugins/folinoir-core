<?php
/**
 * Uninstall Folinoir Core.
 *
 * Portfolio projects, project types, project tags, and plugin options are
 * intentionally kept so no content is lost when the plugin is removed.
 * Only the rewrite rules are flushed.
 *
 * @package FolinoirCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

flush_rewrite_rules();
