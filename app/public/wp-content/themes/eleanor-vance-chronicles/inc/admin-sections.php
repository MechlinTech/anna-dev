<?php
/**
 * Admin screens for managing the Home and Characters page sections.
 *
 * Adds a "Page Sections" menu where the client can add, edit, reorder, hide, duplicate and
 * delete sections and replace their images from the Media Library, without touching code.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability needed to manage sections.
 *
 * @return string
 */
function ev_sections_capability() {
	return 'edit_pages';
}

/**
 * Register the two settings (one per page) and let editors save them.
 */
function ev_register_section_settings() {
	foreach ( ev_section_pages() as $page => $config ) {
		register_setting(
			'ev_sections_' . $page,
			$config['option'],
			array(
				'type'              => 'array',
				'default'           => null,
				'show_in_rest'      => false,
				'sanitize_callback' => static function ( $value ) use ( $page ) {
					return ev_sanitize_sections( $value, $page );
				},
			)
		);

		add_filter(
			'option_page_capability_ev_sections_' . $page,
			static function () {
				return ev_sections_capability();
			}
		);
	}
}
add_action( 'admin_init', 'ev_register_section_settings' );

/**
 * Add the "Page Sections" menu.
 */
function ev_register_sections_menu() {
	add_menu_page(
		__( 'Page Sections', 'eleanor-vance' ),
		__( 'Page Sections', 'eleanor-vance' ),
		ev_sections_capability(),
		'ev-sections-home',
		static function () {
			ev_render_sections_admin( 'home' );
		},
		'dashicons-layout',
		21
	);

	add_submenu_page(
		'ev-sections-home',
		__( 'Home Page Sections', 'eleanor-vance' ),
		__( 'Home', 'eleanor-vance' ),
		ev_sections_capability(),
		'ev-sections-home'
	);

	add_submenu_page(
		'ev-sections-home',
		__( 'Characters Page Sections', 'eleanor-vance' ),
		__( 'Characters', 'eleanor-vance' ),
		ev_sections_capability(),
		'ev-sections-characters',
		static function () {
			ev_render_sections_admin( 'characters' );
		}
	);
}
add_action( 'admin_menu', 'ev_register_sections_menu' );

/**
 * Add an "Edit Page Sections" shortcut to the admin bar on the pages that use sections.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function ev_sections_admin_bar( $bar ) {
	if ( is_admin() || ! current_user_can( ev_sections_capability() ) ) {
		return;
	}

	$page = '';
	if ( is_front_page() ) {
		$page = 'home';
	} elseif ( is_page( 'characters' ) ) {
		$page = 'characters';
	}

	if ( '' === $page ) {
		return;
	}

	$bar->add_node(
		array(
			'id'    => 'ev-edit-sections',
			'title' => __( 'Edit Page Sections', 'eleanor-vance' ),
			'href'  => admin_url( 'admin.php?page=ev-sections-' . $page ),
		)
	);
}
add_action( 'admin_bar_menu', 'ev_sections_admin_bar', 90 );

/**
 * Load the media library, sortable list and styles on the sections screens only.
 */
function ev_sections_admin_assets() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 0 !== strpos( $page, 'ev-sections-' ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'ev-sections-admin',
		get_template_directory_uri() . '/assets/js/admin-sections.js',
		array( 'jquery', 'jquery-ui-sortable', 'media-editor' ),
		'2.0.0',
		true
	);

	wp_localize_script(
		'ev-sections-admin',
		'evSectionsAdmin',
		array(
			'confirmDelete' => __( 'Delete this section? You can still leave the page without saving to undo it.', 'eleanor-vance' ),
			'chooseImage'   => __( 'Choose an image', 'eleanor-vance' ),
			'chooseVideo'   => __( 'Choose a video', 'eleanor-vance' ),
			'useMedia'      => __( 'Use this file', 'eleanor-vance' ),
			'noImage'       => __( 'No image', 'eleanor-vance' ),
			'noVideo'       => __( 'No video', 'eleanor-vance' ),
			'leave'         => __( 'You have unsaved changes.', 'eleanor-vance' ),
			'untitled'      => __( '(untitled)', 'eleanor-vance' ),
		)
	);

	wp_register_style( 'ev-sections-admin', false, array(), '2.0.0' );
	wp_enqueue_style( 'ev-sections-admin' );
	wp_add_inline_style( 'ev-sections-admin', ev_sections_admin_css() );
}
add_action( 'admin_enqueue_scripts', 'ev_sections_admin_assets' );

