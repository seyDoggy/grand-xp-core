<?php
/**
 * Virtual Page Hierarchy (Admin Sections taxonomy + Pages filter dropdown).
 * Preserves existing 'page_section' taxonomy slug and terms in the database.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'gxp_core_register_page_sections' );
function gxp_core_register_page_sections() {
	$labels = array(
		'name'              => 'Admin Sections',
		'singular_name'     => 'Section',
		'menu_name'         => 'Page Sections',
		'search_items'      => 'Search Sections',
		'all_items'         => 'All Sections',
		'parent_item'       => 'Parent Section',
		'parent_item_colon' => 'Parent Section:',
		'edit_item'         => 'Edit Section',
		'update_item'       => 'Update Section',
		'add_new_item'      => 'Add New Section',
		'new_item_name'     => 'New Section Name',
	);

	$args = array(
		'hierarchical'       => true,
		'labels'             => $labels,
		'show_ui'            => true,
		'show_admin_column'  => true,
		'query_var'          => true,
		'rewrite'            => false, // Flat URLs preserved.
		'public'             => false, // No frontend archive.
		'show_in_rest'       => true,  // Block Editor support.
		'show_in_quick_edit' => true,  // Native Quick/Bulk Edit support.
	);

	register_taxonomy( 'page_section', array( 'page' ), $args );
}

add_action( 'restrict_manage_posts', 'gxp_core_filter_pages_by_section' );
function gxp_core_filter_pages_by_section( $post_type ) {
	if ( 'page' !== $post_type ) {
		return;
	}

	$taxonomy = 'page_section';
	$selected = isset( $_GET[ $taxonomy ] ) ? sanitize_text_field( wp_unslash( $_GET[ $taxonomy ] ) ) : '';

	wp_dropdown_categories(
		array(
			'show_option_all' => 'Show All Sections',
			'taxonomy'        => $taxonomy,
			'name'            => $taxonomy,
			'orderby'         => 'name',
			'selected'        => $selected,
			'hierarchical'    => true,
			'value_field'     => 'slug',
			'depth'           => 3,
			'show_count'      => true,
			'hide_empty'      => false,
		)
	);
}
