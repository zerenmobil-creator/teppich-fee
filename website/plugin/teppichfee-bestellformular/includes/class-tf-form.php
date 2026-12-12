<?php
/**
 * Frontend-Formular: Shortcode, Assets, Rendering.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registriert Shortcode und Frontend-Assets.
 */
class TF_Form {

	/**
	 * Singleton-Instanz.
	 *
	 * @var TF_Form|null
	 */
	private static $instance = null;

	/**
	 * Wird das Formular auf der aktuellen Seite angezeigt?
	 *
	 * @var bool
	 */
	private $has_form = false;

	/**
	 * Instanz abrufen.
	 *
	 * @return TF_Form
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
		add_shortcode( 'teppichfee_formular', array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Assets registrieren (Einbindung erfolgt bei Bedarf).
	 */
	public function register_assets() {
		wp_register_style(
			'teppichfee-form',
			TF_PLUGIN_URL . 'assets/css/teppichfee.css',
			array(),
			TF_VERSION
		);

		wp_register_script(
			'teppichfee-form',
			TF_PLUGIN_URL . 'assets/js/teppichfee.js',
			array(),
			TF_VERSION,
			true
		);
	}

	/**
	 * Assets einbinden und mit Daten versorgen.
	 */
	private function enqueue_assets() {
		$settings = tf_get_settings();

		wp_enqueue_style( 'teppichfee-form' );
		wp_enqueue_script( 'teppichfee-form' );

		wp_localize_script(
			'teppichfee-form',
			'TF_DATA',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'tf_nonce' ),
				'rateAuto'     => (float) $settings['rate_auto'],
				'rateHand'     => (float) $settings['rate_hand'],
				'pkgRates'     => array( 'kids' => (float) $settings['pkg_kids_rate'], 'pets' => (float) $settings['pkg_pets_rate'], 'shave' => (float) ( isset( $settings['pkg_shave_rate'] ) ? $settings['pkg_shave_rate'] : 7 ) ),
				'pkgLabels'    => tf_packages(),
				'minOrder'     => (float) $settings['min_order'],
				'minOrderZones' => tf_min_order_zones(),
				'allowedPlz'   => $settings['allowed_plz'],
				'plzNotice'    => wp_kses_post( $settings['plz_notice'] ),
				'maxPhotos'    => (int) $settings['max_photos'],
				'maxPhotoMB'   => (int) $settings['max_photo_mb'],
				'widthMin'     => (int) $settings['width_min'],
				'widthMax'     => (int) $settings['width_max'],
				'lengthMin'    => (int) $settings['length_min'],
				'lengthMax'    => (int) $settings['length_max'],
				'minMachineArea' => (float) $settings['min_machine_area'],
				'currency'     => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
				'checkoutUrl'  => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
				'i18n'         => $this->get_i18n_strings(),
			)
		);
	}

	/**
	 * Übersetzbare Strings für das JavaScript.
	 *
	 * @return array
	 */
	private function get_i18n_strings() {
		return array(
			'required'        => __( 'Bitte füllen Sie dieses Feld aus.', 'teppichfee-bestellformular' ),
			'chooseType'      => __( 'Bitte wählen Sie eine Reinigungsart.', 'teppichfee-bestellformular' ),
			'invalidSize'     => __( 'Bitte geben Sie Breite und Länge in cm an.', 'teppichfee-bestellformular' ),
			'widthRange'      => __( 'Die Breite muss zwischen %min% und %max% cm liegen.', 'teppichfee-bestellformular' ),
			'lengthRange'     => __( 'Die Länge muss zwischen %min% und %max% cm liegen.', 'teppichfee-bestellformular' ),
			'plzNotAllowed'   => __( 'Diese PLZ liegt außerhalb unseres Gebiets.', 'teppichfee-bestellformular' ),
			'plzChecking'     => __( 'PLZ wird geprüft …', 'teppichfee-bestellformular' ),
			'plzOk'           => __( 'Super, wir sind in Ihrem Gebiet!', 'teppichfee-bestellformular' ),
			'uploading'       => __( 'Wird hochgeladen …', 'teppichfee-bestellformular' ),
			'uploadError'     => __( 'Upload fehlgeschlagen. Bitte erneut versuchen.', 'teppichfee-bestellformular' ),
			'tooManyPhotos'   => __( 'Maximale Anzahl an Fotos erreicht.', 'teppichfee-bestellformular' ),
			'fileTooBig'      => __( 'Die Datei ist zu groß.', 'teppichfee-bestellformular' ),
			'notImage'        => __( 'Bitte nur Bilddateien hochladen.', 'teppichfee-bestellformular' ),
			'submitting'      => __( 'Wird verarbeitet …', 'teppichfee-bestellformular' ),
			'genericError'    => __( 'Es ist ein Fehler aufgetreten. Bitte versuchen Sie es erneut.', 'teppichfee-bestellformular' ),
			'carpet'          => __( 'Teppich', 'teppichfee-bestellformular' ),
			'perM2'           => __( 'pro m²', 'teppichfee-bestellformular' ),
			'area'            => __( 'Fläche', 'teppichfee-bestellformular' ),
			'minOrderNotice'  => __( 'Der Mindestbestellwert beträgt %min%. Es fehlen noch %diff%.', 'teppichfee-bestellformular' ),
			'minOrderAccept'  => __( 'Ich übernehme den Fehlbetrag und akzeptiere den Mindestbestellwert von %min%.', 'teppichfee-bestellformular' ),
		);
	}

	/**
	 * Shortcode-Ausgabe.
	 *
	 * @param array $atts Attribute.
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		if ( ! tf_is_woocommerce_active() ) {
			return '<p>' . esc_html__( 'Das Bestellformular ist momentan nicht verfügbar.', 'teppichfee-bestellformular' ) . '</p>';
		}

		$this->has_form = true;
		$this->enqueue_assets();

		$settings = tf_get_settings();

		ob_start();
		include TF_PLUGIN_DIR . 'templates/form.php';
		return ob_get_clean();
	}
}
