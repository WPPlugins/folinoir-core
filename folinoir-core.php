<?php
/**
 * Plugin Name:       Folinoir Core
 * Description:       Registers the Portfolio post type and the Project Types and Project Tags taxonomies for the Folinoir theme.
 * Version:           1.1.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            wpaladin
 * Author URI:        https://profiles.wordpress.org/wpaladin
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       folinoir-core
 * Domain Path:       /languages
 *
 * @package FolinoirCore
 */

defined( 'ABSPATH' ) || exit;

define( 'FOLINOIR_CORE_VERSION', '1.1.0' );

/**
 * Register the Portfolio post type and its taxonomies.
 *
 * Runs on `init` so WordPress builds the rewrite rules for the registered
 * content types during the same request. Rewrite rules are flushed on plugin
 * activation, deactivation, and theme switch.
 *
 * @since 1.0.0
 */
function folinoir_core_register_content_types() {
	register_post_type(
		'folinoir_portfolio',
		array(
			'labels'        => array(
				'name'               => esc_html__( 'Portfolio', 'folinoir-core' ),
				'singular_name'      => esc_html__( 'Project', 'folinoir-core' ),
				'menu_name'          => esc_html__( 'Projects', 'folinoir-core' ),
				'add_new'            => esc_html__( 'Add New Project', 'folinoir-core' ),
				'add_new_item'       => esc_html__( 'Add New Project', 'folinoir-core' ),
				'edit_item'          => esc_html__( 'Edit Project', 'folinoir-core' ),
				'new_item'           => esc_html__( 'New Project', 'folinoir-core' ),
				'view_item'          => esc_html__( 'View Project', 'folinoir-core' ),
				'view_items'         => esc_html__( 'View Projects', 'folinoir-core' ),
				'edit_items'         => esc_html__( 'Edit Projects', 'folinoir-core' ),
				'all_items'          => esc_html__( 'All Projects', 'folinoir-core' ),
				'search_items'       => esc_html__( 'Search Projects', 'folinoir-core' ),
				'items_list'         => esc_html__( 'Projects list', 'folinoir-core' ),
				'item_link'          => esc_html__( 'Project', 'folinoir-core' ),
				'item_link_name'     => esc_html__( 'Project', 'folinoir-core' ),
				'archives'           => esc_html__( 'Project Archives', 'folinoir-core' ),
				'featured_image'     => esc_html__( 'Project Cover', 'folinoir-core' ),
				'set_featured_image' => esc_html__( 'Set project cover', 'folinoir-core' ),
				'use_featured_image' => esc_html__( 'Use as project cover', 'folinoir-core' ),
				'not_found'          => esc_html__( 'No projects found', 'folinoir-core' ),
				'not_found_in_trash' => esc_html__( 'No projects found in Trash', 'folinoir-core' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'show_in_rest'  => true,
			'menu_position' => 26,
			'menu_icon'     => 'dashicons-portfolio',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'rewrite'       => array( 'slug' => 'portfolio' ),
		)
	);

	register_taxonomy(
		'folinoir_project_type',
		'folinoir_portfolio',
		array(
			'labels'            => array(
				'name'          => esc_html__( 'Project Types', 'folinoir-core' ),
				'singular_name' => esc_html__( 'Project Type', 'folinoir-core' ),
				'menu_name'     => esc_html__( 'Project Types', 'folinoir-core' ),
				'search_items'  => esc_html__( 'Search Project Types', 'folinoir-core' ),
				'all_items'     => esc_html__( 'All Project Types', 'folinoir-core' ),
				'parent_item'   => esc_html__( 'Parent Project Type', 'folinoir-core' ),
				'parent'        => esc_html__( 'Parent Project Type', 'folinoir-core' ),
				'edit_item'     => esc_html__( 'Edit Project Type', 'folinoir-core' ),
				'view_item'     => esc_html__( 'View Project Type', 'folinoir-core' ),
				'update_item'   => esc_html__( 'Update Project Type', 'folinoir-core' ),
				'add_new_item'  => esc_html__( 'Add New Type', 'folinoir-core' ),
				'new_item_name' => esc_html__( 'New Type Name', 'folinoir-core' ),
				'archives'      => esc_html__( 'Project Type Archives', 'folinoir-core' ),
				'not_found'     => esc_html__( 'No project types found', 'folinoir-core' ),
				'back_to_items' => esc_html__( '&larr; Go to Project Types', 'folinoir-core' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-type' ),
		)
	);

	register_taxonomy(
		'folinoir_project_tag',
		'folinoir_portfolio',
		array(
			'labels'            => array(
				'name'          => esc_html__( 'Project Tags', 'folinoir-core' ),
				'singular_name' => esc_html__( 'Project Tag', 'folinoir-core' ),
				'menu_name'     => esc_html__( 'Project Tags', 'folinoir-core' ),
				'search_items'  => esc_html__( 'Search Project Tags', 'folinoir-core' ),
				'popular_items' => esc_html__( 'Popular Project Tags', 'folinoir-core' ),
				'all_items'     => esc_html__( 'All Project Tags', 'folinoir-core' ),
				'most_popular'  => esc_html__( 'Most Popular', 'folinoir-core' ),
				'edit_item'     => esc_html__( 'Edit Project Tag', 'folinoir-core' ),
				'view_item'     => esc_html__( 'View Project Tag', 'folinoir-core' ),
				'add_new'       => esc_html__( 'Add New Project Tag', 'folinoir-core' ),
				'add_new_item'  => esc_html__( 'Add New Tag', 'folinoir-core' ),
				'new_item_name' => esc_html__( 'New Tag Name', 'folinoir-core' ),
				'items_list'    => esc_html__( 'Project Tags list', 'folinoir-core' ),
				'not_found'     => esc_html__( 'No project tags found', 'folinoir-core' ),
			),
			'hierarchical'      => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-tag' ),
		)
	);
}
add_action( 'init', 'folinoir_core_register_content_types' );

/**
 * Flush rewrite rules when the plugin is activated.
 *
 * @since 1.0.0
 */
function folinoir_core_activate() {
	folinoir_core_register_content_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'folinoir_core_activate' );

/**
 * Flush rewrite rules when the plugin is deactivated.
 *
 * The content types are unregistered first so their rules are removed from
 * the stored rewrite rules instead of being flushed back in.
 *
 * @since 1.0.0
 */
function folinoir_core_deactivate() {
	unregister_post_type( 'folinoir_portfolio' );
	unregister_taxonomy( 'folinoir_project_type' );
	unregister_taxonomy( 'folinoir_project_tag' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'folinoir_core_deactivate' );

/**
 * Register content types and flush rewrite rules after a theme switch.
 *
 * @since 1.0.0
 */
function folinoir_core_after_switch_theme() {
	folinoir_core_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'folinoir_core_after_switch_theme' );

/**
 * Flush rewrite rules once after a plugin update if the stored rules version
 * does not match the current plugin version.
 *
 * @since 1.0.0
 */
function folinoir_core_maybe_flush_rewrite_rules() {
	if ( get_option( 'folinoir_core_rewrite_version' ) === FOLINOIR_CORE_VERSION ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'folinoir_core_rewrite_version', FOLINOIR_CORE_VERSION );
}
add_action( 'init', 'folinoir_core_maybe_flush_rewrite_rules', 99 );
