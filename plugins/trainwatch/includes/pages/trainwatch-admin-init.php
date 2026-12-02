<?php
/**
 * This file handles saving the submitted API credentials
 *
 * @package trainwatch
 */

add_action( 'admin_init', 'trainwatch_admin_init' );

/**
 * Handle API key option saving
 *
 * @return void
 */
function trainwatch_admin_init(): void {
	if ( ! isset( $_POST['train_watch_save'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'trainwatch-admin-page' );

	if ( isset( $_POST['api_key'] ) ) {
		$api_key = sanitize_text_field( wp_unslash( $_POST['api_key'] ) );
		update_option( 'trainwatch_api_key', $api_key );
	}
}
