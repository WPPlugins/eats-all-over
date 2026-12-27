<?php
/**
 * The plugin's page in the dashboard: connect the shop, then choose where it shows.
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

const EATSALLOVER_DASHBOARD = 'https://dashboard.eatsallover.com';

add_action(
	'admin_menu',
	function () {
		// One color: WordPress paints it like the other menu icons.
		$icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="black" fill-rule="evenodd" d="M22 100V64c0-7 2-13 6-18h44c4 5 6 11 6 18v36ZM41 54a5 6 0 1 0 .1 0ZM59 54a5 6 0 1 0 .1 0Z"/><path fill="black" d="M37 34C29 34 27 22 35 19 36 11 45 7 50 12c5-5 14-1 15 7 8 3 6 15-2 15v7H37Z"/></svg>';
		add_menu_page(
			'Eats All Over',
			'Eats All Over',
			'manage_options',
			'eats-all-over',
			'eatsallover_admin_page',
			'data:image/svg+xml;base64,' . base64_encode( $icon ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			58
		);
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( EATSALLOVER_FILE ),
	function ( $links ) {
		array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'admin.php?page=eats-all-over' ) ), esc_html__( 'Settings', 'eats-all-over' ) ) );
		return $links;
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $screen ) {
		if ( 'toplevel_page_eats-all-over' !== $screen ) {
			return;
		}
		wp_enqueue_style( 'eatsallover', EATSALLOVER_URL . 'assets/front.css', array(), EATSALLOVER_VERSION );
		wp_enqueue_style( 'eatsallover-admin', EATSALLOVER_URL . 'assets/admin.css', array(), EATSALLOVER_VERSION );
		wp_enqueue_script( 'eatsallover-admin', EATSALLOVER_URL . 'assets/admin.js', array(), EATSALLOVER_VERSION, true );
	}
);

/**
 * What the page says after an action, once.
 *
 * @param string $code  Message, see eatsallover_admin_notice().
 * @param string $typed Address to put back in its field.
 */
function eatsallover_back( $code, $typed = '' ) {
	set_transient( 'eatsallover_notice_' . get_current_user_id(), array( $code, $typed ), MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'admin.php?page=eats-all-over' ) );
	exit;
}

/**
 * Only an administrator, from this plugin's own form.
 *
 * @param string $action Action of the form.
 */
function eatsallover_allow( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You cannot change these settings.', 'eats-all-over' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( $action );
}

add_action(
	'admin_post_eatsallover_connect',
	function () {
		eatsallover_allow( 'eatsallover_connect' );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- eatsallover_allow() checks it.
		$typed  = isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '';
		$origin = eatsallover_origin( $typed );
		if ( '' === $origin ) {
			eatsallover_back( 'invalid', $typed );
		}
		$name = eatsallover_find_shop( $origin );
		if ( is_wp_error( $name ) ) {
			eatsallover_back( $name->get_error_code(), $typed );
		}
		eatsallover_update_settings(
			array(
				'origin' => $origin,
				'name'   => $name,
			)
		);
		eatsallover_back( 'connected' );
	}
);

add_action(
	'admin_post_eatsallover_disconnect',
	function () {
		eatsallover_allow( 'eatsallover_disconnect' );
		eatsallover_update_settings(
			array(
				'origin' => '',
				'name'   => '',
			)
		);
		eatsallover_back( 'disconnected' );
	}
);

add_action(
	'admin_post_eatsallover_button',
	function () {
		eatsallover_allow( 'eatsallover_button' );
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- eatsallover_allow() checks it.
		$color = isset( $_POST['color'] ) ? sanitize_hex_color( wp_unslash( $_POST['color'] ) ) : '';
		$label = isset( $_POST['label'] ) ? sanitize_text_field( wp_unslash( $_POST['label'] ) ) : '';
		eatsallover_update_settings(
			array(
				'floating' => isset( $_POST['floating'] ),
				'side'     => isset( $_POST['side'] ) && 'left' === $_POST['side'] ? 'left' : 'right',
				'label'    => mb_substr( $label, 0, 40 ),
				'color'    => $color && 7 === strlen( $color ) ? $color : '#1a1714',
			)
		);
		// phpcs:enable
		eatsallover_back( 'saved' );
	}
);

add_action(
	'admin_post_eatsallover_page',
	function () {
		eatsallover_allow( 'eatsallover_page' );
		$page = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => __( 'Menu', 'eats-all-over' ),
				'post_content' => '<!-- wp:eats-all-over/menu {"align":"wide"} /-->',
			)
		);
		if ( ! $page ) {
			eatsallover_back( 'page_failed' );
		}
		eatsallover_update_settings( array( 'page' => $page ) );
		wp_safe_redirect( get_edit_post_link( $page, 'raw' ) );
		exit;
	}
);

