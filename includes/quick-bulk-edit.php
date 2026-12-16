<?php
/**
 * Scalable Quick & Bulk Edit for Grand Experiences Custom Fields.
 * Preserves all existing post meta keys across Pages and Posts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gxp_core_get_quick_edit_fields() {
	return array(
		'ge_show_title'      => 'Show Title',
		'fh_item_id'         => 'FH Item ID',
		'fh_flow_id'         => 'FH Flow ID',
		'fh_cta_text'        => 'FH Button Text',
		'ge_header_cta_url'  => 'Header CTA URL',
		'ge_hide_header_cta' => 'Hide Header CTA',
	);
}

/**
 * Sanitize a Quick/Bulk Edit custom field value according to its meta key.
 */
function gxp_core_sanitize_quick_edit_value( $key, $value ) {
	if ( 'ge_header_cta_url' === $key ) {
		return esc_url_raw( trim( (string) $value ) );
	}
	return sanitize_text_field( $value );
}

// Register post meta so keys are properly typed and available to the Block Editor / REST API.
add_action( 'init', 'gxp_core_register_custom_meta' );
function gxp_core_register_custom_meta() {
	$fields = gxp_core_get_quick_edit_fields();
	foreach ( array( 'post', 'page' ) as $post_type ) {
		foreach ( $fields as $key => $label ) {
			$sanitize_callback = ( 'ge_header_cta_url' === $key ) ? 'esc_url_raw' : 'sanitize_text_field';
			register_post_meta(
				$post_type,
				$key,
				array(
					'single'            => true,
					'type'              => 'string',
					'show_in_rest'      => true,
					'sanitize_callback' => $sanitize_callback,
					'auth_callback'     => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}

// Add admin list columns.
add_filter( 'manage_page_posts_columns', 'gxp_core_add_columns' );
add_filter( 'manage_posts_columns', 'gxp_core_add_columns' );
function gxp_core_add_columns( $columns ) {
	$fields = gxp_core_get_quick_edit_fields();
	foreach ( $fields as $key => $label ) {
		$columns[ $key ] = $label;
	}
	return $columns;
}

// Populate admin list columns (+ hidden div for Quick Edit JS).
add_action( 'manage_pages_custom_column', 'gxp_core_render_column_content', 10, 2 );
add_action( 'manage_posts_custom_column', 'gxp_core_render_column_content', 10, 2 );
function gxp_core_render_column_content( $column_name, $post_id ) {
	$fields = gxp_core_get_quick_edit_fields();
	if ( array_key_exists( $column_name, $fields ) ) {
		$value = get_post_meta( $post_id, $column_name, true );
		echo '<span class="ge-admin-view">' . esc_html( $value ) . '</span>';
		echo '<div class="ge-hidden-value" data-field="' . esc_attr( $column_name ) . '" style="display:none;">' . esc_html( $value ) . '</div>';
	}
}

// Add inputs to Quick Edit and Bulk Edit.
add_action( 'quick_edit_custom_box', 'gxp_core_add_quick_edit_inputs', 10, 2 );
add_action( 'bulk_edit_custom_box', 'gxp_core_add_quick_edit_inputs', 10, 2 );
function gxp_core_add_quick_edit_inputs( $column_name, $post_type ) {
	$fields = gxp_core_get_quick_edit_fields();
	if ( array_key_exists( $column_name, $fields ) ) {
		?>
		<fieldset class="inline-edit-col-right">
			<div class="inline-edit-col">
				<label>
					<span class="title"><?php echo esc_html( $fields[ $column_name ] ); ?></span>
					<span class="input-text-wrap">
						<input type="text" name="<?php echo esc_attr( $column_name ); ?>" class="ge-input-<?php echo esc_attr( $column_name ); ?>" value="">
					</span>
				</label>
			</div>
		</fieldset>
		<?php
	}
}

// Populate Quick Edit inputs from hidden column data (Bulk Edit stays blank).
add_action( 'admin_footer', 'gxp_core_quick_edit_script' );
function gxp_core_quick_edit_script() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit' !== $screen->base ) {
		return;
	}
	?>
	<script type="text/javascript">
	jQuery(document).ready(function($) {
		if (typeof inlineEditPost === 'undefined') {
			return;
		}
		var $wp_inline_edit = inlineEditPost.edit;

		inlineEditPost.edit = function( id ) {
			$wp_inline_edit.apply( this, arguments );

			var post_id = 0;
			if ( typeof( id ) === 'object' ) {
				post_id = parseInt( this.getId( id ), 10 );
			}

			if ( post_id > 0 ) {
				var $row      = $( '#post-' + post_id );
				var $edit_row = $( '#edit-' + post_id );

				$row.find( '.ge-hidden-value' ).each(function() {
					var field_name = $(this).data('field');
					var value      = $(this).text();
					$edit_row.find( 'input[name="' + field_name + '"]' ).val( value );
				});
			}
		};
	});
	</script>
	<?php
}

// Smart save for both Quick Edit and Bulk Edit.
add_action( 'save_post', 'gxp_core_save_quick_edit' );
function gxp_core_save_quick_edit( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = gxp_core_get_quick_edit_fields();
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';

	foreach ( $fields as $key => $label ) {
		if ( isset( $_REQUEST[ $key ] ) ) {
			$value = gxp_core_sanitize_quick_edit_value( $key, wp_unslash( $_REQUEST[ $key ] ) );

			// Quick Edit / Standard Edit: allow wiping values; Bulk Edit: only overwrite when non-empty.
			if ( 'inline-save' === $action || 'editpost' === $action ) {
				update_post_meta( $post_id, $key, $value );
			} elseif ( '' !== $value ) {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
