# Öffnungszeiten auf teppich-fee.de eintragen (vorbereitet 08.12.2026)

Quelle: Cem, 08.12.2026 ✅ – Mo–Fr 9:00–17:00 Uhr (so auch bei Apple Business Connect). Sa/So geschlossen.

## Ist-Stand (gelesen per WebFetch, 08.12.)
- Startseite, Footer, Kelkheim-Seite: keine Öffnungszeiten, kein openingHours im Schema sichtbar. ⚠️ Schnipsel 1246 (LocalBusiness) selbst nicht geprüft, da nur lesender Zugriff.
- Einzige Wochentag-Angabe: „In Frankfurt sind wir Montag bis Freitag jeden Tag unterwegs.“ (passt).

## Geplante Änderungen
1. **Schema (Schnipsel 1246, LocalBusiness)** – unsichtbar, ergänzen:
   ```json
   "openingHoursSpecification": [{
     "@type": "OpeningHoursSpecification",
     "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
     "opens": "09:00",
     "closes": "17:00"
   }]
   ```
2. **Footer 84 und Footer 560** (immer beide) – unter Telefon/WhatsApp:
   „Öffnungszeiten: Mo–Fr 9–17 Uhr“
3. **Kontaktseite /kontakt/** – beim Kontaktblock:
   „Öffnungszeiten: Montag bis Freitag, 9–17 Uhr. WhatsApp-Nachrichten können Sie jederzeit senden, wir antworten zu den Öffnungszeiten.“ ⚠️ zweiter Satz nur, wenn Cem zustimmt
4. **Kelkheim-Seite** – im Kontakt-/FAQ-Bereich derselbe Satz wie im Footer.

## Ablauf (nach APPROVALS)
1. Backup der betroffenen Seiten/Footer/Schnipsel (REST-JSON sichern).
2. Schema: live, mit Rich-Results-Test prüfen, berichten.
3. Footer/Kontakt/Kelkheim: Handy-Screenshots → „Ja“ von Cem → live, Cache leeren, Handy + Desktop prüfen.

## Blocker
Schreibzugriff auf teppich-fee.de fehlt in der Standardumgebung (siehe TOOLS.md, TASKS Nr. 2).
