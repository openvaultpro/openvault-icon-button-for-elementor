<?php
/**
 * Plugin Name:       OpenVault Icon Button for Elementor
 * Plugin URI:        https://openvault.pro/plugins/openvault-icon-button-for-elementor
 * Description:       Button with icon for Elementor V4 (atomic editor): any SVG or library icon, before or after the text, with modern hover effects and icon animations. Lightweight: a small stylesheet, plus 1 KB of JavaScript only for the pointer effects.
 * Version:           1.0.8
 * Author:            OpenVault
 * Author URI:        https://openvault.pro
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       openvault-icon-button-for-elementor
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OPENVAULT_ICON_BUTTON_VERSION', '1.0.8' );
define( 'OPENVAULT_ICON_BUTTON_FILE', __FILE__ );

/**
 * The widget class extends Elementor's atomic base, so it is only loaded once
 * Elementor has registered its widgets and only if the V4 atomic runtime exists.
 */
add_action(
	'elementor/widgets/register',
	static function ( $widgets_manager ) {
		if ( ! class_exists( '\Elementor\Modules\AtomicWidgets\Elements\Base\Atomic_Widget_Base' ) ) {
			return;
		}
		require_once __DIR__ . '/includes/class-icon-button-widget.php';
		$widgets_manager->register( new \OpenVault\IconButton\Icon_Button_Widget() );
	}
);

/** Same "OpenVault" panel category as the other OpenVault widgets: registering it twice is harmless. */
add_action(
	'elementor/elements/categories_registered',
	static function ( $elements_manager ) {
		$elements_manager->add_category(
			'openvault',
			array(
				'title' => esc_html__( 'OpenVault', 'openvault-icon-button-for-elementor' ),
				'icon'  => 'eicon-plug',
			)
		);
	}
);

/** Registered everywhere, enqueued by Elementor only on pages that use the widget. */
add_action(
	'elementor/frontend/after_register_styles',
	static function () {
		wp_register_style(
			'openvault-icon-button',
			plugins_url( 'assets/icon-button.css', __FILE__ ),
			array(),
			OPENVAULT_ICON_BUTTON_VERSION
		);
	}
);

add_action(
	'elementor/frontend/after_register_scripts',
	static function () {
		wp_register_script(
			'openvault-icon-button',
			plugins_url( 'assets/icon-button.js', __FILE__ ),
			array(),
			OPENVAULT_ICON_BUTTON_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/** The editor canvas re-renders widgets on every change: it always gets both files. */
add_action(
	'elementor/preview/enqueue_styles',
	static function () {
		wp_enqueue_style( 'openvault-icon-button' );
		wp_enqueue_script( 'openvault-icon-button' );
	}
);

/** Notice when Elementor is active but the V4 atomic editor is not. */
add_action(
	'admin_notices',
	static function () {
		if ( ! did_action( 'elementor/loaded' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		if ( class_exists( '\Elementor\Modules\AtomicWidgets\Elements\Base\Atomic_Widget_Base' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>'
			. esc_html__( 'OpenVault Icon Button needs Elementor 4 with the atomic editor (V4) enabled.', 'openvault-icon-button-for-elementor' )
			. '</p></div>';
	}
);
