<?php
/**
 * Train Watch
 *
 * @package           TrainWatch
 * @author            Anouar-Anthony Tel
 *
 * @wordpress-plugin
 * Plugin Name:       Train Watch
 * Description:       This plugin allows you to add train disruptions to your website from NS.
 * Version:           0.0.1
 * Requires PHP:      8.2
 * Author:            Anouar-Anthony Tel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'load_admin_page' );

/**
 * Set up the admin page hooks
 *
 * @return void
 */
function load_admin_page(): void {
	$hook_suffix = add_menu_page(
		'Train Watch Settings',
		'API Setup',
		'activate_plugins',
		'load-trainwatch-admin-page',
		'load_admin_page_html'
	);

	add_action( 'load-' . $hook_suffix, 'load_admin_page_style' );
}

/**
 * Load the admin page html
 *
 * @return void
 */
function load_admin_page_html(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$template_path = plugin_dir_path( __FILE__ ) . 'templates/admin/admin_page.html';

	if ( file_exists( $template_path ) ) {
		require $template_path;
	}
}

/**
 * Load the admin page style
 *
 * @return void
 */
function load_admin_page_style(): void {
	wp_enqueue_style(
		'load-trainwatch-admin-style',
		plugin_dir_url( __FILE__ ) . 'assets/css/admin.css',
		ver: filemtime( plugin_dir_path( __FILE__ ) . 'assets/css/admin.css' )
	);
}
