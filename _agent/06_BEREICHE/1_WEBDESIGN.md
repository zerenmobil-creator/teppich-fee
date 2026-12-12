# Bereich 1 – Webdesign (teppich-fee.de)

## Ziel
Saubere, einheitliche Webseite, die auf dem Handy zur Buchung, zum Anruf oder zu WhatsApp führt.

## Stand (08.12.2026) ✅
- Feste Palette und 2 Schriften (siehe `02_STANDARDS/DESIGN.md`).
- Startseite (65): Hero überarbeitet, 5 FAQ, Trustindex-Bewertungen, LCP Handy ~2,0 s, Desktop ~1,8 s.
- Handy-Leiste Anrufen/WhatsApp/Buchen; Footer mit 4 konkreten Vorteilen.
- Buchungsformular: Pakete nebeneinander (alte CSS im Cache war die Ursache).
- Zahlungsarten-Seite neu, im Menü verlinkt.
- Alte Seiten (Handwäsche, Vollautomatisch, Pflegehinweise, Versandarten, Warenkorb, Zahlungsarten) im einheitlichen Layout mit FAQ und Buchen-Button.

- Schema 1246: openingHoursSpecification Mo–Fr 9–17 Uhr (08.12.; vorher fälschlich Mo–Fr 8–18 + Sa 9–14). Backup: Entwurf 4065.
- Öffnungszeiten sichtbar (08.12., Freigabe Cem): Kontakt 3578 Widget 4cddc34 „Rufen Sie uns an: Montag bis Freitag, 9–17 Uhr.“; Footer 84 Zeile `.tfv-oz` in tfv0001; Footer 560 neues HTML-Widget tfoz560. Backups: Entwürfe 4066 (84), 4067 (560), 4068 (3578).
- Buchungs-Plugin „Teppichfee Bestellformular“ 1.0.8 um Paket `shave` „Feenschliff“ (Preis in Einstellungen, aktuell 5 €/m²) erweitert (08.12.): functions.php (tf_packages, Defaults, tf_feenschliff_live), class-tf-settings.php, class-tf-form.php, templates/form.php. Backups als Entwürfe (Elementor-Code) 4072–4075. Live für alle seit 08.12. (tf_feenschliff_live() gibt true zurück); „Deine Bestellung“ → „Ihre Bestellung“ in templates/form.php. Achtung: Plugin-Update würde das überschreiben.
- Wollteppich-Seite 3761: Abschnitt „Feenschliff“ mit Vorher/Nachher (4076/4077) vor „Pflege zwischen den Reinigungen“ (08.12., Freigabe Cem). Backup: Entwurf 4080. SEO (08.12.): H2 „Wollteppich fusselt? …“, Satz „Teppich scheren oder rasieren“, FAQ-Frage + FAQPage-Schema; Links von Handwäsche 879 (Widget tfshanh) und Berber 3759 auf #feenschliff. Backups 4082, 4084, 4085.
- Menü Wissenswertes verkleinert (11.12., Freigabe Cem): Hauptmenü 40 zeigt „Wissenswertes“ (1453) ohne Untermenü. Die 7 Unterpunkte (3779, 3784, 3783, 1537, 3880, 2736 „Kitas & Jugendeinrichtungen“, 2717) liegen im neuen Menü 44 „Wissenswertes (Footer)“. Footer 84: neue Spalte (Container 8de9e8a, Überschrift 712e119, Nav 2fc39bd) vor „Rechtliches“, 3 Spalten je 33,333 %. Backup 4104. Footer 560 (Buchungsseite) bewusst unverändert.
- ❌ teils überholt, aktueller Stand siehe „Buchung/Kasse Umbau“ (1.0.15). Kostenrechner Schritt 1 kompakt (11.12., Freigabe Cem; seit 1.0.12 NUR im schlanken Rechner `.tf-slim` der Startseite, Buchungsseite /teppichreinigung-buchen/ = volle Ansicht mit Paketen, Preisleiste bleibt überall): Am Ende von teppichfee.js ein Block `tfCompactInit`: Zusatzpakete + Fotos + Erklärtexte erst nach „Weiter zur Buchung“ (dann Button wieder „Weiter zur Adresse“), Reinigungsarten am Handy nebeneinander, Hinweis „unter 1 m²“ nur bei Bedarf. Feste Preisleiste „Gesamtpreis“ (Wert aus .tf-subtotal) über der Handy-Leiste .tf-bar, nur in Schritt 1. Backup 4107.
- Formular in Sie-Form (11.12., Freigabe Cem): templates/form.php, class-tf-form.php, functions.php, class-tf-ajax.php und Einstellung plz_notice. Backups 4109–4112. Admin-Texte (Einstellungsseite) bleiben in Du-Form.
- Startseite 65 (11.12., Freigabe Cem): Rechner-Widget f6c345a (Shortcode, Klasse `tf-slim`) in den Hero (Container eccc44c) nach Text cd062cc verschoben; Button „Preis kostenlos berechnen“ (e0b3d46), Kasten „NEU Kleinkinder- und Haustierpaket“ (a7c1e01) und unterer Rechner-Abschnitt (ad53b16) entfernt. `.tf-slim` blendet Einleitung, WhatsApp-Kasten, Schrittanzeige, Größenhinweise, Flächenzeile, „Teppich 1“, weiteren Teppich und Zwischensumme bis „Weiter zur Buchung“ aus. Backup Seite 4113. Plugin-Version 1.0.12 (TF_VERSION bei jeder JS-Änderung erhöhen, damit Browser neues JS laden; Backup 4117). Box: gelber Rahmen, Hintergrund #FFF3D6, Überschrift „Kostenrechner“ statt „Reinigungsart“; „Weiteren Teppich hinzufügen“ sichtbar, Zwischensumme erst ab 2 Teppichen.
- Startseite 65 Hero-Text (11.12., Cem): in Text-Widget cd062cc nur noch H1 „Teppichreinigung mit Abholservice im Rhein-Main-Gebiet.“; „Reduziert Bakterien …“ und Zeile `.tf-ab8` (ab 8 € · Abholung inkl.) entfernt. Backup 4118.
- Hub 1451 (/wissenswertes/), Widget c5e1fef: Teppich-Lexikon und Über uns ergänzt; Widget 4db9d0b: weitere Ratgeber + „Alle Ratgeber ansehen →“. Backups 4090, 4105.
- Buchung/Kasse Umbau 11./12.12.2026 (Cem) ✅: Plugin 1.0.15 + Snippet 4135. Code-Sicherung im Repo unter `website/` (README dort). Kernpunkte: PLZ-Pop-up mit Mindestwert-Optionen, Handy-Leiste „Gesamt/Weiter“ (gelber Knopf in Schritt 1 am Handy aus), Kasse als Beleg „Bestellübersicht“ + Zahlungs-Kacheln, Knopf „Teppich-Fee soll entscheiden“ (vorläufig 8 €/m², dann nur Zahlung bei Lieferung/Rechnung), eigener „Kauf auf Rechnung“ (Germanized, 14 Tage) + Klarna als Zusatz. Footer-Container 20612da nie ganz ausblenden (enthält Handy-Leiste .tf-bar). Eigene Geräte werden nicht gemessen (localStorage tf_intern, Link ?tf_intern=1).
- 12.12.2026 (Cem Ok) ✅: Snippet 4144 Rückruf-Leiste + Pop-up unter Startseiten-Rechner (Details 2_SEO). Snippet 4145 Vertrauenszeile über dem Buchungsformular („★ 5,0 bei Google · Kostenlose Abholung & Lieferung · Zurück in 3–5 Werktagen“ + Wunschtermin wird telefonisch abgestimmt) und Platzhalter Anmerkungsfeld „Wunschtag oder Uhrzeit für die Abholung, Klingelname …“. Bewusst getrennt von 4135. Rückbau: Snippet auf Entwurf.
- 12.12.2026 (Cem) ✅: Schritt 3 „Übersicht“ wird übersprungen (Snippet 4145): Nach „Weiter zur Kasse“ in Schritt 2 klickt das Script automatisch #tf-submit → direkt /kasse/ (Kasse zeigt ohnehin Bestellübersicht + AGB). Ausnahme: Mindestwert-Haken offen → Übersicht bleibt. Handy-Kopf „Schritt N von 2“. GA4 buchung_schritt 3 + buchung_absenden feuern weiter (direkt hintereinander). Getestet 64 € (Kelkheim) und 80 € mit Ausgleich (Raunheim), Zurück von Kasse → Schritt 1 mit Daten. Backup localStorage tf_backup_snippet4145_1212a.

## Regeln
- Ablauf: `02_STANDARDS/WORKFLOWS.md` → „Webseite ändern“. Freigaben: `APPROVALS.md`.
- Nur sinnvolle Korrekturen, keine reine Kosmetik.

## Offene Aufgaben
Siehe `03_OPERATIONS/TASKS.md`, Bereich 1.
