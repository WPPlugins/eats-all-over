<?php
/**
 * The two blocks: the order button and the menu. PHP renders both, the editor shows what they will be.
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		wp_register_style( 'eatsallover-editor', EATSALLOVER_URL . 'assets/front.css', array(), EATSALLOVER_VERSION );
		wp_register_script(
			'eatsallover-blocks',
			EATSALLOVER_URL . 'assets/blocks.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
			EATSALLOVER_VERSION,
			true
		);

		register_block_type(
			EATSALLOVER_DIR . 'blocks/button',
			array(
				'render_callback' => function ( $attributes ) {
					$html = eatsallover_button_html( sanitize_text_field( $attributes['text'] ?? '' ) );
					if ( '' === $html ) {
						return '';
					}
					$align = in_array( $attributes['side'] ?? '', array( 'center', 'right' ), true ) ? $attributes['side'] : 'left';
					return '<div ' . get_block_wrapper_attributes( array( 'style' => 'text-align:' . $align ) ) . '>' . $html . '</div>';
				},
			)
		);

		register_block_type(
			EATSALLOVER_DIR . 'blocks/menu',
			array(
				'render_callback' => function () {
					$html = eatsallover_menu_html();
					return '' === $html ? '' : '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
				},
			)
		);
	}
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		$settings = eatsallover_settings();
		$data     = array(
			'connected'   => '' !== $settings['origin'],
			'name'        => $settings['name'],
			'settingsUrl' => current_user_can( 'manage_options' ) ? admin_url( 'admin.php?page=eats-all-over' ) : '',
			'menuUrl'     => '' !== $settings['origin'] ? eatsallover_shop_url( '/embed' ) : '',
			'label'       => '' !== $settings['label'] ? $settings['label'] : __( 'Order online', 'eats-all-over' ),
			'color'       => $settings['color'],
			'textColor'   => eatsallover_text_color( $settings['color'] ),
			'text'        => array(
				'connect'     => __( 'Connect your shop to show this on your website.', 'eats-all-over' ),
				'connectLink' => __( 'Connect my shop', 'eats-all-over' ),
				/* translators: %s: name of the shop. */
				'menuTitle'   => sprintf( __( 'Menu of %s', 'eats-all-over' ), $settings['name'] ),
				'menuHelp'    => __( 'Your visitors see the whole menu here, always up to date.', 'eats-all-over' ),
				'menuLink'    => __( 'See the menu', 'eats-all-over' ),
				'textLabel'   => __( 'Button text', 'eats-all-over' ),
			),
		);
		wp_add_inline_script( 'eatsallover-blocks', 'window.eatsalloverBlocks = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
	}
);
