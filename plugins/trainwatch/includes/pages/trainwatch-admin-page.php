<?php
/**
 * This file handles setting up the admin page
 *
 * @package trainwatch
 */

add_action( 'admin_menu', 'trainwatch_load_admin_page' );

/**
 * Set up the admin page hooks
 *
 * @return void
 */
function trainwatch_load_admin_page(): void {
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

	$template_path = TRAINWATCH_DIR . 'templates/admin/admin-page.php';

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
		TRAINWATCH_DIR . 'assets/css/admin.css',
		ver: filemtime( TRAINWATCH_DIR . '../assets/css/admin.css' )
	);
}
