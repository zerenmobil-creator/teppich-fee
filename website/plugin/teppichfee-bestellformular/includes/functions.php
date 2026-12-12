<?php
/**
 * Helferfunktionen: Einstellungen, Preisberechnung, PLZ-Prüfung, Formatierung.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Standardeinstellungen des Plugins.
 *
 * @return array
 */
function tf_default_settings() {
	return array(
		'rate_auto'        => 8.0,   // € pro m² – vollautomatische Reinigung.
		'rate_hand'        => 16.0,  // € pro m² – Handwäsche.
		'info_auto'        => '<ul>
<li>Teppich wird in die Reinigungsmaschine aufgelegt</li>
<li>Reinigung erfolgt durch 8 rotierende Bürsten</li>
<li>Empfohlen für robuste Teppiche</li>
</ul>
<p><a href="https://teppich-fee.de/teppicharten-und-pflegehinweise/" target="_blank" rel="noopener">Weitere Informationen zur vollautomatischen Reinigung →</a></p>',
		'info_hand'        => '<ul>
<li>Handwäsche – schonend, gründlich und materialgerecht</li>
<li>Verwendung von pH-neutralen Reinigungsmitteln</li>
<li>Empfohlen für empfindliche Teppiche</li>
</ul>
<p><a href="https://teppich-fee.de/teppicharten-und-pflegehinweise/" target="_blank" rel="noopener">Weitere Informationen zur Reinigung per Hand →</a></p>',
		'info_unsure'      => __( 'Kontaktieren Sie uns telefonisch oder per WhatsApp – wir besprechen, welche Reinigung für Sie am besten ist.', 'teppichfee-bestellformular' ),
		// Zusatzpakete (Aufpreis € pro m², wird auf den m²-Preis aufgeschlagen).
		'pkg_kids_rate'    => 3.0,
		'pkg_pets_rate'    => 3.0,
		'pkg_shave_rate'   => 7.0,
		'pkg_shave_info'   => '<ul><li>Abstehende Fasern und Flusen werden gleichmäßig abgeschoren</li><li>Die Oberfläche wirkt danach glatter und gepflegter</li><li>Besonders geeignet für Woll-, Handweb- und Berberteppiche</li></ul>',
		'pkg_kids_info'    => '<ul>
<li>Extra-Spülgang: weniger Reinigungsmittel-Rückstände im Teppich</li>
<li>Besonders gründliches Ausklopfen und Absaugen von Krümeln und Staub</li>
<li>Milde, pH-neutrale Reinigungsmittel</li>
</ul>',
		'pkg_pets_info'    => '<ul>
<li>Intensive Tierhaar-Entfernung vor der Wäsche</li>
<li>Vorbehandlung von Urin- und Kotflecken sowie Erbrochenem</li>
<li>Geruchsneutralisierung</li>
</ul>',
		'min_order'        => 30.0,  // Mindestbestellwert in €.
		'allowed_plz'      => tf_default_allowed_plz(), // Vollständige Abhol-/Lieferliste (im Admin editierbar).
		'plz_notice'       => __( 'Leider liegt Ihre Postleitzahl außerhalb unseres Abhol- und Liefergebiets. Bitte kontaktieren Sie uns telefonisch oder per WhatsApp für individuelle Möglichkeiten.', 'teppichfee-bestellformular' ),
		'product_id'       => 0,     // WooCommerce-Produkt-ID (wird automatisch angelegt).
		'max_photos'       => 5,     // Maximale Fotos pro Teppich.
		'max_photo_mb'     => 8,     // Maximale Dateigröße pro Foto in MB.
		'intro_text'       => __( 'Lassen Sie Ihren Teppich professionell reinigen – in nur wenigen Schritten. Maße angeben, Reinigungsart wählen, fertig. Wir holen ab und liefern zurück.', 'teppichfee-bestellformular' ),
		// Maß-Grenzen (cm).
		'width_min'        => 60,
		'width_max'        => 300,
		'length_min'       => 90,
		'length_max'       => 500,
		// Teppiche unter dieser Fläche (m²) werden immer von Hand gereinigt (Maschine greift nicht).
		'min_machine_area' => 1.0,
		// Kontakt / WhatsApp.
		'phone'            => '01623702437',
		'whatsapp'         => '491623702437', // Internationale Nummer ohne + für wa.me.
		'whatsapp_enabled' => 1,
		'whatsapp_text'    => __( 'Lieber persönlich bestellen? Schreiben Sie uns direkt per WhatsApp – wir beraten Sie gern.', 'teppichfee-bestellformular' ),
		'whatsapp_msg'     => __( 'Hallo Teppichfee, ich möchte gerne eine Teppichreinigung anfragen.', 'teppichfee-bestellformular' ),
	);
}