/** The message of the last action. */
function eatsallover_admin_notice() {
	$key    = 'eatsallover_notice_' . get_current_user_id();
	$notice = get_transient( $key );
	if ( ! is_array( $notice ) ) {
		return '';
	}
	delete_transient( $key );
	$messages = array(
		'connected'    => array( 'success', __( 'Your shop is connected. The order button is already on your website.', 'eats-all-over' ) ),
		'disconnected' => array( 'success', __( 'Your shop is no longer connected. The button and the menu are off your website.', 'eats-all-over' ) ),
		'saved'        => array( 'success', __( 'Saved.', 'eats-all-over' ) ),
		'invalid'      => array( 'error', __( 'That does not look like an address. It is like my-shop.eatsallover.page.', 'eats-all-over' ) ),
		'not_found'    => array( 'error', __( 'There is no Eats All Over shop at that address. Open your dashboard and copy the address of your website.', 'eats-all-over' ) ),
		'unreachable'  => array( 'error', __( 'We could not reach that address. Try again in a minute.', 'eats-all-over' ) ),
		'page_failed'  => array( 'error', __( 'The page could not be created. Try again.', 'eats-all-over' ) ),
	);
	if ( ! isset( $messages[ $notice[0] ] ) ) {
		return '';
	}
	list( $type, $message ) = $messages[ $notice[0] ];
	// The button only shows when it is on.
	if ( 'connected' === $notice[0] && ! eatsallover_settings()['floating'] ) {
		$message = __( 'Your shop is connected.', 'eats-all-over' );
	}
	wp_admin_notice( $message, array( 'type' => $type, 'dismissible' => true ) );
	return (string) $notice[1];
}

/**
 * The start of a form of this page.
 *
 * @param string $action Action.
 * @param string $css    Class.
 */
function eatsallover_form( $action, $css = '' ) {
	printf( '<form method="post" action="%s" class="%s"><input type="hidden" name="action" value="%s">', esc_url( admin_url( 'admin-post.php' ) ), esc_attr( $css ), esc_attr( $action ) );
	wp_nonce_field( $action );
}

/** The page. */
function eatsallover_admin_page() {
	$settings = eatsallover_settings();
	?>
	<div class="wrap eatsallover">
		<header class="eatsallover-head">
			<img src="<?php echo esc_url( EATSALLOVER_URL . 'assets/icon.svg' ); ?>" alt="" width="52" height="52">
			<h1>Eats All Over</h1>
			<?php if ( '' !== $settings['origin'] ) : ?>
				<a class="eatsallover-btn" href="<?php echo esc_url( EATSALLOVER_DASHBOARD . '/admin' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open my dashboard', 'eats-all-over' ); ?></a>
			<?php endif; ?>
		</header>
		<hr class="wp-header-end">
		<?php
		$typed = eatsallover_admin_notice();
		if ( '' === $settings['origin'] ) {
			eatsallover_admin_start( $typed );
		} else {
			eatsallover_admin_connected( $settings );
		}
		?>
	</div>
	<?php
}

/**
 * Before connecting: the account, then its address.
 *
 * @param string $typed Address typed before, when it failed.
 */
function eatsallover_admin_start( $typed ) {
	$signup = EATSALLOVER_DASHBOARD . '/signup';
	$lang   = strtolower( substr( get_user_locale(), 0, 2 ) );
	?>
	<div class="eatsallover-cols">
		<section class="eatsallover-card is-accent">
			<h2><?php esc_html_e( '1. Create your shop', 'eats-all-over' ); ?></h2>
			<p><?php esc_html_e( 'Your menu online for free. Take orders for pickup and delivery with no commission: 30 days free, no card.', 'eats-all-over' ); ?></p>
			<p>
				<a class="eatsallover-btn is-primary" href="<?php echo esc_url( add_query_arg( array( 'lang' => $lang, 'via' => 'wordpress' ), $signup ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Create my free account', 'eats-all-over' ); ?></a>
			</p>
			<p class="eatsallover-small">
				<?php esc_html_e( 'Coming from GloriaFood?', 'eats-all-over' ); ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'lang' => $lang, 'source' => 'gloriafood', 'via' => 'wordpress' ), $signup ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Bring your menu with its link', 'eats-all-over' ); ?></a>
			</p>
		</section>
		<section class="eatsallover-card">
			<h2><?php esc_html_e( '2. Connect it to this website', 'eats-all-over' ); ?></h2>
			<?php eatsallover_form( 'eatsallover_connect' ); ?>
				<label for="eatsallover-address"><?php esc_html_e( 'Address of your shop', 'eats-all-over' ); ?></label>
				<div class="eatsallover-line">
					<input id="eatsallover-address" name="address" type="text" inputmode="url" autocapitalize="none" autocorrect="off" spellcheck="false" required placeholder="my-shop.eatsallover.page" value="<?php echo esc_attr( $typed ); ?>">
					<button class="eatsallover-btn is-primary"><?php esc_html_e( 'Connect', 'eats-all-over' ); ?></button>
				</div>
				<p class="eatsallover-small"><?php esc_html_e( 'You see it in your Eats All Over dashboard. Your own domain works too.', 'eats-all-over' ); ?></p>
			</form>
		</section>
	</div>
	<?php
}

/**
 * Connected: the shop, the button and the menu.
 *
 * @param array $settings Settings.
 */
