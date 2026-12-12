<?php
/**
 * AJAX-Endpunkte: Foto-Upload, PLZ-Prüfung, Warenkorb / Bestellung.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verarbeitet alle AJAX-Anfragen des Formulars.
 */
class TF_Ajax {

	/**
	 * Singleton-Instanz.
	 *
	 * @var TF_Ajax|null
	 */
	private static $instance = null;

	/**
	 * Instanz abrufen.
	 *
	 * @return TF_Ajax
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Konstruktor.
	 */
	private function __construct() {
		add_action( 'wp_ajax_tf_upload_photo', array( $this, 'upload_photo' ) );
		add_action( 'wp_ajax_nopriv_tf_upload_photo', array( $this, 'upload_photo' ) );

		add_action( 'wp_ajax_tf_check_plz', array( $this, 'check_plz' ) );
		add_action( 'wp_ajax_nopriv_tf_check_plz', array( $this, 'check_plz' ) );

		add_action( 'wp_ajax_tf_create_order', array( $this, 'create_order' ) );
		add_action( 'wp_ajax_nopriv_tf_create_order', array( $this, 'create_order' ) );
	}

	/**
	 * Nonce prüfen und bei Fehler abbrechen.
	 */
	private function verify_nonce() {
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'tf_nonce' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Sicherheitsprüfung fehlgeschlagen. Bitte laden Sie die Seite neu.', 'teppichfee-bestellformular' ) ),
				403
			);
		}
	}

	/**
	 * Foto-Upload verarbeiten.
	 */
	public function upload_photo() {
		$this->verify_nonce();

		if ( empty( $_FILES['file'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Keine Datei empfangen.', 'teppichfee-bestellformular' ) ) );
		}

		$settings = tf_get_settings();

		$file = $_FILES['file']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- wird unten validiert.

		// Dateigröße prüfen.
		$max_bytes = (int) $settings['max_photo_mb'] * 1024 * 1024;
		if ( isset( $file['size'] ) && $file['size'] > $max_bytes ) {
			wp_send_json_error( array( 'message' => __( 'Die Datei ist zu groß.', 'teppichfee-bestellformular' ) ) );
		}

		// MIME-Typ prüfen – nur Bilder erlauben.
		$allowed_mimes = array(
			'jpg|jpeg' => 'image/jpeg',
			'png'      => 'image/png',
			'gif'      => 'image/gif',
			'webp'     => 'image/webp',
			'heic'     => 'image/heic',
		);

		$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $allowed_mimes );
		if ( empty( $check['type'] ) || 0 !== strpos( (string) $check['type'], 'image/' ) ) {
			wp_send_json_error( array( 'message' => __( 'Bitte nur Bilddateien hochladen (JPG, PNG, GIF, WEBP).', 'teppichfee-bestellformular' ) ) );
		}

		// WordPress-Upload-Funktionen laden.
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		add_filter( 'upload_mimes', array( $this, 'filter_upload_mimes' ) );

		$overrides = array(
			'test_form' => false,
			'mimes'     => $allowed_mimes,
		);

		// Echter POST-Upload aus $_FILES['file'] – media_handle_upload prüft is_uploaded_file().
		$attachment_id = media_handle_upload( 'file', 0, array(), $overrides );

		remove_filter( 'upload_mimes', array( $this, 'filter_upload_mimes' ) );

		if ( is_wp_error( $attachment_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Upload fehlgeschlagen. Bitte versuchen Sie es erneut.', 'teppichfee-bestellformular' ) ) );
		}

		// Anhang markieren, damit er als Formular-Upload erkennbar ist.
		update_post_meta( $attachment_id, '_tf_form_upload', 1 );

		$thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
		$full  = wp_get_attachment_url( $attachment_id );

		wp_send_json_success(
			array(
				'id'    => $attachment_id,
				'thumb' => $thumb ? $thumb : $full,
				'url'   => $full,
				'name'  => sanitize_file_name( $file['name'] ),
			)
		);
	}

	/**
	 * Erlaubte MIME-Typen für den Upload erweitern.
	 *
	 * @param array $mimes Vorhandene MIME-Typen.
	 * @return array
	 */
	public function filter_upload_mimes( $mimes ) {
		$mimes['webp'] = 'image/webp';
		$mimes['heic'] = 'image/heic';
		return $mimes;
	}

	/**
	 * PLZ serverseitig prüfen.
	 */
	public function check_plz() {
		$this->verify_nonce();

		$plz     = isset( $_POST['plz'] ) ? sanitize_text_field( wp_unslash( $_POST['plz'] ) ) : '';
		$allowed = tf_is_plz_allowed( $plz );

		wp_send_json_success(
			array(
				'allowed' => $allowed,
				'notice'  => $allowed ? '' : wp_kses_post( tf_get_settings()['plz_notice'] ),
			)
		);
	}

	/**
	 * Bestellung erstellen: validieren, Preis neu berechnen, Produkt in den Warenkorb legen.
	 */
	public function create_order() {
		$this->verify_nonce();

		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			wp_send_json_error( array( 'message' => __( 'Der Warenkorb ist nicht verfügbar.', 'teppichfee-bestellformular' ) ) );
		}

		$settings = tf_get_settings();

		$raw_payload = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$payload     = json_decode( $raw_payload, true );

		if ( ! is_array( $payload ) ) {
			wp_send_json_error( array( 'message' => __( 'Ungültige Daten übermittelt.', 'teppichfee-bestellformular' ) ) );
		}

		// --- Teppiche validieren und Preis serverseitig berechnen. ---
		$carpets_in = isset( $payload['carpets'] ) && is_array( $payload['carpets'] ) ? $payload['carpets'] : array();
		if ( empty( $carpets_in ) ) {
			wp_send_json_error( array( 'message' => __( 'Bitte fügen Sie mindestens einen Teppich hinzu.', 'teppichfee-bestellformular' ) ) );
		}

		$carpets  = array();
		$subtotal = 0.0;

		foreach ( $carpets_in as $index => $c ) {
			$type   = tf_sanitize_type( isset( $c['type'] ) ? sanitize_text_field( $c['type'] ) : '' );
			$width  = isset( $c['width'] ) ? (float) $c['width'] : 0;
			$length = isset( $c['length'] ) ? (float) $c['length'] : 0;
			$n      = (int) $index + 1;

			if ( $width < $settings['width_min'] || $width > $settings['width_max'] ) {
				wp_send_json_error(
					array(
						'message' => sprintf(
							/* translators: 1: Teppichnummer, 2: min, 3: max. */
							__( 'Teppich %1$d: Die Breite muss zwischen %2$d und %3$d cm liegen.', 'teppichfee-bestellformular' ),
							$n,
							$settings['width_min'],
							$settings['width_max']
						),
					)
				);
			}
			if ( $length < $settings['length_min'] || $length > $settings['length_max'] ) {
				wp_send_json_error(
					array(
						'message' => sprintf(
							/* translators: 1: Teppichnummer, 2: min, 3: max. */
							__( 'Teppich %1$d: Die Länge muss zwischen %2$d und %3$d cm liegen.', 'teppichfee-bestellformular' ),
							$n,
							$settings['length_min'],
							$settings['length_max']
						),
					)
				);
			}

			$area = tf_calc_area( $width, $length );

			// Teppiche unter der Maschinen-Mindestfläche werden immer von Hand gereinigt.
			$below_min   = tf_requires_hand_wash( $area, $settings );
			$forced_hand = ( $below_min && 'hand' !== $type );
			if ( $below_min ) {
				$type = 'hand';
			}
			// Hybrid „Teppich-Fee entscheidet“ (12.12.2026): Art offen, vorläufig Maschinenreinigung.
			$fee = ( ! $below_min && ! empty( $c['fee'] ) );
			if ( $fee ) {
				$type = 'auto';
			}

			$pkgs  = tf_sanitize_pkgs( isset( $c['pkgs'] ) ? $c['pkgs'] : array() );
			$price = tf_calc_carpet_price( $width, $length, $type, $settings, $pkgs );
			$subtotal += $price;

			// Foto-Anhänge validieren.
			$photo_ids = array();
			if ( isset( $c['photos'] ) && is_array( $c['photos'] ) ) {
				foreach ( $c['photos'] as $pid ) {
					$pid = (int) $pid;
					if ( $pid > 0 && 'attachment' === get_post_type( $pid ) && get_post_meta( $pid, '_tf_form_upload', true ) ) {
						$photo_ids[] = $pid;
					}
				}
			}

			$carpets[] = array(
				'type'        => $type,
				'type_label'  => $fee ? 'Teppich-Fee entscheidet' : tf_type_label( $type ),
				'fee'         => $fee ? 1 : 0,
				'width'       => round( $width ),
				'length'      => round( $length ),
				'area'        => $area,
				'rate'        => tf_get_rate( $type, $settings ) + tf_pkg_rate( $pkgs, $settings ),
				'pkgs'        => $pkgs,
				'pkg_label'   => tf_pkg_labels( $pkgs ),
				'price'       => $price,
				'photos'      => $photo_ids,
				'forced_hand' => $forced_hand,
			);
		}

		$subtotal = round( $subtotal, 2 );

		// --- Mindestbestellwert prüfen. ---
		$pickup_plz   = ( isset( $payload['pickup'] ) && is_array( $payload['pickup'] ) && isset( $payload['pickup']['plz'] ) ) ? sanitize_text_field( (string) $payload['pickup']['plz'] ) : '';
		$min          = tf_min_order_for_plz( $pickup_plz, $settings['min_order'] );
		$accept_min   = ! empty( $payload['accept_min'] );
		$min_applied  = false;
		$total        = $subtotal;

		if ( $subtotal < $min ) {
			if ( ! $accept_min ) {
				wp_send_json_error(
					array(
						'message' => sprintf(
							/* translators: %s: Mindestbestellwert. */
							__( 'Der Mindestbestellwert von %s ist nicht erreicht. Bitte bestätigen Sie, dass Sie den Fehlbetrag übernehmen.', 'teppichfee-bestellformular' ),
							tf_format_price( $min )
						),
						'code'    => 'min_order',
					)
				);
			}
			$total       = $min;
			$min_applied = true;
		}

		// --- Adressen validieren. ---
		$pickup = $this->sanitize_address( isset( $payload['pickup'] ) ? $payload['pickup'] : array() );
		$errors = $this->validate_address( $pickup, true );
		if ( ! empty( $errors ) ) {
			wp_send_json_error( array( 'message' => implode( ' ', $errors ) ) );
		}

		// PLZ-Prüfung (serverseitig erzwingen).
		if ( ! tf_is_plz_allowed( $pickup['plz'] ) ) {
			wp_send_json_error(
				array(
					'message' => wp_strip_all_tags( $settings['plz_notice'] ),
					'code'    => 'plz',
				)
			);
		}

		$delivery_diff = ! empty( $payload['delivery_diff'] );
		$delivery      = array();
		if ( $delivery_diff ) {
			$delivery = $this->sanitize_address( isset( $payload['delivery'] ) ? $payload['delivery'] : array() );
			$errors   = $this->validate_address( $delivery, false );
			if ( ! empty( $errors ) ) {
				wp_send_json_error( array( 'message' => implode( ' ', $errors ) ) );
			}
		}

		// --- Produkt sicherstellen. ---
		$product_id = TF_WooCommerce::ensure_product();
		if ( ! $product_id ) {
			wp_send_json_error( array( 'message' => __( 'Das Reinigungsprodukt konnte nicht gefunden werden. Bitte kontaktieren Sie uns.', 'teppichfee-bestellformular' ) ) );
		}

		// --- Warenkorb vorbereiten: alte Teppichreinigungs-Positionen entfernen. ---
		TF_WooCommerce::remove_existing_items();

		$cart_item_data = array(
			'tf_data' => array(
				'carpets'       => $carpets,
				'subtotal'      => $subtotal,
				'total'         => round( $total, 2 ),
				'min_applied'   => $min_applied,
				'min_order'     => $min,
				'pickup'        => $pickup,
				'delivery_diff' => $delivery_diff,
				'delivery'      => $delivery,
				'unique'        => md5( wp_json_encode( $carpets ) . microtime() . wp_rand() ),
			),
		);

		$added = WC()->cart->add_to_cart( $product_id, 1, 0, array(), $cart_item_data );

		if ( ! $added ) {
			wp_send_json_error( array( 'message' => __( 'Die Bestellung konnte nicht in den Warenkorb gelegt werden. Bitte versuchen Sie es erneut.', 'teppichfee-bestellformular' ) ) );
		}

		// Adressen zum Vorbefüllen der Kasse in der Session speichern.
		if ( WC()->session ) {
			WC()->session->set( 'tf_prefill', $pickup );
		}

		wp_send_json_success(
			array(
				'redirect' => wc_get_checkout_url(),
				'total'    => tf_format_price( $total ),
			)
		);
	}

	/**
	 * Adressfelder bereinigen.
	 *
	 * @param mixed $addr Roh-Adressdaten.
	 * @return array
	 */
	private function sanitize_address( $addr ) {
		$addr = is_array( $addr ) ? $addr : array();
		return array(
			'first_name' => isset( $addr['first_name'] ) ? sanitize_text_field( $addr['first_name'] ) : '',
			'last_name'  => isset( $addr['last_name'] ) ? sanitize_text_field( $addr['last_name'] ) : '',
			'street'     => isset( $addr['street'] ) ? sanitize_text_field( $addr['street'] ) : '',
			'plz'        => isset( $addr['plz'] ) ? sanitize_text_field( $addr['plz'] ) : '',
			'city'       => isset( $addr['city'] ) ? sanitize_text_field( $addr['city'] ) : '',
			'phone'      => isset( $addr['phone'] ) ? sanitize_text_field( $addr['phone'] ) : '',
			'email'      => isset( $addr['email'] ) ? sanitize_email( $addr['email'] ) : '',
			'note'       => isset( $addr['note'] ) ? sanitize_textarea_field( $addr['note'] ) : '',
		);
	}

	/**
	 * Adresse validieren.
	 *
	 * @param array $addr       Bereinigte Adresse.
	 * @param bool  $with_email E-Mail und Telefon verlangen (nur Abholadresse).
	 * @return array Liste von Fehlermeldungen.
	 */
	private function validate_address( $addr, $with_email ) {
		$errors = array();

		if ( '' === $addr['first_name'] || '' === $addr['last_name'] ) {
			$errors[] = __( 'Bitte geben Sie Vor- und Nachname an.', 'teppichfee-bestellformular' );
		}
		if ( '' === $addr['street'] ) {
			$errors[] = __( 'Bitte geben Sie die Straße und Hausnummer an.', 'teppichfee-bestellformular' );
		}
		if ( '' === $addr['plz'] || '' === $addr['city'] ) {
			$errors[] = __( 'Bitte geben Sie PLZ und Ort an.', 'teppichfee-bestellformular' );
		}
		if ( $with_email ) {
			if ( '' === $addr['email'] || ! is_email( $addr['email'] ) ) {
				$errors[] = __( 'Bitte geben Sie eine gültige E-Mail-Adresse an.', 'teppichfee-bestellformular' );
			}
			if ( '' === $addr['phone'] ) {
				$errors[] = __( 'Bitte geben Sie eine Telefonnummer für die Abholung an.', 'teppichfee-bestellformular' );
			}
		}

		return $errors;
	}
}
