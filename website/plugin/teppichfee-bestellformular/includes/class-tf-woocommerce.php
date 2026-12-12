<?php
/**
 * WooCommerce-Anbindung: Produkt, Warenkorb-Preis, Metadaten, Bestellung.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kümmert sich um alles rund um WooCommerce.
 */
class TF_WooCommerce {

	/**
	 * Singleton-Instanz.
	 *
	 * @var TF_WooCommerce|null
	 */
	private static $instance = null;

	/**
	 * Instanz abrufen.
	 *
	 * @return TF_WooCommerce
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Konstruktor: Hooks registrieren.
	 */
	private function __construct() {
		// Individuellen Preis im Warenkorb setzen.
		add_action( 'woocommerce_before_calculate_totals', array( $this, 'set_custom_price' ), 20, 1 );

		// Zusammenfassung im Warenkorb/Kasse anzeigen.
		add_filter( 'woocommerce_get_item_data', array( $this, 'display_cart_item_data' ), 10, 2 );

		// Produktname im Warenkorb anpassen.
		add_filter( 'woocommerce_cart_item_name', array( $this, 'cart_item_name' ), 10, 3 );

		// Menge fixieren (nur 1 Bestellung pro Position).
		add_filter( 'woocommerce_is_sold_individually', array( $this, 'sold_individually' ), 10, 2 );

		// Daten in die Bestellposition übernehmen.
		add_action( 'woocommerce_checkout_create_order_line_item', array( $this, 'add_order_line_item_meta' ), 10, 4 );

		// Adressen als Bestell-Metadaten speichern.
		add_action( 'woocommerce_checkout_create_order', array( $this, 'save_order_addresses' ), 10, 2 );

		// Telefon/E-Mail der Abholadresse in die Bestellung übernehmen (Kasse + Block-Checkout).
		add_action( 'woocommerce_checkout_order_processed', array( $this, 'ensure_contact_on_order' ), 20, 1 );
		add_action( 'woocommerce_store_api_checkout_order_processed', array( $this, 'ensure_contact_on_order' ), 20, 1 );

		// Kasse mit Abholadresse vorbefüllen.
		add_filter( 'woocommerce_checkout_get_value', array( $this, 'prefill_checkout' ), 10, 2 );

		// Anzeige im Admin-Bereich.
		add_action( 'woocommerce_admin_order_data_after_shipping_address', array( $this, 'admin_order_addresses' ), 10, 1 );
		add_action( 'woocommerce_after_order_itemmeta', array( $this, 'admin_order_item_photos' ), 10, 3 );
	}

	/**
	 * Stellt sicher, dass das Reinigungsprodukt existiert, und liefert dessen ID.
	 *
	 * @return int Produkt-ID oder 0.
	 */
	public static function ensure_product() {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return 0;
		}

		$settings   = tf_get_settings();
		$product_id = (int) $settings['product_id'];

		if ( $product_id > 0 ) {
			$product = wc_get_product( $product_id );
			if ( $product && 'trash' !== $product->get_status() ) {
				return $product_id;
			}
		}