/**
 * Standard-Liste der erlaubten Abhol-/Lieferpostleitzahlen.
 *
 * Generiert aus der PLZ-Referenzliste (teppich-fee-PLZ.numbers).
 *
 * @return string Komma-getrennte PLZ.
 */
function tf_default_allowed_plz() {
	$data = tf_get_plz_data();
	return implode( ', ', array_keys( $data ) );
}

/**
 * Referenzdaten PLZ => array( city, dist ).
 *
 * @return array
 */
function tf_get_plz_data() {
	static $data = null;
	if ( null === $data ) {
		$file = TF_PLUGIN_DIR . 'includes/plz-data.php';
		$data = file_exists( $file ) ? include $file : array();
		if ( ! is_array( $data ) ) {
			$data = array();
		}
	}
	return $data;
}

/**
 * Referenzinfo zu einer PLZ (Ort und Entfernung ab altem Standort).
 *
 * Die Entfernung dient nur der Info im Backend und wird NICHT für Preise genutzt.
 *
 * @param string $plz PLZ.
 * @return array array( 'city' => string, 'dist' => string ) oder leer.
 */
function tf_plz_info( $plz ) {
	$plz  = preg_replace( '/\D/', '', (string) $plz );
	$data = tf_get_plz_data();
	return isset( $data[ $plz ] ) ? $data[ $plz ] : array(
		'city' => '',
		'dist' => '',
	);
}

/**
 * Liefert die zusammengeführten Einstellungen (Defaults + gespeicherte Werte).
 *
 * @return array
 */