function eatsallover_admin_connected( $settings ) {
	$page   = $settings['page'] ? get_post( $settings['page'] ) : null;
	$page   = $page && 'trash' !== $page->post_status ? $page : null;
	$button = $settings['label'];
	?>
	<section class="eatsallover-card is-accent eatsallover-shop">
		<div>
			<h2><?php echo esc_html( $settings['name'] ); ?></h2>
			<a href="<?php echo esc_url( $settings['origin'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( (string) wp_parse_url( $settings['origin'], PHP_URL_HOST ) ); ?></a>
		</div>
		<?php eatsallover_form( 'eatsallover_disconnect' ); ?>
			<button class="eatsallover-btn"><?php esc_html_e( 'Disconnect', 'eats-all-over' ); ?></button>
		</form>
	</section>
	<div class="eatsallover-cols">
		<section class="eatsallover-card">
			<h2><?php esc_html_e( 'Order button', 'eats-all-over' ); ?></h2>
			<?php eatsallover_form( 'eatsallover_button', 'eatsallover-fields' ); ?>
				<label class="eatsallover-check">
					<input type="checkbox" name="floating" <?php checked( $settings['floating'] ); ?>>
					<?php esc_html_e( 'Show it on every page', 'eats-all-over' ); ?>
				</label>
				<div class="eatsallover-preview is-<?php echo esc_attr( $settings['side'] ); ?>" aria-hidden="true">
					<span class="eatsallover-button" style="<?php echo esc_attr( '--eatsallover-bg:' . $settings['color'] . ';--eatsallover-text:' . eatsallover_text_color( $settings['color'] ) ); ?>" data-default="<?php esc_attr_e( 'Order online', 'eats-all-over' ); ?>"><?php echo esc_html( '' !== $button ? $button : __( 'Order online', 'eats-all-over' ) ); ?></span>
				</div>
				<div class="eatsallover-grid">
					<div>
						<label for="eatsallover-label"><?php esc_html_e( 'Text', 'eats-all-over' ); ?></label>
						<input id="eatsallover-label" name="label" type="text" maxlength="40" value="<?php echo esc_attr( $button ); ?>" placeholder="<?php esc_attr_e( 'Order online', 'eats-all-over' ); ?>">
					</div>
					<div>
						<label for="eatsallover-side"><?php esc_html_e( 'Corner', 'eats-all-over' ); ?></label>
						<select id="eatsallover-side" name="side">
							<option value="right" <?php selected( $settings['side'], 'right' ); ?>><?php esc_html_e( 'Right', 'eats-all-over' ); ?></option>
							<option value="left" <?php selected( $settings['side'], 'left' ); ?>><?php esc_html_e( 'Left', 'eats-all-over' ); ?></option>
						</select>
					</div>
					<div>
						<label for="eatsallover-color"><?php esc_html_e( 'Color', 'eats-all-over' ); ?></label>
						<input id="eatsallover-color" name="color" type="color" value="<?php echo esc_attr( $settings['color'] ); ?>">
					</div>
				</div>
				<p><button class="eatsallover-btn is-primary"><?php esc_html_e( 'Save', 'eats-all-over' ); ?></button></p>
			</form>
		</section>
		<section class="eatsallover-card">
			<h2><?php esc_html_e( 'Menu on your website', 'eats-all-over' ); ?></h2>
			<?php if ( $page ) : ?>
				<p><?php esc_html_e( 'Your menu page is ready. When you change a dish or a price, it changes here too.', 'eats-all-over' ); ?></p>
				<p class="eatsallover-line">
					<a class="eatsallover-btn is-primary" href="<?php echo esc_url( (string) get_edit_post_link( $page, 'raw' ) ); ?>"><?php 'publish' === $page->post_status ? esc_html_e( 'Edit the page', 'eats-all-over' ) : esc_html_e( 'Review and publish', 'eats-all-over' ); ?></a>
					<a class="eatsallover-btn" href="<?php echo esc_url( (string) ( 'publish' === $page->post_status ? get_permalink( $page ) : get_preview_post_link( $page ) ) ); ?>" target="_blank"><?php esc_html_e( 'See it', 'eats-all-over' ); ?></a>
				</p>
			<?php else : ?>
				<p><?php esc_html_e( 'A page with your whole menu. When you change a dish or a price, it changes here too.', 'eats-all-over' ); ?></p>
				<?php eatsallover_form( 'eatsallover_page' ); ?>
					<p><button class="eatsallover-btn is-primary"><?php esc_html_e( 'Create the menu page', 'eats-all-over' ); ?></button></p>
				</form>
			<?php endif; ?>
			<details>
				<summary><?php esc_html_e( 'Put it somewhere else', 'eats-all-over' ); ?></summary>
				<p><?php esc_html_e( 'In the editor, add the block "Order button" or "Shop menu". In any other builder, paste one of these:', 'eats-all-over' ); ?></p>
				<p><code>[eatsallover_menu]</code></p>
				<p><code>[eatsallover_button]</code></p>
			</details>
		</section>
	</div>
	<?php
}
