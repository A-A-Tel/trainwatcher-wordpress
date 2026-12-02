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

if ( ! defined( 'TRAINWATCH_DIR' ) ) {
	define( 'TRAINWATCH_DIR', plugin_dir_path( __FILE__ ) );
}

require_once plugin_dir_path( __FILE__ ) . 'includes/pages/trainwatch-admin-page.php';
