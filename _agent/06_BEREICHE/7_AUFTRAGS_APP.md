# Bereich 7 – Schnittstelle zur Auftrags-App

## Ziel
Aufträge (online und manuell) an die Auftrags-App übergeben, die sie weiterverarbeitet. ✅ (Cem, 07.12.2026)

## Stand
- ✅ Eigene App von Cem, mit Claude programmiert, läuft auf dem All-Inkl-Server mit eigener Datenbank (Cem, 08.12.2026).
- ⚠️ Noch offen: Zugriffsweg (API oder direkt DB), welche Daten, in welche Richtung, wie oft. Zugangsdaten nur als Secret, nie im Repo.
- Feste Regel: Daten von Teppich-Fee und anderen Geschäften bleiben in der App strikt getrennt.

## Mögliche Quellen
- WooCommerce-Bestellungen (Online-Buchung)
- Manuelle Auftragsliste (Bereich 6)

## Offene Fragen an Cem
- Gibt es eine API oder einen Import (CSV), oder nur die Datenbank? Wo liegt der Quellcode?
- Welche Felder braucht die App?