function tf_get_settings() {
	$saved = get_option( 'tf_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = wp_parse_args( $saved, tf_default_settings() );

	// Numerische Werte absichern.
	$settings['rate_auto']        = (float) $settings['rate_auto'];
	$settings['rate_hand']        = (float) $settings['rate_hand'];
	$settings['min_order']        = (float) $settings['min_order'];
	$settings['pkg_kids_rate']    = max( 0, (float) $settings['pkg_kids_rate'] );
	$settings['pkg_pets_rate']    = max( 0, (float) $settings['pkg_pets_rate'] );
	$settings['product_id']       = (int) $settings['product_id'];
	$settings['max_photos']       = max( 0, (int) $settings['max_photos'] );
	$settings['max_photo_mb']     = max( 1, (int) $settings['max_photo_mb'] );
	$settings['width_min']        = max( 1, (int) $settings['width_min'] );
	$settings['width_max']        = max( $settings['width_min'], (int) $settings['width_max'] );
	$settings['length_min']       = max( 1, (int) $settings['length_min'] );
	$settings['length_max']       = max( $settings['length_min'], (int) $settings['length_max'] );
	$settings['min_machine_area'] = max( 0, (float) $settings['min_machine_area'] );
	$settings['whatsapp_enabled'] = ! empty( $settings['whatsapp_enabled'] ) ? 1 : 0;

	return $settings;
}

/**
 * Liefert den m²-Preis für eine Reinigungsart.
 *
 * @param string $type     'auto' oder 'hand'.
 * @param array  $settings Optional. Einstellungen.
 * @return float
 */
function tf_get_rate( $type, $settings = null ) {
	if ( null === $settings ) {
		$settings = tf_get_settings();
	}
	return ( 'hand' === $type ) ? (float) $settings['rate_hand'] : (float) $settings['rate_auto'];
}

/**
 * Berechnet die Fläche eines Teppichs in m².
 *
 * @param float $width_cm  Breite in cm.
 * @param float $length_cm Länge in cm.
 * @return float Fläche in m² (auf 2 Nachkommastellen gerundet).
 */
function tf_calc_area( $width_cm, $length_cm ) {
	$width_cm  = max( 0, (float) $width_cm );
	$length_cm = max( 0, (float) $length_cm );
	$area      = ( $width_cm / 100 ) * ( $length_cm / 100 );
	return round( $area, 2 );
}

/**
 * Berechnet den Preis eines einzelnen Teppichs.
 *
 * @param float  $width_cm  Breite in cm.
 * @param float  $length_cm Länge in cm.
 * @param string $type      'auto' oder 'hand'.
 * @param array  $settings  Optional. Einstellungen.
 * @return float Preis in € (auf 2 Nachkommastellen gerundet).
 */
function tf_calc_carpet_price( $width_cm, $length_cm, $type, $settings = null, $pkgs = array() ) {
	if ( null === $settings ) {
		$settings = tf_get_settings();
	}
	$area = tf_calc_area( $width_cm, $length_cm );
	$rate = tf_get_rate( $type, $settings ) + tf_pkg_rate( $pkgs, $settings );
	return round( $area * $rate, 2 );
}

/**
 * Zusatzpakete: Schlüssel => Bezeichnung.
 *
 * @return array
 */
function tf_packages() {
	return array(
		'kids' => __( 'Kleinkinderpaket', 'teppichfee-bestellformular' ),
		'pets' => __( 'Haustierpaket', 'teppichfee-bestellformular' ),
		'shave' => __( 'Feenschliff', 'teppichfee-bestellformular' ),
	);
}

/**
 * Filtert eine Paketliste auf gültige Schlüssel.
 *
 * @param mixed $pkgs Roh-Liste.
 * @return array
 */
function tf_sanitize_pkgs( $pkgs ) {
	$out = array();
	if ( is_array( $pkgs ) ) {
		foreach ( $pkgs as $p ) {
			$p = sanitize_key( $p );
			if ( isset( tf_packages()[ $p ] ) && ! in_array( $p, $out, true ) ) {
				$out[] = $p;
			}
		}
	}
	return $out;
}

/**
 * Summe der Paket-Aufpreise in € pro m².
 *
 * @param array $pkgs     Paket-Schlüssel.
 * @param array $settings Einstellungen.
 * @return float
 */
function tf_pkg_rate( $pkgs, $settings ) {
	$sum = 0.0;
	foreach ( tf_sanitize_pkgs( $pkgs ) as $p ) {
		$sum += (float) $settings[ 'pkg_' . $p . '_rate' ];
	}
	return $sum;
}

/**
 * Bezeichnungen der gewählten Pakete als Text.
 *
 * @param array $pkgs Paket-Schlüssel.
 * @return string
 */
function tf_pkg_labels( $pkgs ) {
	$all = tf_packages();
	$l   = array();
	foreach ( tf_sanitize_pkgs( $pkgs ) as $p ) {
		$l[] = $all[ $p ];
	}
	return implode( ', ', $l );
}

/**
 * Wandelt die Roh-Eingabe der erlaubten PLZ in eine Regel-Liste um.
 *
 * Unterstützt: Einzel-PLZ ("70173") und Bereiche ("70000-71999").
 * Trenner: Zeilenumbruch, Komma, Semikolon.
 *
 * @param string $raw Roh-String.
 * @return array Liste von Regeln: array( array( 'from' => int, 'to' => int ), ... ).
 */
function tf_parse_allowed_plz( $raw ) {
	$rules  = array();
	$tokens = preg_split( '/[\s,;]+/', (string) $raw );

	foreach ( $tokens as $token ) {
		$token = trim( $token );
		if ( '' === $token ) {
			continue;
		}

		if ( false !== strpos( $token, '-' ) ) {
			$parts = array_map( 'trim', explode( '-', $token, 2 ) );
			$from  = preg_replace( '/\D/', '', $parts[0] );
			$to    = preg_replace( '/\D/', '', $parts[1] );
			if ( '' === $from || '' === $to ) {
				continue;
			}
			$from = (int) $from;
			$to   = (int) $to;
			if ( $from > $to ) {
				$tmp  = $from;
				$from = $to;
				$to   = $tmp;
			}
			$rules[] = array(
				'from' => $from,
				'to'   => $to,
			);
		} else {
			$num = preg_replace( '/\D/', '', $token );
			if ( '' === $num ) {
				continue;
			}
			$rules[] = array(
				'from' => (int) $num,
				'to'   => (int) $num,
			);
		}
	}

	return $rules;
}

/**
 * Prüft, ob eine PLZ im erlaubten Gebiet liegt.
 *
 * Ist keine erlaubte PLZ konfiguriert, wird jede PLZ akzeptiert (damit das
 * Formular auch vor der Konfiguration funktioniert).
 *
 * @param string $plz PLZ.
 * @param string $raw Optional. Roh-String der erlaubten PLZ.
 * @return bool
 */
function tf_is_plz_allowed( $plz, $raw = null ) {
	if ( null === $raw ) {
		$settings = tf_get_settings();
		$raw      = $settings['allowed_plz'];
	}

	$rules = tf_parse_allowed_plz( $raw );
	if ( empty( $rules ) ) {
		return true; // Keine Einschränkung konfiguriert.
	}

	$plz_num = preg_replace( '/\D/', '', (string) $plz );
	if ( '' === $plz_num ) {
		return false;
	}
	$plz_num = (int) $plz_num;

	foreach ( $rules as $rule ) {
		if ( $plz_num >= $rule['from'] && $plz_num <= $rule['to'] ) {
			return true;
		}
	}

	return false;
}

/**
 * Formatiert einen Betrag als deutschen Euro-Preis.
 *
 * @param float $amount Betrag.
 * @return string z. B. "1.234,50 €".
 */
function tf_format_price( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		// wc_price liefert HTML – für reine Textausgabe nutzen wir number_format.
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ) );
	}
	return number_format( (float) $amount, 2, ',', '.' ) . ' €';
}

