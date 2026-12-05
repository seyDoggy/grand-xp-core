<?php
/**
 * Duplicate Post / Page as Draft (replaces Duplicate Page plugin).
 * Copies post content, taxonomies (including Page Sections), and all post meta safely via WP APIs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'post_row_actions', 'gxp_core_duplicate_post_link', 10, 2 );
add_filter( 'page_row_actions', 'gxp_core_duplicate_post_link', 10, 2 );
function gxp_core_duplicate_post_link( $actions, $post ) {
	if ( current_user_can( 'edit_post', $post->ID ) ) {
		$url = wp_nonce_url(
			admin_url( 'admin.php?action=gxp_core_duplicate_post_as_draft&post=' . absint( $post->ID ) ),
			'gxp_duplicate_post_' . $post->ID,
			'duplicate_nonce'
		);
		$actions['duplicate'] = '<a href="' . esc_url( $url ) . '" title="Duplicate this item" rel="permalink">Duplicate</a>';
	}
	return $actions;
}

add_action( 'admin_action_gxp_core_duplicate_post_as_draft', 'gxp_core_duplicate_post_as_draft' );
function gxp_core_duplicate_post_as_draft() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : ( isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0 );

	if ( ! $post_id || ! isset( $_GET['duplicate_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['duplicate_nonce'] ) ), 'gxp_duplicate_post_' . $post_id ) ) {
		wp_die( 'Invalid or missing duplicate request.' );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( 'You do not have permission to duplicate this item.' );
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		wp_die( 'Post creation failed: could not find original post ' . esc_html( (string) $post_id ) );
	}

	$args = array(
		'comment_status' => $post->comment_status,
		'ping_status'    => $post->ping_status,
		'post_author'    => get_current_user_id(),
		'post_content'   => wp_slash( $post->post_content ),
		'post_excerpt'   => $post->post_excerpt,
		'post_name'      => $post->post_name,
		'post_parent'    => $post->post_parent,
		'post_password'  => $post->post_password,
		'post_status'    => 'draft',
		'post_title'     => $post->post_title . ' (Copy)',
		'post_type'      => $post->post_type,
		'to_ping'        => $post->to_ping,
		'menu_order'     => $post->menu_order,
	);

	$new_post_id = wp_insert_post( $args );
	if ( is_wp_error( $new_post_id ) || ! $new_post_id ) {
		wp_die( 'Post duplication failed.' );
	}

	// Copy taxonomies (categories, tags, page_section, etc.).
	$taxonomies = get_object_taxonomies( $post->post_type );
	foreach ( $taxonomies as $taxonomy ) {
		$post_terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'slugs' ) );
		if ( ! is_wp_error( $post_terms ) ) {
			wp_set_object_terms( $new_post_id, $post_terms, $taxonomy, false );
		}
	}

	// Copy post meta safely via WP API (handles serialized data cleanly, avoids raw SQL).
	$all_meta = get_post_meta( $post_id );
	if ( is_array( $all_meta ) ) {
		$skip_keys = array( '_wp_old_slug', '_edit_lock', '_edit_last' );
		foreach ( $all_meta as $meta_key => $values ) {
			if ( in_array( $meta_key, $skip_keys, true ) ) {
				continue;
			}
			foreach ( $values as $meta_value ) {
				add_post_meta( $new_post_id, $meta_key, maybe_unserialize( $meta_value ) );
			}
		}
	}

	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
	exit;
}
