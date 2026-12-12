<?php
/**
 * Plugin Name:       Teppichfee Bestellformular
 * Plugin URI:        https://teppichfee.de/
 * Description:        Benutzerfreundliches Bestellformular für Teppichreinigung (vollautomatisch & Handwäsche) mit Live-Preisberechnung, Foto-Upload, PLZ-Prüfung und WooCommerce-Anbindung.
 * Version:           1.0.15
 * Author:            Teppichfee
 * Text Domain:       teppichfee-bestellformular
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * WC requires at least: 6.0
 * WC tested up to:   9.9
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Direktaufruf verhindern.
}

define( 'TF_VERSION', '1.0.15' );
define( 'TF_PLUGIN_FILE', __FILE__ );
define( 'TF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TF_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Kompatibilität mit WooCommerce HPOS (High-Performance Order Storage) erklären.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Prüft, ob WooCommerce aktiv ist.
 *
 * @return bool
 */
function tf_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Lädt alle Klassen und Helferfunktionen.
 */
function tf_load_plugin() {
	require_once TF_PLUGIN_DIR . 'includes/functions.php';
	require_once TF_PLUGIN_DIR . 'includes/class-tf-settings.php';
	require_once TF_PLUGIN_DIR . 'includes/class-tf-form.php';
	require_once TF_PLUGIN_DIR . 'includes/class-tf-ajax.php';
	require_once TF_PLUGIN_DIR . 'includes/class-tf-woocommerce.php';

	// Admin-Einstellungen sind immer verfügbar (auch ohne WooCommerce, für die Konfiguration).
	TF_Settings::instance();

	if ( ! tf_is_woocommerce_active() ) {
		add_action( 'admin_notices', 'tf_woocommerce_missing_notice' );
		return;
	}

	TF_Form::instance();
	TF_Ajax::instance();
	TF_WooCommerce::instance();
}
add_action( 'plugins_loaded', 'tf_load_plugin' );

/**
 * Admin-Hinweis, wenn WooCommerce fehlt.
 */
function tf_woocommerce_missing_notice() {
	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Teppichfee Bestellformular benötigt WooCommerce. Bitte installiere und aktiviere WooCommerce, damit das Bestellformular funktioniert.', 'teppichfee-bestellformular' );
	echo '</p></div>';
}

/**
 * Aktivierung: Standardoptionen anlegen und WooCommerce-Produkt sicherstellen.
 */
function tf_activate() {
	require_once TF_PLUGIN_DIR . 'includes/functions.php';

	// Standardeinstellungen setzen, falls noch nicht vorhanden.
	$existing = get_option( 'tf_settings', array() );
	$settings = wp_parse_args( $existing, tf_default_settings() );
	update_option( 'tf_settings', $settings );

	// Produkt wird erst angelegt, wenn WooCommerce verfügbar ist.
	if ( class_exists( 'WooCommerce' ) ) {
		require_once TF_PLUGIN_DIR . 'includes/class-tf-woocommerce.php';
		TF_WooCommerce::ensure_product();
	}

	// Tägliche Aufräum-Routine für verwaiste Foto-Uploads planen.
	if ( ! wp_next_scheduled( 'tf_cleanup_uploads' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tf_cleanup_uploads' );
	}

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'tf_activate' );

/**
 * Deaktivierung.
 */
function tf_deactivate() {
	wp_clear_scheduled_hook( 'tf_cleanup_uploads' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'tf_deactivate' );

/**
 * Übersetzungen laden.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'teppichfee-bestellformular', false, dirname( TF_PLUGIN_BASENAME ) . '/languages' );
	}
);

/**
 * "Einstellungen"-Link auf der Plugin-Seite.
 */
add_filter(
	'plugin_action_links_' . TF_PLUGIN_BASENAME,
	function ( $links ) {
		$url      = admin_url( 'admin.php?page=tf-bestellformular' );
		$settings = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Einstellungen', 'teppichfee-bestellformular' ) . '</a>';
		array_unshift( $links, $settings );
		return $links;
	}
);