/**
 * Prüft, ob ein Teppich mit dieser Fläche von Hand gereinigt werden muss,
 * weil er unter der Maschinen-Mindestfläche liegt.
 *
 * @param float $area     Fläche in m².
 * @param array $settings Optional. Einstellungen.
 * @return bool
 */
function tf_requires_hand_wash( $area, $settings = null ) {
	if ( null === $settings ) {
		$settings = tf_get_settings();
	}
	$min = (float) $settings['min_machine_area'];
	return ( $min > 0 && $area > 0 && $area < $min );
}

/**
 * Sichert und normalisiert die Reinigungsart.
 *
 * @param string $type Eingabe.
 * @return string 'auto' oder 'hand'.
 */
function tf_sanitize_type( $type ) {
	return ( 'hand' === $type ) ? 'hand' : 'auto';
}

/**
 * Lesbarer Name einer Reinigungsart.
 *
 * @param string $type 'auto' oder 'hand'.
 * @return string
 */
function tf_type_label( $type ) {
	return ( 'hand' === $type )
		? __( 'Handwäsche', 'teppichfee-bestellformular' )
		: __( 'Vollautomatische Reinigung', 'teppichfee-bestellformular' );
}

/**
 * Erzeugt eine tel:-URL aus einer (deutschen) Telefonnummer.
 *
 * @param string $phone Telefonnummer, z. B. "01623702437".
 * @return string z. B. "tel:+491623702437".
 */
function tf_tel_href( $phone ) {
	$digits = preg_replace( '/[^\d+]/', '', (string) $phone );
	if ( '' === $digits ) {
		return '';
	}
	if ( 0 === strpos( $digits, '+' ) ) {
		return 'tel:' . $digits;
	}
	if ( 0 === strpos( $digits, '00' ) ) {
		return 'tel:+' . substr( $digits, 2 );
	}
	if ( 0 === strpos( $digits, '0' ) ) {
		return 'tel:+49' . substr( $digits, 1 );
	}
	return 'tel:+' . $digits;
}

/**
 * Erzeugt eine wa.me-URL für WhatsApp.
 *
 * @param string $number  Internationale Nummer ohne + (z. B. "491623702437").
 * @param string $message Optional. Vorbelegter Text.
 * @return string
 */
