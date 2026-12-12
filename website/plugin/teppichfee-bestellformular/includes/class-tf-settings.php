<?php
/**
 * Admin-Einstellungsseite.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verwaltet die Einstellungsseite im Admin-Bereich.
 */
class TF_Settings {

	/**
	 * Singleton-Instanz.
	 *
	 * @var TF_Settings|null
	 */
	private static $instance = null;

	const OPTION_GROUP = 'tf_settings_group';
	const OPTION_NAME  = 'tf_settings';
	const PAGE_SLUG    = 'tf-bestellformular';

	/**
	 * Instanz abrufen.
	 *
	 * @return TF_Settings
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
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Menüeintrag hinzufügen.
	 */
	public function add_menu() {
		add_menu_page(
			__( 'Teppichfee Bestellformular', 'teppichfee-bestellformular' ),
			__( 'Teppichfee', 'teppichfee-bestellformular' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' ),
			'dashicons-cart',
			56
		);
	}

	/**
	 * Einstellungen registrieren.
	 */
	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_NAME,
			array(
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => tf_default_settings(),
			)
		);
	}

	/**
	 * Eingaben bereinigen.
	 *
	 * @param array $input Roh-Eingabe.
	 * @return array
	 */
	public function sanitize( $input ) {
		$current = tf_get_settings();
		$out     = $current;

		if ( isset( $input['rate_auto'] ) ) {
			$out['rate_auto'] = round( (float) str_replace( ',', '.', $input['rate_auto'] ), 2 );
		}
		if ( isset( $input['rate_hand'] ) ) {
			$out['rate_hand'] = round( (float) str_replace( ',', '.', $input['rate_hand'] ), 2 );
		}
		foreach ( array( 'pkg_kids_rate', 'pkg_pets_rate', 'pkg_shave_rate' ) as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$out[ $key ] = max( 0, round( (float) str_replace( ',', '.', $input[ $key ] ), 2 ) );
			}
		}
		foreach ( array( 'pkg_kids_info', 'pkg_pets_info', 'pkg_shave_info' ) as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$out[ $key ] = wp_kses_post( $input[ $key ] );
			}
		}
		if ( isset( $input['min_order'] ) ) {
			$out['min_order'] = round( (float) str_replace( ',', '.', $input['min_order'] ), 2 );
		}
		if ( isset( $input['max_photos'] ) ) {
			$out['max_photos'] = max( 0, (int) $input['max_photos'] );
		}
		if ( isset( $input['max_photo_mb'] ) ) {
			$out['max_photo_mb'] = max( 1, (int) $input['max_photo_mb'] );
		}
		if ( isset( $input['info_auto'] ) ) {
			$out['info_auto'] = wp_kses_post( $input['info_auto'] );
		}
		if ( isset( $input['info_hand'] ) ) {
			$out['info_hand'] = wp_kses_post( $input['info_hand'] );
		}
		if ( isset( $input['plz_notice'] ) ) {
			$out['plz_notice'] = wp_kses_post( $input['plz_notice'] );
		}
		if ( isset( $input['intro_text'] ) ) {
			$out['intro_text'] = wp_kses_post( $input['intro_text'] );
		}
		if ( isset( $input['info_unsure'] ) ) {
			$out['info_unsure'] = wp_kses_post( $input['info_unsure'] );
		}
		if ( isset( $input['allowed_plz'] ) ) {
			$out['allowed_plz'] = sanitize_textarea_field( $input['allowed_plz'] );
		}
		if ( isset( $input['product_id'] ) ) {
			$out['product_id'] = (int) $input['product_id'];
		}

		// Maß-Grenzen (cm).
		foreach ( array( 'width_min', 'width_max', 'length_min', 'length_max' ) as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$out[ $key ] = max( 1, (int) $input[ $key ] );
			}
		}
		if ( isset( $input['min_machine_area'] ) ) {
			$out['min_machine_area'] = max( 0, round( (float) str_replace( ',', '.', $input['min_machine_area'] ), 2 ) );
		}

		// Kontakt / WhatsApp.
		if ( isset( $input['phone'] ) ) {
			$out['phone'] = sanitize_text_field( $input['phone'] );
		}
		if ( isset( $input['whatsapp'] ) ) {
			$out['whatsapp'] = preg_replace( '/\D/', '', (string) $input['whatsapp'] );
		}
		$out['whatsapp_enabled'] = empty( $input['whatsapp_enabled'] ) ? 0 : 1;
		if ( isset( $input['whatsapp_text'] ) ) {
			$out['whatsapp_text'] = sanitize_textarea_field( $input['whatsapp_text'] );
		}
		if ( isset( $input['whatsapp_msg'] ) ) {
			$out['whatsapp_msg'] = sanitize_textarea_field( $input['whatsapp_msg'] );
		}

		return $out;
	}

	/**
	 * Einstellungsseite ausgeben.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = tf_get_settings();
		$rules    = tf_parse_allowed_plz( $settings['allowed_plz'] );
		$wc_ok    = tf_is_woocommerce_active();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Teppichfee Bestellformular', 'teppichfee-bestellformular' ); ?></h1>

			<?php if ( ! $wc_ok ) : ?>
				<div class="notice notice-error"><p>
					<?php esc_html_e( 'WooCommerce ist nicht aktiv. Das Bestellformular funktioniert erst, wenn WooCommerce installiert und aktiviert ist.', 'teppichfee-bestellformular' ); ?>
				</p></div>
			<?php endif; ?>

			<div class="notice notice-info">
				<p>
					<strong><?php esc_html_e( 'So bindest du das Formular ein:', 'teppichfee-bestellformular' ); ?></strong>
					<?php esc_html_e( 'Füge auf einer beliebigen Seite den Shortcode ein:', 'teppichfee-bestellformular' ); ?>
					<code>[teppichfee_formular]</code>
				</p>
			</div>

			<form method="post" action="options.php">
				<?php settings_fields( self::OPTION_GROUP ); ?>

				<h2><?php esc_html_e( 'Preise', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_rate_auto"><?php esc_html_e( 'Preis vollautomatische Reinigung (€ / m²)', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="number" step="0.01" min="0" id="tf_rate_auto" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[rate_auto]" value="<?php echo esc_attr( $settings['rate_auto'] ); ?>" class="small-text"> €</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_rate_hand"><?php esc_html_e( 'Preis Handwäsche (€ / m²)', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="number" step="0.01" min="0" id="tf_rate_hand" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[rate_hand]" value="<?php echo esc_attr( $settings['rate_hand'] ); ?>" class="small-text"> €</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_min_order"><?php esc_html_e( 'Mindestbestellwert (€)', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<input type="number" step="0.01" min="0" id="tf_min_order" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[min_order]" value="<?php echo esc_attr( $settings['min_order'] ); ?>" class="small-text"> €
							<p class="description"><?php esc_html_e( 'Liegt der Bestellwert darunter, muss der Kunde den Fehlbetrag bis zum Mindestbestellwert übernehmen, um fortzufahren.', 'teppichfee-bestellformular' ); ?></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Zusatzpakete', 'teppichfee-bestellformular' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Der Aufpreis wird pro m² auf den normalen m²-Preis aufgeschlagen. Der Infotext erscheint beim ⓘ-Knopf im Formular (HTML erlaubt, z. B. <ul><li>…</li></ul>).', 'teppichfee-bestellformular' ); ?></p>
				<table class="form-table" role="presentation">
					<?php foreach ( array( 'kids' => __( 'Kleinkinderpaket', 'teppichfee-bestellformular' ), 'pets' => __( 'Haustierpaket', 'teppichfee-bestellformular' ), 'shave' => __( 'Feenschliff', 'teppichfee-bestellformular' ) ) as $pk => $pl ) : ?>
					<tr>
						<th scope="row"><label for="tf_pkg_<?php echo esc_attr( $pk ); ?>_rate"><?php echo esc_html( $pl ); ?> – <?php esc_html_e( 'Aufpreis (€ / m²)', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="number" step="0.01" min="0" id="tf_pkg_<?php echo esc_attr( $pk ); ?>_rate" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[pkg_<?php echo esc_attr( $pk ); ?>_rate]" value="<?php echo esc_attr( $settings[ 'pkg_' . $pk . '_rate' ] ); ?>" class="small-text"> €</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_pkg_<?php echo esc_attr( $pk ); ?>_info"><?php echo esc_html( $pl ); ?> – <?php esc_html_e( 'Infotext', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_pkg_<?php echo esc_attr( $pk ); ?>_info" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[pkg_<?php echo esc_attr( $pk ); ?>_info]" rows="5" class="large-text"><?php echo esc_textarea( $settings[ 'pkg_' . $pk . '_info' ] ); ?></textarea></td>
					</tr>
					<?php endforeach; ?>
				</table>

				<h2><?php esc_html_e( 'Infotexte zur Reinigungsart', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_info_auto"><?php esc_html_e( 'Infotext vollautomatische Reinigung', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_info_auto" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[info_auto]" rows="3" class="large-text"><?php echo esc_textarea( $settings['info_auto'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_info_hand"><?php esc_html_e( 'Infotext Handwäsche', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_info_hand" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[info_hand]" rows="3" class="large-text"><?php echo esc_textarea( $settings['info_hand'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_info_unsure"><?php esc_html_e( 'Infotext „Unsicher / Beratung"', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<textarea id="tf_info_unsure" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[info_unsure]" rows="2" class="large-text"><?php echo esc_textarea( $settings['info_unsure'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Wird angezeigt, wenn der Kunde auf „Unsicher, welche Reinigung?" klickt. Telefon- und WhatsApp-Button werden automatisch ergänzt.', 'teppichfee-bestellformular' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_intro_text"><?php esc_html_e( 'Einleitungstext (oben im Formular)', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_intro_text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[intro_text]" rows="2" class="large-text"><?php echo esc_textarea( $settings['intro_text'] ); ?></textarea></td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Maße der Teppiche (cm)', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Breite (cm)', 'teppichfee-bestellformular' ); ?></th>
						<td>
							<?php esc_html_e( 'von', 'teppichfee-bestellformular' ); ?>
							<input type="number" step="1" min="1" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[width_min]" value="<?php echo esc_attr( $settings['width_min'] ); ?>" class="small-text">
							<?php esc_html_e( 'bis', 'teppichfee-bestellformular' ); ?>
							<input type="number" step="1" min="1" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[width_max]" value="<?php echo esc_attr( $settings['width_max'] ); ?>" class="small-text"> cm
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Länge (cm)', 'teppichfee-bestellformular' ); ?></th>
						<td>
							<?php esc_html_e( 'von', 'teppichfee-bestellformular' ); ?>
							<input type="number" step="1" min="1" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[length_min]" value="<?php echo esc_attr( $settings['length_min'] ); ?>" class="small-text">
							<?php esc_html_e( 'bis', 'teppichfee-bestellformular' ); ?>
							<input type="number" step="1" min="1" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[length_max]" value="<?php echo esc_attr( $settings['length_max'] ); ?>" class="small-text"> cm
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_min_machine_area"><?php esc_html_e( 'Mindestfläche für Maschinenreinigung (m²)', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<input type="number" step="0.01" min="0" id="tf_min_machine_area" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[min_machine_area]" value="<?php echo esc_attr( $settings['min_machine_area'] ); ?>" class="small-text"> m²
							<p class="description"><?php esc_html_e( 'Teppiche unter dieser Fläche werden automatisch mit Handwäsche berechnet (die Maschine greift so kleine Teppiche nicht richtig). 0 = deaktiviert.', 'teppichfee-bestellformular' ); ?></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Abhol- und Liefergebiet (PLZ)', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_allowed_plz"><?php esc_html_e( 'Erlaubte Postleitzahlen', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<textarea id="tf_allowed_plz" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[allowed_plz]" rows="6" class="large-text code" placeholder="70173&#10;70000-71999&#10;80331, 80333"><?php echo esc_textarea( $settings['allowed_plz'] ); ?></textarea>
							<p class="description">
								<?php esc_html_e( 'Eine PLZ oder ein Bereich pro Zeile (Bereiche mit Bindestrich, z. B. 70000-71999). Mehrere Werte können auch mit Komma getrennt werden.', 'teppichfee-bestellformular' ); ?><br>
								<?php
								if ( empty( $rules ) ) {
									echo '<strong>' . esc_html__( 'Aktuell keine Einschränkung – alle PLZ werden akzeptiert.', 'teppichfee-bestellformular' ) . '</strong>';
								} else {
									/* translators: %d: Anzahl der Regeln. */
									echo '<strong>' . esc_html( sprintf( _n( 'Aktuell %d Regel aktiv.', 'Aktuell %d Regeln aktiv.', count( $rules ), 'teppichfee-bestellformular' ), count( $rules ) ) ) . '</strong>';
								}
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_plz_notice"><?php esc_html_e( 'Hinweis bei nicht erlaubter PLZ', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_plz_notice" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[plz_notice]" rows="2" class="large-text"><?php echo esc_textarea( $settings['plz_notice'] ); ?></textarea></td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Kontakt & WhatsApp', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_phone"><?php esc_html_e( 'Telefonnummer', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="text" id="tf_phone" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[phone]" value="<?php echo esc_attr( $settings['phone'] ); ?>" class="regular-text" placeholder="01623702437"></td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_whatsapp"><?php esc_html_e( 'WhatsApp-Nummer (international, ohne +)', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<input type="text" id="tf_whatsapp" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[whatsapp]" value="<?php echo esc_attr( $settings['whatsapp'] ); ?>" class="regular-text" placeholder="491623702437">
							<p class="description"><?php esc_html_e( 'Deutsche Handynummer ohne führende 0 und mit 49 davor, z. B. 0162 3702437 → 491623702437.', 'teppichfee-bestellformular' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'WhatsApp-Hinweis anzeigen', 'teppichfee-bestellformular' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[whatsapp_enabled]" value="1" <?php checked( 1, (int) $settings['whatsapp_enabled'] ); ?>>
								<?php esc_html_e( 'Hinweis „Direkt per WhatsApp bestellen" oben im Formular anzeigen', 'teppichfee-bestellformular' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_whatsapp_text"><?php esc_html_e( 'WhatsApp-Hinweistext', 'teppichfee-bestellformular' ); ?></label></th>
						<td><textarea id="tf_whatsapp_text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[whatsapp_text]" rows="2" class="large-text"><?php echo esc_textarea( $settings['whatsapp_text'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_whatsapp_msg"><?php esc_html_e( 'Vorbelegter WhatsApp-Text', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<textarea id="tf_whatsapp_msg" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[whatsapp_msg]" rows="2" class="large-text"><?php echo esc_textarea( $settings['whatsapp_msg'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Diese Nachricht ist im WhatsApp-Chat schon vorausgefüllt, wenn der Kunde auf den Button tippt.', 'teppichfee-bestellformular' ); ?></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Foto-Upload', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_max_photos"><?php esc_html_e( 'Maximale Fotos pro Teppich', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="number" step="1" min="0" id="tf_max_photos" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[max_photos]" value="<?php echo esc_attr( $settings['max_photos'] ); ?>" class="small-text"></td>
					</tr>
					<tr>
						<th scope="row"><label for="tf_max_photo_mb"><?php esc_html_e( 'Maximale Dateigröße pro Foto (MB)', 'teppichfee-bestellformular' ); ?></label></th>
						<td><input type="number" step="1" min="1" id="tf_max_photo_mb" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[max_photo_mb]" value="<?php echo esc_attr( $settings['max_photo_mb'] ); ?>" class="small-text"></td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'WooCommerce', 'teppichfee-bestellformular' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="tf_product_id"><?php esc_html_e( 'Produkt-ID „Teppichreinigung"', 'teppichfee-bestellformular' ); ?></label></th>
						<td>
							<input type="number" step="1" min="0" id="tf_product_id" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[product_id]" value="<?php echo esc_attr( $settings['product_id'] ); ?>" class="small-text">
							<p class="description">
								<?php
								if ( $settings['product_id'] && function_exists( 'wc_get_product' ) && wc_get_product( $settings['product_id'] ) ) {
									$edit = get_edit_post_link( $settings['product_id'] );
									/* translators: %s: Link zum Produkt. */
									printf( esc_html__( 'Produkt vorhanden (ID %s).', 'teppichfee-bestellformular' ), esc_html( $settings['product_id'] ) );
									if ( $edit ) {
										echo ' <a href="' . esc_url( $edit ) . '">' . esc_html__( 'Produkt bearbeiten', 'teppichfee-bestellformular' ) . '</a>';
									}
								} else {
									esc_html_e( 'Leer lassen – das Produkt wird automatisch angelegt. Nur ändern, wenn du ein bestehendes Produkt verwenden möchtest.', 'teppichfee-bestellformular' );
								}
								?>
							</p>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
