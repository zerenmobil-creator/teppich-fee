<?php
/**
 * Deinstallation: Plugin-Optionen entfernen.
 *
 * Das automatisch angelegte WooCommerce-Produkt und bereits eingegangene
 * Bestellungen bleiben erhalten, um vorhandene Bestelldaten nicht zu zerstören.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tf_settings' );
