<?php
/**
 * Frontend-Template des Bestellformulars.
 *
 * Verfügbare Variablen:
 * @var array $settings Plugin-Einstellungen.
 *
 * @package Teppichfee_Bestellformular
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rate_auto = number_format_i18n( $settings['rate_auto'], 2 );
$rate_hand = number_format_i18n( $settings['rate_hand'], 2 );

// Schwelle für automatische Handwäsche (z. B. "1") – ohne überflüssige Nullen.
$tf_min_area_label = rtrim( rtrim( number_format( (float) $settings['min_machine_area'], 2, ',', '.' ), '0' ), ',' );

$tf_tel     = tf_tel_href( $settings['phone'] );
$tf_wa_url  = tf_whatsapp_url( $settings['whatsapp'], $settings['whatsapp_msg'] );
$tf_wa_show = ! empty( $settings['whatsapp_enabled'] ) && '' !== $tf_wa_url;
?>
<div class="tf-form" id="tf-form">

	<?php if ( ! empty( $settings['intro_text'] ) ) : ?>
		<p class="tf-intro"><?php echo wp_kses_post( $settings['intro_text'] ); ?></p>
	<?php endif; ?>

	<?php if ( $tf_wa_show ) : ?>
		<div class="tf-wa-banner">
			<span class="tf-wa-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.8 14.01c-.24.68-1.42 1.32-1.95 1.36-.5.04-.99.22-3.35-.7-2.83-1.12-4.6-4.02-4.74-4.21-.14-.19-1.13-1.5-1.13-2.86 0-1.36.71-2.03.96-2.31.25-.28.55-.35.73-.35.18 0 .37 0 .53.01.17.01.4-.06.62.48.24.56.81 1.94.88 2.08.07.14.12.3.02.49-.09.19-.14.3-.28.47-.14.16-.29.36-.42.49-.14.14-.28.29-.12.56.16.28.72 1.18 1.54 1.91 1.06.95 1.96 1.24 2.24 1.38.28.14.44.12.6-.07.16-.19.69-.81.87-1.08.18-.28.37-.23.62-.14.25.09 1.6.76 1.87.9.28.14.46.21.53.32.07.12.07.66-.17 1.34z"/></svg>
			</span>
			<span class="tf-wa-text"><?php echo esc_html( $settings['whatsapp_text'] ); ?></span>
			<a class="tf-wa-btn" href="<?php echo esc_url( $tf_wa_url ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'Per WhatsApp fragen', 'teppichfee-bestellformular' ); ?></a>
		</div>
	<?php endif; ?>

	<!-- Fortschrittsanzeige -->
	<ol class="tf-steps" aria-hidden="true">
		<li class="tf-step-indicator is-active" data-step="1"><span class="tf-step-num">1</span><span class="tf-step-label"><?php esc_html_e( 'Teppiche', 'teppichfee-bestellformular' ); ?></span></li>
		<li class="tf-step-indicator" data-step="2"><span class="tf-step-num">2</span><span class="tf-step-label"><?php esc_html_e( 'Adresse', 'teppichfee-bestellformular' ); ?></span></li>
		<li class="tf-step-indicator" data-step="3"><span class="tf-step-num">3</span><span class="tf-step-label"><?php esc_html_e( 'Übersicht', 'teppichfee-bestellformular' ); ?></span></li>
	</ol>

	<div class="tf-global-error" role="alert" hidden></div>

	<!-- =============== SCHRITT 1: TEPPICHE =============== -->
	<section class="tf-panel is-active" data-panel="1">
		<div class="tf-carpets" id="tf-carpets"></div>

		<button type="button" class="tf-btn tf-btn-add" id="tf-add-carpet">
			<span aria-hidden="true">＋</span> <?php esc_html_e( 'Teppich hinzufügen', 'teppichfee-bestellformular' ); ?>
		</button>

		<div class="tf-subtotal-bar">
			<span><?php esc_html_e( 'Zwischensumme', 'teppichfee-bestellformular' ); ?></span>
			<strong class="tf-subtotal">–</strong>
		</div>

		<div class="tf-actions">
			<button type="button" class="tf-btn tf-btn-primary" data-next><?php esc_html_e( 'Weiter zur Adresse', 'teppichfee-bestellformular' ); ?></button>
		</div>
	</section>

	<!-- =============== SCHRITT 2: ADRESSE =============== -->
	<section class="tf-panel" data-panel="2">
		<h3 class="tf-section-title"><?php esc_html_e( 'Abholadresse', 'teppichfee-bestellformular' ); ?></h3>
		<p class="tf-section-hint"><?php esc_html_e( 'Von dieser Adresse holen wir Ihre Teppiche ab.', 'teppichfee-bestellformular' ); ?></p>

		<div class="tf-address" data-address="pickup">
			<div class="tf-field-row">
				<label class="tf-field">
					<span><?php esc_html_e( 'Vorname', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="first_name" autocomplete="given-name" required>
				</label>
				<label class="tf-field">
					<span><?php esc_html_e( 'Nachname', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="last_name" autocomplete="family-name" required>
				</label>
			</div>
			<label class="tf-field">
				<span><?php esc_html_e( 'Straße und Hausnummer', 'teppichfee-bestellformular' ); ?> *</span>
				<input type="text" data-field="street" autocomplete="street-address" required>
			</label>
			<div class="tf-field-row">
				<label class="tf-field tf-field-plz">
					<span><?php esc_html_e( 'PLZ', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="plz" inputmode="numeric" autocomplete="postal-code" maxlength="5" required>
				</label>
				<label class="tf-field tf-field-city">
					<span><?php esc_html_e( 'Ort', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="city" autocomplete="address-level2" required>
				</label>
			</div>
			<div class="tf-plz-feedback" data-plz-feedback hidden></div>

			<div class="tf-field-row">
				<label class="tf-field">
					<span><?php esc_html_e( 'Telefon', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="tel" data-field="phone" autocomplete="tel" required>
					<small class="tf-field-hint"><?php esc_html_e( 'Pflichtfeld – für Rückfragen und Terminabklärung zur Abholung.', 'teppichfee-bestellformular' ); ?></small>
				</label>
				<label class="tf-field">
					<span><?php esc_html_e( 'E-Mail', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="email" data-field="email" autocomplete="email" required>
				</label>
			</div>
			<label class="tf-field">
				<span><?php esc_html_e( 'Anmerkung (optional)', 'teppichfee-bestellformular' ); ?></span>
				<textarea data-field="note" rows="2" placeholder="<?php esc_attr_e( 'z. B. Klingelname, beste Abholzeit …', 'teppichfee-bestellformular' ); ?>"></textarea>
			</label>
		</div>

		<label class="tf-check tf-delivery-toggle">
			<input type="checkbox" id="tf-delivery-diff">
			<span><?php esc_html_e( 'Lieferadresse weicht von der Abholadresse ab', 'teppichfee-bestellformular' ); ?></span>
		</label>

		<div class="tf-address tf-delivery-fields" data-address="delivery" hidden>
			<h3 class="tf-section-title"><?php esc_html_e( 'Lieferadresse', 'teppichfee-bestellformular' ); ?></h3>
			<div class="tf-field-row">
				<label class="tf-field">
					<span><?php esc_html_e( 'Vorname', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="first_name" autocomplete="given-name">
				</label>
				<label class="tf-field">
					<span><?php esc_html_e( 'Nachname', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="last_name" autocomplete="family-name">
				</label>
			</div>
			<label class="tf-field">
				<span><?php esc_html_e( 'Straße und Hausnummer', 'teppichfee-bestellformular' ); ?> *</span>
				<input type="text" data-field="street" autocomplete="street-address">
			</label>
			<div class="tf-field-row">
				<label class="tf-field tf-field-plz">
					<span><?php esc_html_e( 'PLZ', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="plz" inputmode="numeric" maxlength="5">
				</label>
				<label class="tf-field tf-field-city">
					<span><?php esc_html_e( 'Ort', 'teppichfee-bestellformular' ); ?> *</span>
					<input type="text" data-field="city">
				</label>
			</div>
		</div>

		<div class="tf-actions">
			<button type="button" class="tf-btn tf-btn-ghost" data-prev><?php esc_html_e( 'Zurück', 'teppichfee-bestellformular' ); ?></button>
			<button type="button" class="tf-btn tf-btn-primary" data-next><?php esc_html_e( 'Weiter zur Übersicht', 'teppichfee-bestellformular' ); ?></button>
		</div>
	</section>

	<!-- =============== SCHRITT 3: ÜBERSICHT =============== -->
	<section class="tf-panel" data-panel="3">
		<h3 class="tf-section-title"><?php esc_html_e( 'Ihre Bestellung', 'teppichfee-bestellformular' ); ?></h3>
		<div class="tf-summary" id="tf-summary"></div>

		<div class="tf-min-order" id="tf-min-order" hidden>
			<p class="tf-min-order-text"></p>
			<label class="tf-check">
				<input type="checkbox" id="tf-accept-min">
				<span class="tf-min-order-accept"></span>
			</label>
		</div>

		<div class="tf-total-bar">
			<span><?php esc_html_e( 'Gesamtpreis', 'teppichfee-bestellformular' ); ?></span>
			<strong class="tf-total">–</strong>
		</div>
		<p class="tf-total-note"><?php esc_html_e( 'inkl. MwSt. Die Zahlungsart wählen Sie im nächsten Schritt – auch Barzahlung bei Lieferung.', 'teppichfee-bestellformular' ); ?></p>

		<div class="tf-actions">
			<button type="button" class="tf-btn tf-btn-ghost" data-prev><?php esc_html_e( 'Zurück', 'teppichfee-bestellformular' ); ?></button>
			<button type="button" class="tf-btn tf-btn-primary tf-btn-submit" id="tf-submit"><?php esc_html_e( 'Weiter zur Kasse', 'teppichfee-bestellformular' ); ?></button>
		</div>
	</section>

</div>

<!-- =============== VORLAGE: EIN TEPPICH =============== -->
<template id="tf-carpet-template">
	<div class="tf-carpet" data-carpet>
		<div class="tf-carpet-head">
			<h3 class="tf-carpet-title"><?php esc_html_e( 'Teppich', 'teppichfee-bestellformular' ); ?> <span class="tf-carpet-num">1</span></h3>
			<button type="button" class="tf-carpet-remove" data-remove aria-label="<?php esc_attr_e( 'Teppich entfernen', 'teppichfee-bestellformular' ); ?>">✕</button>
		</div>

		<div class="tf-field-group">
			<span class="tf-label"><?php esc_html_e( 'Reinigungsart', 'teppichfee-bestellformular' ); ?> *</span>
			<div class="tf-type-cards">
				<label class="tf-type-card">
					<input type="radio" name="tf-type-__UID__" value="auto" data-type>
					<span class="tf-type-card-inner">
						<span class="tf-type-name"><?php esc_html_e( 'Vollautomatische Reinigung', 'teppichfee-bestellformular' ); ?></span>
						<span class="tf-type-price"><?php echo esc_html( $rate_auto ); ?> € <?php esc_html_e( 'pro m²', 'teppichfee-bestellformular' ); ?></span>
					</span>
				</label>
				<label class="tf-type-card">
					<input type="radio" name="tf-type-__UID__" value="hand" data-type>
					<span class="tf-type-card-inner">
						<span class="tf-type-name"><?php esc_html_e( 'Handwäsche', 'teppichfee-bestellformular' ); ?></span>
						<span class="tf-type-price"><?php echo esc_html( $rate_hand ); ?> € <?php esc_html_e( 'pro m²', 'teppichfee-bestellformular' ); ?></span>
					</span>
				</label>
			</div>
			<button type="button" class="tf-type-unsure" data-unsure aria-expanded="false">
				<span class="tf-unsure-q" aria-hidden="true">?</span>
				<?php esc_html_e( 'Unsicher, welche Reinigung passt?', 'teppichfee-bestellformular' ); ?>
			</button>
			<div class="tf-type-info" data-info-auto hidden><?php echo wp_kses_post( wpautop( $settings['info_auto'] ) ); ?></div>
			<div class="tf-type-info" data-info-hand hidden><?php echo wp_kses_post( wpautop( $settings['info_hand'] ) ); ?></div>
			<div class="tf-type-info tf-info-unsure" data-info-unsure hidden>
				<?php echo wp_kses_post( wpautop( $settings['info_unsure'] ) ); ?>
				<div class="tf-contact-btns">
					<?php if ( $tf_tel ) : ?>
						<a class="tf-contact-btn" href="<?php echo esc_url( $tf_tel ); ?>"><span aria-hidden="true">📞</span> <?php echo esc_html( $settings['phone'] ); ?></a>
					<?php endif; ?>
					<?php if ( $tf_wa_url ) : ?>
						<a class="tf-contact-btn tf-contact-wa" href="<?php echo esc_url( $tf_wa_url ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'WhatsApp', 'teppichfee-bestellformular' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<p class="tf-minarea-notice" data-minarea-notice hidden>
				<span class="tf-minarea-icon" aria-hidden="true">ℹ</span>
				<span>
				<?php
				printf(
					/* translators: 1: Fläche in m², 2: Handwäsche-Preis pro m². */
					esc_html__( 'Teppiche unter %1$s m² reinigen wir ausschließlich von Hand – so kleine Teppiche greift die Maschine nicht richtig. Die Handwäsche (%2$s €/m²) wird automatisch berechnet.', 'teppichfee-bestellformular' ),
					esc_html( $tf_min_area_label ),
					esc_html( $rate_hand )
				);
				?>
				</span>
			</p>
		</div>

		<div class="tf-field-group">
			<span class="tf-label"><?php esc_html_e( 'Maße des Teppichs', 'teppichfee-bestellformular' ); ?> *</span>
			<div class="tf-size-row">
				<label class="tf-field tf-field-size">
					<span><?php esc_html_e( 'Breite (cm)', 'teppichfee-bestellformular' ); ?></span>
					<input type="number" data-width min="<?php echo esc_attr( $settings['width_min'] ); ?>" max="<?php echo esc_attr( $settings['width_max'] ); ?>" step="1" inputmode="numeric" placeholder="<?php echo esc_attr( sprintf( __( 'z. B. %d', 'teppichfee-bestellformular' ), 200 ) ); ?>">
					<small class="tf-size-hint"><?php echo esc_html( sprintf( __( '%1$d–%2$d cm', 'teppichfee-bestellformular' ), $settings['width_min'], $settings['width_max'] ) ); ?></small>
				</label>
				<span class="tf-size-x" aria-hidden="true">×</span>
				<label class="tf-field tf-field-size">
					<span><?php esc_html_e( 'Länge (cm)', 'teppichfee-bestellformular' ); ?></span>
					<input type="number" data-length min="<?php echo esc_attr( $settings['length_min'] ); ?>" max="<?php echo esc_attr( $settings['length_max'] ); ?>" step="1" inputmode="numeric" placeholder="<?php echo esc_attr( sprintf( __( 'z. B. %d', 'teppichfee-bestellformular' ), 300 ) ); ?>">
					<small class="tf-size-hint"><?php echo esc_html( sprintf( __( '%1$d–%2$d cm', 'teppichfee-bestellformular' ), $settings['length_min'], $settings['length_max'] ) ); ?></small>
				</label>
			</div>
			<p class="tf-area-line" data-area-line hidden>
				<?php esc_html_e( 'Fläche', 'teppichfee-bestellformular' ); ?>: <strong data-area>0</strong> m²
			</p>
		</div>

		<div class="tf-field-group">
			<span class="tf-label"><?php esc_html_e( 'Zusatzpakete (optional)', 'teppichfee-bestellformular' ); ?></span>
			<?php
			$tf_pkg_icons = array(
				'kids' => '👶',
				'pets' => '🐶🐱',
		'shave' => '✨',
			);
			?>
			<div class="tf-pkgs">
			<?php
			foreach ( tf_packages() as $pk => $pl ) : if ( 'shave' === $pk && ! tf_feenschliff_live() ) { continue; }
				$pr = number_format_i18n( (float) $settings[ 'pkg_' . $pk . '_rate' ], 2 );
				?>
			<div class="tf-pkg">
				<label class="tf-pkg-card">
					<input type="checkbox" value="<?php echo esc_attr( $pk ); ?>" data-pkg>
					<span class="tf-pkg-icon" aria-hidden="true"><?php echo esc_html( $tf_pkg_icons[ $pk ] ); ?></span>
					<span class="tf-pkg-name"><?php echo esc_html( $pl ); ?></span>
					<span class="tf-pkg-price">+ <?php echo esc_html( $pr ); ?> € <?php esc_html_e( 'pro m²', 'teppichfee-bestellformular' ); ?></span>
				</label>
				<button type="button" class="tf-pkg-info-btn" data-pkg-info="<?php echo esc_attr( $pk ); ?>" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( __( 'Was ist im %s enthalten?', 'teppichfee-bestellformular' ), $pl ) ); ?>">i</button>
			</div>
			<?php endforeach; ?>
			</div>
			<?php foreach ( tf_packages() as $pk => $pl ) : if ( 'shave' === $pk && ! tf_feenschliff_live() ) { continue; } ?>
			<div class="tf-type-info tf-pkg-info" data-pkg-info-box="<?php echo esc_attr( $pk ); ?>" hidden><strong><?php echo esc_html( $pl ); ?></strong><?php echo wp_kses_post( wpautop( $settings[ 'pkg_' . $pk . '_info' ] ) ); ?></div>
			<?php endforeach; ?>
		</div>

		<div class="tf-field-group">
			<span class="tf-label"><?php esc_html_e( 'Fotos von Verschmutzungen (optional)', 'teppichfee-bestellformular' ); ?></span>
			<p class="tf-upload-hint"><?php esc_html_e( 'Laden Sie Fotos von Flecken oder besonderen Stellen hoch, damit wir diese gezielt behandeln können.', 'teppichfee-bestellformular' ); ?></p>
			<div class="tf-dropzone" data-dropzone tabindex="0" role="button">
				<span class="tf-dropzone-icon" aria-hidden="true">📷</span>
				<span class="tf-dropzone-text"><?php esc_html_e( 'Foto auswählen oder hierher ziehen', 'teppichfee-bestellformular' ); ?></span>
				<input type="file" data-file accept="image/*" multiple hidden>
			</div>
			<div class="tf-photos" data-photos></div>
		</div>

		<div class="tf-carpet-price">
			<span><?php esc_html_e( 'Teppichpreis', 'teppichfee-bestellformular' ); ?></span>
			<strong data-carpet-price>–</strong>
		</div>
	</div>
</template>