		// Produkt neu anlegen.
		$product = new WC_Product_Simple();
		$product->set_name( __( 'Teppichreinigung', 'teppichfee-bestellformular' ) );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'hidden' );
		$product->set_virtual( true );
		$product->set_sold_individually( true );
		$product->set_price( 0 );
		$product->set_regular_price( 0 );
		$product->set_tax_status( 'taxable' );
		$product->set_description( __( 'Professionelle Teppichreinigung – die Details ergeben sich aus der Bestellung.', 'teppichfee-bestellformular' ) );
		$product_id = $product->save();

		if ( $product_id ) {
			update_post_meta( $product_id, '_tf_cleaning_product', 1 );
			$settings['product_id'] = (int) $product_id;
			update_option( 'tf_settings', $settings );
		}

		return (int) $product_id;
	}

	/**
	 * Entfernt vorhandene Teppichreinigungs-Positionen aus dem Warenkorb.
	 */
	public static function remove_existing_items() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}
		foreach ( WC()->cart->get_cart() as $key => $item ) {
			if ( isset( $item['tf_data'] ) ) {
				WC()->cart->remove_cart_item( $key );
			}
		}
	}

	/**
	 * Individuellen Preis für die Position setzen.
	 *
	 * @param WC_Cart $cart Warenkorb.
	 */
	public function set_custom_price( $cart ) {
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}

		// Preis wird absolut gesetzt (nicht addiert), daher unkritisch bei Mehrfachaufruf.
		foreach ( $cart->get_cart() as $item ) {
			if ( isset( $item['tf_data']['total'] ) && isset( $item['data'] ) ) {
				$item['data']->set_price( (float) $item['tf_data']['total'] );
			}
		}
	}

	/**
	 * Unser Produkt ist stückzahl-fixiert (immer 1).
	 *
	 * @param bool $sold_individually Aktueller Wert.
	 * @param mixed $product          Produkt.
	 * @return bool
	 */
	public function sold_individually( $sold_individually, $product = null ) {
		if ( $product && is_object( $product ) && get_post_meta( $product->get_id(), '_tf_cleaning_product', true ) ) {
			return true;
		}
		return $sold_individually;
	}

	/**
	 * Produktname im Warenkorb.
	 *
	 * @param string $name Aktueller Name.
	 * @param array  $item Warenkorb-Position.
	 * @param string $key  Positions-Key.
	 * @return string
	 */
	public function cart_item_name( $name, $item, $key ) {
		if ( isset( $item['tf_data']['carpets'] ) ) {
			$count = count( $item['tf_data']['carpets'] );
			$label = sprintf(
				/* translators: %d: Anzahl Teppiche. */
				_n( 'Teppichreinigung (%d Teppich)', 'Teppichreinigung (%d Teppiche)', $count, 'teppichfee-bestellformular' ),
				$count
			);
			return esc_html( $label );
		}
		return $name;
	}

	/**
	 * Zusammenfassung der Teppiche im Warenkorb/Kasse.
	 *
	 * @param array $item_data Vorhandene Daten.
	 * @param array $cart_item Warenkorb-Position.
	 * @return array
	 */
	public function display_cart_item_data( $item_data, $cart_item ) {
		if ( empty( $cart_item['tf_data']['carpets'] ) ) {
			return $item_data;
		}

		$data = $cart_item['tf_data'];

		foreach ( $data['carpets'] as $i => $carpet ) {
			$value = sprintf(
				'%s · %d × %d cm (%s m²) · %s',
				esc_html( $carpet['type_label'] ),
				(int) $carpet['width'],
				(int) $carpet['length'],
				esc_html( str_replace( '.', ',', (string) $carpet['area'] ) ),
				esc_html( tf_format_price( $carpet['price'] ) )
			);
			if ( ! empty( $carpet['pkg_label'] ) ) {
				$value .= ' · ' . esc_html( $carpet['pkg_label'] );
			}
			if ( ! empty( $carpet['photos'] ) ) {
				$value .= ' · ' . sprintf(
					/* translators: %d: Anzahl Fotos. */
					_n( '%d Foto', '%d Fotos', count( $carpet['photos'] ), 'teppichfee-bestellformular' ),
					count( $carpet['photos'] )
				);
			}
			if ( ! empty( $carpet['forced_hand'] ) ) {
				$value .= ' · ' . esc_html__( 'automatisch Handwäsche (unter Mindestfläche)', 'teppichfee-bestellformular' );
			}
			$item_data[] = array(
				'key'   => sprintf( __( 'Teppich %d', 'teppichfee-bestellformular' ), (int) $i + 1 ),
				'value' => $value,
			);
		}

		if ( ! empty( $data['min_applied'] ) ) {
			$item_data[] = array(
				'key'   => __( 'Hinweis', 'teppichfee-bestellformular' ),
				'value' => sprintf(
					/* translators: %s: Mindestbestellwert. */
					__( 'Mindestbestellwert von %s angewendet.', 'teppichfee-bestellformular' ),
					tf_format_price( $data['min_order'] )
				),
			);
		}

		return $item_data;
	}

	/**
	 * Übernimmt die Teppich-Daten in die Bestellposition.
	 *
	 * @param WC_Order_Item_Product $item          Bestellposition.
	 * @param string                $cart_item_key Warenkorb-Key.
	 * @param array                 $values        Warenkorb-Werte.
	 * @param WC_Order              $order         Bestellung.
	 */
	public function add_order_line_item_meta( $item, $cart_item_key, $values, $order ) {
		if ( empty( $values['tf_data']['carpets'] ) ) {
			return;
		}

		$data = $values['tf_data'];

		foreach ( $data['carpets'] as $i => $carpet ) {
			$label = sprintf( __( 'Teppich %d', 'teppichfee-bestellformular' ), (int) $i + 1 );
			$value = sprintf(
				'%s · %d × %d cm · %s m² · %s',
				$carpet['type_label'],
				(int) $carpet['width'],
				(int) $carpet['length'],
				str_replace( '.', ',', (string) $carpet['area'] ),
				tf_format_price( $carpet['price'] )
			);
			if ( ! empty( $carpet['pkg_label'] ) ) {
				$value .= ' · ' . $carpet['pkg_label'];
			}
			if ( ! empty( $carpet['forced_hand'] ) ) {
				$value .= ' · ' . __( 'automatisch Handwäsche (unter Mindestfläche)', 'teppichfee-bestellformular' );
			}
			$item->add_meta_data( $label, $value, true );

			// Foto-IDs strukturiert speichern (für Admin-Anzeige).
			if ( ! empty( $carpet['photos'] ) ) {
				$photo_ids = array_map( 'intval', $carpet['photos'] );
				$item->add_meta_data( '_tf_photos_' . $i, $photo_ids, true );

				// Fotos als "verwendet" markieren, damit die Aufräum-Routine sie nicht löscht.
				foreach ( $photo_ids as $pid ) {
					update_post_meta( $pid, '_tf_used', 1 );
				}
			}
		}

		if ( ! empty( $data['min_applied'] ) ) {
			$item->add_meta_data(
				__( 'Mindestbestellwert', 'teppichfee-bestellformular' ),
				sprintf( __( 'angewendet (%s)', 'teppichfee-bestellformular' ), tf_format_price( $data['min_order'] ) ),
				true
			);
		}

		// Strukturierte Rohdaten (versteckt) für spätere Auswertung.
		$item->add_meta_data( '_tf_carpets', $data['carpets'], true );
	}

	/**
	 * Speichert Abhol- und Lieferadresse als Bestell-Metadaten.
	 *
	 * @param WC_Order $order Bestellung.
	 * @param array    $data  Checkout-Daten.
	 */
	public function save_order_addresses( $order, $data ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		foreach ( WC()->cart->get_cart() as $item ) {
			if ( empty( $item['tf_data'] ) ) {
				continue;
			}
			$tf = $item['tf_data'];

			$order->update_meta_data( '_tf_pickup', $tf['pickup'] );

			// Referenz zur Abhol-PLZ (Ort/Entfernung ab altem Standort) – nur Info, nicht für Preise.
			$ref = tf_plz_info( isset( $tf['pickup']['plz'] ) ? $tf['pickup']['plz'] : '' );
			if ( ! empty( $ref['city'] ) ) {
				$order->update_meta_data( '_tf_pickup_ref', $ref );
			}

			$order->update_meta_data( '_tf_delivery_diff', ! empty( $tf['delivery_diff'] ) ? 'yes' : 'no' );
			if ( ! empty( $tf['delivery_diff'] ) && ! empty( $tf['delivery'] ) ) {
				$order->update_meta_data( '_tf_delivery', $tf['delivery'] );
			}

			// Notiz aus der Abholadresse als Kundennotiz übernehmen.
			if ( ! empty( $tf['pickup']['note'] ) ) {
				$order->add_order_note(
					sprintf( __( 'Kundenhinweis: %s', 'teppichfee-bestellformular' ), $tf['pickup']['note'] ),
					false
				);
			}
			break;
		}
	}

	/**
	 * Stellt sicher, dass Telefon und E-Mail der Abholadresse in der Bestellung
	 * hinterlegt sind (im Standard-Rechnungsfeld), falls die Kasse sie nicht erfasst hat.
	 *
	 * Läuft nach dem Kassenvorgang, wenn die Rechnungsadresse bereits gesetzt ist –
	 * überschreibt eine vom Kunden an der Kasse eingegebene Nummer daher nicht.
	 *
	 * @param int|WC_Order $order Bestell-ID oder Bestellung.
	 */
	public function ensure_contact_on_order( $order ) {
		if ( is_numeric( $order ) ) {
			$order = wc_get_order( $order );
		}
		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$pickup = $order->get_meta( '_tf_pickup' );
		if ( ! is_array( $pickup ) ) {
			return;
		}

		$changed = false;

		if ( '' === (string) $order->get_billing_phone() && ! empty( $pickup['phone'] ) ) {
			$order->set_billing_phone( $pickup['phone'] );
			$changed = true;
		}
		if ( '' === (string) $order->get_billing_email() && ! empty( $pickup['email'] ) && is_email( $pickup['email'] ) ) {
			$order->set_billing_email( $pickup['email'] );
			$changed = true;
		}

		if ( $changed ) {
			$order->save();
		}
	}

	/**
	 * Kasse mit der Abholadresse vorbefüllen.
	 *
	 * @param mixed  $value Aktueller Wert.
	 * @param string $input Feldname.
	 * @return mixed
	 */
	public function prefill_checkout( $value, $input ) {
		if ( ! empty( $value ) ) {
			return $value;
		}
		if ( ! function_exists( 'WC' ) || ! WC()->session ) {
			return $value;
		}
		$prefill = WC()->session->get( 'tf_prefill' );
		if ( ! is_array( $prefill ) ) {
			return $value;
		}

		$map = array(
			'billing_first_name' => 'first_name',
			'billing_last_name'  => 'last_name',
			'billing_address_1'  => 'street',
			'billing_postcode'   => 'plz',
			'billing_city'       => 'city',
			'billing_phone'      => 'phone',
			'billing_email'      => 'email',
		);

		if ( isset( $map[ $input ], $prefill[ $map[ $input ] ] ) ) {
			return $prefill[ $map[ $input ] ];
		}

		return $value;
	}

	/**
	 * Adressen im Admin-Bestelldetail anzeigen.
	 *
	 * @param WC_Order $order Bestellung.
	 */
	public function admin_order_addresses( $order ) {
		$pickup        = $order->get_meta( '_tf_pickup' );
		$delivery_diff = $order->get_meta( '_tf_delivery_diff' );
		$delivery      = $order->get_meta( '_tf_delivery' );

		if ( ! is_array( $pickup ) ) {
			return;
		}

		echo '<div class="tf-order-addresses" style="margin-top:12px;">';
		echo '<h3>' . esc_html__( 'Abholadresse', 'teppichfee-bestellformular' ) . '</h3>';
		echo '<p>' . wp_kses_post( $this->format_address_html( $pickup ) ) . '</p>';

		$ref = $order->get_meta( '_tf_pickup_ref' );
		if ( is_array( $ref ) && ! empty( $ref['city'] ) ) {
			$note = esc_html( $ref['city'] );
			if ( ! empty( $ref['dist'] ) ) {
				/* translators: %s: Entfernung in km. */
				$note .= ' · ' . esc_html( sprintf( __( '%s km ab altem Standort Fechenheim (nur Info, nicht im Preis)', 'teppichfee-bestellformular' ), $ref['dist'] ) );
			}
			echo '<p style="color:#666;font-size:12px;margin-top:-6px;"><em>' . wp_kses_post( $note ) . '</em></p>';
		}

		if ( 'yes' === $delivery_diff && is_array( $delivery ) ) {
			echo '<h3>' . esc_html__( 'Lieferadresse', 'teppichfee-bestellformular' ) . '</h3>';
			echo '<p>' . wp_kses_post( $this->format_address_html( $delivery ) ) . '</p>';
		} else {
			echo '<p><em>' . esc_html__( 'Lieferung an die Abholadresse.', 'teppichfee-bestellformular' ) . '</em></p>';
		}
		echo '</div>';
	}

	/**
	 * Adresse als HTML formatieren.
	 *
	 * @param array $addr Adresse.
	 * @return string
	 */
	private function format_address_html( $addr ) {
		$lines   = array();
		$lines[] = trim( $addr['first_name'] . ' ' . $addr['last_name'] );
		$lines[] = $addr['street'];
		$lines[] = trim( $addr['plz'] . ' ' . $addr['city'] );
		if ( ! empty( $addr['phone'] ) ) {
			$lines[] = __( 'Tel.: ', 'teppichfee-bestellformular' ) . $addr['phone'];
		}
		if ( ! empty( $addr['email'] ) ) {
			$lines[] = __( 'E-Mail: ', 'teppichfee-bestellformular' ) . $addr['email'];
		}
		$lines = array_filter( array_map( 'trim', $lines ) );
		return implode( '<br>', array_map( 'esc_html', $lines ) );
	}

	/**
	 * Foto-Vorschau bei den Bestellpositionen im Admin.
	 *
	 * @param int    $item_id Positions-ID.
	 * @param object $item    Position.
	 * @param mixed  $product Produkt.
	 */
	public function admin_order_item_photos( $item_id, $item, $product ) {
		if ( ! is_object( $item ) || ! method_exists( $item, 'get_meta_data' ) ) {
			return;
		}

		$has_photos = false;
		$html       = '';

		foreach ( $item->get_meta_data() as $meta ) {
			$key = isset( $meta->key ) ? $meta->key : '';
			if ( 0 === strpos( (string) $key, '_tf_photos_' ) ) {
				$ids = maybe_unserialize( $meta->value );
				if ( is_array( $ids ) ) {
					foreach ( $ids as $id ) {
						$thumb = wp_get_attachment_image( (int) $id, array( 60, 60 ) );
						$full  = wp_get_attachment_url( (int) $id );
						if ( $thumb && $full ) {
							$has_photos = true;
							$html      .= '<a href="' . esc_url( $full ) . '" target="_blank" rel="noopener" style="display:inline-block;margin:2px;">' . $thumb . '</a>';
						}
					}
				}
			}
		}

		if ( $has_photos ) {
			echo '<div class="tf-item-photos" style="margin-top:6px;"><strong>' . esc_html__( 'Fotos der Verschmutzungen:', 'teppichfee-bestellformular' ) . '</strong><br>' . wp_kses_post( $html ) . '</div>';
		}
	}
}
