# Website-Code teppich-fee.de (Sicherung)

Stand: 12.12.2026, 01:45 Uhr, exportiert aus WordPress (live).

## Inhalt
- `plugin/teppichfee-bestellformular/` – Buchungs-Plugin, Version 1.0.15, wie es auf dem Server läuft
  (inkl. Hybrid „Teppich-Fee entscheidet“, Zahlarten-Filter, Feenschliff, Weiterleitung Startseiten-Rechner).
- `snippets/` – Elementor „Individueller Code“ (Code + Titel/Status in `.meta.txt`):
  - 4135 – Kostenrechner/Buchungsformular/Kasse: Design, Pop-up PLZ, Leisten, Kasse-Beleg, Zahlungs-Kacheln, Hybrid, Messung aus für eigene Geräte (Kopf, ganze Seite)
  - 4137 – Footer Handy-Anordnung (Buchung/Kasse)
  - 4100 – Formular-Tracking (GA4-Ereignisse)
  - 4131 – Google-Tag bei Complianz-Statistik
  - 2678 – Google-Tag Marketing (Consent-Update)
  - 4144 – Rückruf-Leiste + Pop-up unter dem Startseiten-Rechner (Body-Ende, läuft nur auf /), sendet an Elementor-Formular tfrrf01 auf Seite 4143
  - 4145 – Vertrauenszeile + Schritt 3 (Übersicht) überspringen → direkt Kasse, über dem Buchungsformular + Platzhalter Anmerkungsfeld „Wunschtag oder Uhrzeit…“ (Body-Ende, läuft nur auf /teppichreinigung-buchen/)

## Regeln
- Führend ist der Live-Stand auf der Webseite. Nach jeder Änderung dort hier neu sichern.
- Wiederherstellen: Datei im WordPress-Plugin-Editor bzw. im Elementor-Code-Editor einfügen, speichern, WP Fastest Cache leeren.
- Keine Zugangsdaten in diesen Ordner.
- Achtung: Das Repo ist öffentlich. Der Code enthält keine Geheimnisse, aber die Geschäftslogik ist einsehbar.