function tf_whatsapp_url( $number, $message = '' ) {
	$number = preg_replace( '/\D/', '', (string) $number );
	if ( '' === $number ) {
		return '';
	}
	$url = 'https://wa.me/' . $number;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Aufräum-Routine: löscht verwaiste Formular-Uploads (nicht verwendet, älter als 24 h).
 *
 * Wird per WP-Cron ausgeführt (Hook: tf_cleanup_uploads).
 */
function tf_cleanup_orphaned_uploads() {
	$cutoff = gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS );

	$query = new WP_Query(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'date_query'     => array(
				array(
					'column' => 'post_date_gmt',
					'before' => $cutoff,
				),
			),
			'meta_query'     => array(
				array(
					'key'     => '_tf_form_upload',
					'value'   => '1',
					'compare' => '=',
				),
				array(
					'key'     => '_tf_used',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	foreach ( $query->posts as $attachment_id ) {
		wp_delete_attachment( (int) $attachment_id, true );
	}
}
add_action( 'tf_cleanup_uploads', 'tf_cleanup_orphaned_uploads' );

/**
 * PLZ-Bereiche mit eigenem Mindestbestellwert (ab ca. 20 km Fahrstrecke von 60389, ohne 10 km um Kelkheim; dazu Maintal).
 *
 * @return array Liste mit 'plz' (Format wie allowed_plz) und 'min' (€).
 */
function tf_min_order_zones() {
	return array(
		array(
			'plz' => '35510, 35519, 55116, 55118, 55120, 55122, 55124, 55126-55131, 55218, 55246, 55252, 55257, 55262, 55268, 55283, 55294, 55299, 61130, 61169, 61191, 61194, 61197, 61200, 61203, 61206, 61209, 61229, 61231, 61239, 61250, 61267, 61273, 61276, 61279, 61389, 63106, 63110, 63225, 63322, 63328-63329, 63477, 63486, 63499-63500, 63505, 63512, 63517, 63526, 63532-63533, 63538, 63546, 63549, 63571, 63579, 63584, 63594, 63654, 63674, 63691, 63694-63695, 63754-63755, 63762, 63776, 63791, 63796, 63801, 63811, 63814, 63867, 64270-64281, 64283, 64285, 64287, 64289, 64291, 64293, 64295, 64297, 64304-64308, 64319, 64331, 64347, 64380, 64390, 64409, 64521, 64546, 64560, 64569, 64572, 64589, 64807, 64832, 64839, 64846, 64850, 64859, 65183, 65185, 65187, 65189, 65191, 65193, 65195, 65197, 65199, 65201, 65203, 65205, 65207, 65232, 65239, 65343-65347, 65396, 65428, 65439, 65450-65451, 65462, 65468, 65474, 65479, 65510, 65520, 65527, 65529',
			'min' => 80.0,
		),
	);
}

/**
 * Mindestbestellwert für eine Abhol-PLZ.
 *
 * @param string $plz  Postleitzahl.
 * @param float  $base Allgemeiner Mindestbestellwert.
 * @return float
 */
function tf_min_order_for_plz( $plz, $base ) {
	$min = (float) $base;
	if ( '' === preg_replace( '/\D/', '', (string) $plz ) ) {
		return $min;
	}
	foreach ( tf_min_order_zones() as $zone ) {
		if ( tf_is_plz_allowed( $plz, $zone['plz'] ) ) {
			$min = max( $min, (float) $zone['min'] );
		}
	}
	return $min;
}

/**
 * Feenschliff: bis zur Freigabe nur für Admins sichtbar. Live schalten: Option tf_feenschliff_live = '1'.
 */
function tf_feenschliff_live() {
	return true; // live seit 08.12.2026 (Freigabe Cem)
}

/**
 * Hybrid „Teppich-Fee entscheidet“ (Cem 12.12.2026).
 * Liegt ein Teppich mit offener Reinigungsart im Warenkorb, ist der Preis vorläufig:
 * dann nur Zahlarten nach Prüfung (bar/PayPal bei Lieferung, Rechnung).
 */
function tf_cart_has_fee_carpet() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( empty( $item['tf_data']['carpets'] ) || ! is_array( $item['tf_data']['carpets'] ) ) {
			continue;
		}
		foreach ( $item['tf_data']['carpets'] as $c ) {
			if ( ! empty( $c['fee'] ) ) {
				return true;
			}
		}
	}
	return false;
}

add_filter(
	'woocommerce_available_payment_gateways',
	function ( $gateways ) {
		if ( ( is_admin() && ! wp_doing_ajax() ) || ! is_array( $gateways ) || ! tf_cart_has_fee_carpet() ) {
			return $gateways;
		}
		foreach ( array_keys( $gateways ) as $id ) {
			if ( ! in_array( $id, array( 'cod', 'invoice' ), true ) ) {
				unset( $gateways[ $id ] );
			}
		}
		return $gateways;
	},
	100
);

add_filter(
	'woocommerce_gateway_title',
	function ( $title, $id = '' ) {
		if ( 'cod' === $id && ! is_admin() && tf_cart_has_fee_carpet() ) {
			return 'Bei Lieferung zahlen (bar oder PayPal)';
		}
		return $title;
	},
	10,
	2
);

add_action(
	'woocommerce_checkout_order_processed',
	function ( $order_id ) {
		if ( ! tf_cart_has_fee_carpet() ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		$order->update_meta_data( '_tf_preis_offen', 'yes' );
		$order->save();
		$order->add_order_note( 'Teppich-Fee entscheidet: Bei mindestens einem Teppich ist die Reinigungsart offen. Betrag ist vorläufig (Maschinenreinigung). Falls Handwäsche nötig ist, Kunden vorher anrufen und Aufpreis bestätigen lassen.' );
	},
	5
);