/**
 * Styles for the sections screens.
 *
 * @return string
 */
function ev_sections_admin_css() {
	return <<<'CSS'
.ev-sections-admin { max-width: 980px; }
.ev-sections-admin .ev-lead { font-size: 14px; color: #50575e; margin: 6px 0 18px; max-width: 720px; }
.ev-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 14px 16px; margin: 0 0 16px; background: #fff; border: 1px solid #dcdcde; border-radius: 6px; }
.ev-toolbar select { min-width: 220px; }
.ev-toolbar__spacer { flex: 1 1 auto; }
.ev-toolbar .description { flex-basis: 100%; margin: 0; }
.ev-list { margin: 0; padding: 0; }
.ev-card { background: #fff; border: 1px solid #dcdcde; border-radius: 6px; margin: 0 0 10px; box-shadow: 0 1px 1px rgba(0,0,0,.03); }
.ev-card.is-off { opacity: .62; }
.ev-card--placeholder { border: 2px dashed #8c8f94; background: #f6f7f7; visibility: visible !important; }
.ev-card__head { display: flex; align-items: center; gap: 10px; padding: 8px 10px; }
.ev-card__handle { cursor: move; color: #8c8f94; flex: 0 0 auto; }
.ev-card__icon { color: #2271b1; flex: 0 0 auto; }
.ev-card__toggle { flex: 1 1 auto; display: flex; align-items: baseline; gap: 10px; min-width: 0; padding: 6px 4px; background: none; border: 0; text-align: left; cursor: pointer; font-size: 14px; }
.ev-card__type { font-weight: 600; white-space: nowrap; }
.ev-card__summary { color: #646970; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.ev-card__vis { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; color: #50575e; white-space: nowrap; }
.ev-card__actions { display: inline-flex; gap: 2px; }
.ev-card__actions .button { padding: 0 6px; min-height: 28px; line-height: 1; }
.ev-card__actions .dashicons { font-size: 18px; width: 18px; height: 18px; line-height: 26px; }
.ev-card__body { padding: 4px 18px 18px; border-top: 1px solid #f0f0f1; }
.ev-card__desc { color: #646970; margin: 12px 0 4px; }
.ev-field { margin: 14px 0 0; }
.ev-field__label { display: block; font-weight: 600; margin: 0 0 4px; }
.ev-field .description { margin: 4px 0 0; }
.ev-field-group { margin: 22px 0 -4px; padding: 0 0 6px; border-bottom: 1px solid #dcdcde; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; color: #2271b1; }
.ev-media { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
.ev-media__preview { width: 96px; height: 72px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #f0f0f1 repeating-conic-gradient(#e2e4e7 0 25%, #f0f0f1 0 50%) 50% / 14px 14px; border: 1px solid #dcdcde; border-radius: 4px; color: #646970; font-size: 11px; text-align: center; }
.ev-media__preview img { max-width: 100%; max-height: 100%; object-fit: contain; }
.ev-media__file { padding: 4px; word-break: break-all; }
.ev-media__remove { color: #b32d2e; }
.ev-empty { padding: 28px; text-align: center; background: #fff; border: 1px dashed #c3c4c7; border-radius: 6px; color: #646970; }
.ev-footer { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; margin-top: 18px; }
.ev-reset { margin-top: 30px; padding-top: 16px; border-top: 1px solid #dcdcde; }
@media (max-width: 782px) { .ev-card__head { flex-wrap: wrap; } .ev-card__vis { order: 5; } }
CSS;
}

/**
 * Starting values for a section that has just been added.
 *
 * @param string $type Section type.
 * @return array<string,mixed>
 */
function ev_new_section( $type ) {
	$section = ev_normalize_section(
		array(
			'type'    => $type,
			'uid'     => '',
			'enabled' => 1,
		)
	);

	foreach ( ev_section_fields( $type ) as $key => $field ) {
		if ( 'select' === $field['type'] ) {
			$section[ $key ] = (string) key( $field['options'] );
		}
	}

	if ( 'feature' === $type ) {
		$section['button_label'] = __( 'Learn more', 'eleanor-vance' );
	}

	return $section;
}

/**
 * Print one field of a section card.
 *
 * @param string              $name    Input name prefix, e.g. ev_sections_home[2].
 * @param string              $key     Field key.
 * @param array<string,mixed> $field   Field definition.
 * @param array<string,mixed> $section Section values.
 * @param string              $summary Key of the field that titles the card.
 */
function ev_admin_field( $name, $key, $field, $section, $summary ) {
	$value = isset( $section[ $key ] ) ? $section[ $key ] : '';
	$input = $name . '[' . $key . ']';

	if ( ! empty( $field['heading'] ) ) {
		echo '<h4 class="ev-field-group">' . esc_html( $field['heading'] ) . '</h4>';
	}

	echo '<div class="ev-field">';

	if ( in_array( $field['type'], array( 'image', 'video' ), true ) ) {
		$id      = isset( $section[ $key . '_id' ] ) ? absint( $section[ $key . '_id' ] ) : 0;
		$is_img  = 'image' === $field['type'];
		$size    = isset( $field['size'] ) ? $field['size'] : 'large';
		$url     = ev_media_url( $value, $id, $is_img ? $size : '' );
		$preview = '';

		if ( $url && $is_img ) {
			$preview = '<img src="' . esc_url( $url ) . '" alt="" />';
		} elseif ( $url ) {
			$preview = '<span class="ev-media__file">' . esc_html( wp_basename( $url ) ) . '</span>';
		} else {
			$preview = esc_html( $is_img ? __( 'No image', 'eleanor-vance' ) : __( 'No video', 'eleanor-vance' ) );
		}

		echo '<span class="ev-field__label">' . esc_html( $field['label'] ) . '</span>';
		echo '<div class="ev-media" data-kind="' . esc_attr( $field['type'] ) . '">';
		echo '<div class="ev-media__preview">' . $preview . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
		echo '<input type="hidden" class="ev-media__url" name="' . esc_attr( $input ) . '" value="' . esc_attr( $value ) . '" />';
		echo '<input type="hidden" class="ev-media__id" name="' . esc_attr( $name . '[' . $key . '_id]' ) . '" value="' . esc_attr( $id ) . '" />';
		echo '<button type="button" class="button ev-media__choose">' . esc_html( $is_img ? __( 'Choose / upload image', 'eleanor-vance' ) : __( 'Choose / upload video', 'eleanor-vance' ) ) . '</button>';
		echo '<button type="button" class="button-link ev-media__remove">' . esc_html__( 'Remove', 'eleanor-vance' ) . '</button>';
		echo '</div>';
	} else {
		echo '<label><span class="ev-field__label">' . esc_html( $field['label'] ) . '</span>';

		if ( 'textarea' === $field['type'] ) {
			echo '<textarea class="widefat" rows="' . ( 'bio' === $key || 'text' === $key || 'subtitle' === $key ? 4 : 3 ) . '" name="' . esc_attr( $input ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'select' === $field['type'] ) {
			echo '<select class="widefat" name="' . esc_attr( $input ) . '">';
			foreach ( $field['options'] as $option_value => $option_label ) {
				echo '<option value="' . esc_attr( $option_value ) . '"' . selected( (string) $value, (string) $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
			}
			echo '</select>';
		} else {
			$attrs = $summary === $key ? ' data-ev-summary' : '';
			$ph    = 'link' === $field['type'] ? ' placeholder="https://"' : '';
			echo '<input type="text" class="widefat" name="' . esc_attr( $input ) . '" value="' . esc_attr( $value ) . '"' . $attrs . $ph . ' />'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attributes.
		}

		echo '</label>';
	}

	if ( ! empty( $field['help'] ) ) {
		echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
	}

	echo '</div>';
}

/**
 * Print one collapsible section card.
 *
 * @param string              $option  Option name, which prefixes every input name.
 * @param string|int          $index   Position in the list (or a placeholder for the JS template).
 * @param array<string,mixed> $section Section values.
 */
function ev_admin_section_card( $option, $index, $section ) {
	$types = ev_section_types();
	$type  = $section['type'];
	$def   = $types[ $type ];
	$name  = $option . '[' . $index . ']';
	$title = isset( $section[ $def['summary'] ] ) ? (string) $section[ $def['summary'] ] : '';
	?>
	<div class="ev-card<?php echo empty( $section['enabled'] ) ? ' is-off' : ''; ?>" data-type="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>[uid]" value="<?php echo esc_attr( $section['uid'] ); ?>" />
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>[type]" value="<?php echo esc_attr( $type ); ?>" />
		<div class="ev-card__head">
			<span class="dashicons dashicons-menu ev-card__handle" title="<?php esc_attr_e( 'Drag to reorder', 'eleanor-vance' ); ?>"></span>
			<span class="dashicons dashicons-<?php echo esc_attr( $def['icon'] ); ?> ev-card__icon" aria-hidden="true"></span>
			<button type="button" class="ev-card__toggle" aria-expanded="false">
				<span class="ev-card__type"><?php echo esc_html( $def['label'] ); ?></span>
				<span class="ev-card__summary"><?php echo esc_html( '' !== $title ? $title : __( '(untitled)', 'eleanor-vance' ) ); ?></span>
			</button>
			<label class="ev-card__vis">
				<input type="hidden" name="<?php echo esc_attr( $name ); ?>[enabled]" value="0" />
				<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( ! empty( $section['enabled'] ) ); ?> />
				<?php esc_html_e( 'Visible', 'eleanor-vance' ); ?>
			</label>
			<span class="ev-card__actions">
				<button type="button" class="button ev-up" title="<?php esc_attr_e( 'Move up', 'eleanor-vance' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span><span class="screen-reader-text"><?php esc_html_e( 'Move up', 'eleanor-vance' ); ?></span></button>
				<button type="button" class="button ev-down" title="<?php esc_attr_e( 'Move down', 'eleanor-vance' ); ?>"><span class="dashicons dashicons-arrow-down-alt2"></span><span class="screen-reader-text"><?php esc_html_e( 'Move down', 'eleanor-vance' ); ?></span></button>
				<button type="button" class="button ev-dup" title="<?php esc_attr_e( 'Duplicate', 'eleanor-vance' ); ?>"><span class="dashicons dashicons-admin-page"></span><span class="screen-reader-text"><?php esc_html_e( 'Duplicate', 'eleanor-vance' ); ?></span></button>
				<button type="button" class="button ev-del" title="<?php esc_attr_e( 'Delete', 'eleanor-vance' ); ?>"><span class="dashicons dashicons-trash"></span><span class="screen-reader-text"><?php esc_html_e( 'Delete', 'eleanor-vance' ); ?></span></button>
			</span>
		</div>
		<div class="ev-card__body" hidden>
			<p class="ev-card__desc"><?php echo esc_html( $def['desc'] ); ?></p>
			<?php
			foreach ( $def['fields'] as $key => $field ) {
				ev_admin_field( $name, $key, $field, $section, $def['summary'] );
			}
			?>
		</div>
	</div>
	<?php
}

/**
 * Print the management screen for one page.
 *
 * @param string $page Page key.
 */
function ev_render_sections_admin( $page ) {
	if ( ! current_user_can( ev_sections_capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to manage page sections.', 'eleanor-vance' ) );
	}

	$pages    = ev_section_pages();
	$config   = $pages[ $page ];
	$option   = $config['option'];
	$types    = ev_section_types();
	$sections = ev_get_sections( $page );
	$stored   = is_array( get_option( $option, null ) );
	$reset    = isset( $_GET['reset'] ) && '1' === $_GET['reset']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap ev-sections-admin">
		<h1 class="wp-heading-inline">
			<?php
			/* translators: %s: page name */
			echo esc_html( sprintf( __( '%s Page Sections', 'eleanor-vance' ), $config['label'] ) );
			?>
		</h1>
		<a class="page-title-action" href="<?php echo esc_url( ev_section_page_url( $page ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View page', 'eleanor-vance' ); ?></a>
		<hr class="wp-header-end" />

		<?php settings_errors(); ?>
		<?php if ( $reset ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'This page is back to the original content and layout.', 'eleanor-vance' ); ?></p></div>
		<?php endif; ?>
		<?php if ( ! $stored ) : ?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'This page is showing the theme’s original content. Make a change and save to start customising it.', 'eleanor-vance' ); ?></p></div>
		<?php endif; ?>

		<p class="ev-lead"><?php esc_html_e( 'The page is built from the sections below, in this order. Drag a section by its handle (or use the arrows) to reorder it, switch “Visible” off to hide it without deleting it, and open a section to edit its text and images. New sections automatically use the site’s design.', 'eleanor-vance' ); ?></p>

		<form method="post" action="options.php" id="ev-sections-form">
			<?php settings_fields( 'ev_sections_' . $page ); ?>

			<div class="ev-toolbar">
				<label for="ev-add-type"><strong><?php esc_html_e( 'Add a section', 'eleanor-vance' ); ?></strong></label>
				<select id="ev-add-type">
					<?php foreach ( $config['types'] as $type ) : ?>
						<option value="<?php echo esc_attr( $type ); ?>" data-desc="<?php echo esc_attr( $types[ $type ]['desc'] ); ?>"><?php echo esc_html( $types[ $type ]['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="button" class="button button-secondary" id="ev-add-section"><?php esc_html_e( 'Add section', 'eleanor-vance' ); ?></button>
				<span class="ev-toolbar__spacer"></span>
				<button type="button" class="button-link" id="ev-expand-all"><?php esc_html_e( 'Expand all', 'eleanor-vance' ); ?></button>
				<button type="button" class="button-link" id="ev-collapse-all"><?php esc_html_e( 'Collapse all', 'eleanor-vance' ); ?></button>
				<p class="description" id="ev-add-desc"></p>
			</div>

			<div class="ev-list" id="ev-sections-list" data-option="<?php echo esc_attr( $option ); ?>">
				<?php
				foreach ( $sections as $index => $section ) {
					ev_admin_section_card( $option, $index, $section );
				}
				?>
			</div>
			<p class="ev-empty" id="ev-empty" <?php echo $sections ? 'hidden' : ''; ?>><?php esc_html_e( 'No sections yet. Choose a type above and click “Add section”.', 'eleanor-vance' ); ?></p>

			<div class="ev-footer">
				<?php submit_button( __( 'Save changes', 'eleanor-vance' ), 'primary large', 'submit', false ); ?>
				<span class="description"><?php esc_html_e( 'Changes appear on the website as soon as you save.', 'eleanor-vance' ); ?></span>
			</div>
		</form>

		<?php foreach ( $config['types'] as $type ) : ?>
			<template id="ev-tpl-<?php echo esc_attr( $type ); ?>">
				<?php ev_admin_section_card( $option, '__INDEX__', ev_new_section( $type ) ); ?>
			</template>
		<?php endforeach; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ev-reset" onsubmit="return window.confirm('<?php echo esc_js( __( 'Replace this page with the original content and layout? Your changes to this page will be lost.', 'eleanor-vance' ) ); ?>');">
			<input type="hidden" name="action" value="ev_reset_sections" />
			<input type="hidden" name="page_key" value="<?php echo esc_attr( $page ); ?>" />
			<?php wp_nonce_field( 'ev_reset_sections_' . $page ); ?>
			<button type="submit" class="button-link button-link-delete"><?php esc_html_e( 'Reset this page to the original content and layout', 'eleanor-vance' ); ?></button>
		</form>
	</div>
	<?php
}

/**
 * Put a page back to the theme's original sections.
 */
function ev_handle_reset_sections() {
	$page  = isset( $_POST['page_key'] ) ? sanitize_key( wp_unslash( $_POST['page_key'] ) ) : '';
	$pages = ev_section_pages();

	if ( ! isset( $pages[ $page ] ) || ! current_user_can( ev_sections_capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to do that.', 'eleanor-vance' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'ev_reset_sections_' . $page );
	delete_option( $pages[ $page ]['option'] );

	wp_safe_redirect( admin_url( 'admin.php?page=ev-sections-' . $page . '&reset=1' ) );
	exit;
}
add_action( 'admin_post_ev_reset_sections', 'ev_handle_reset_sections' );
