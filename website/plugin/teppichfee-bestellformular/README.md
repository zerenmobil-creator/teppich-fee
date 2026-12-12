# Teppichfee Bestellformular

Ein WordPress/WooCommerce-Plugin, mit dem Kundinnen und Kunden ihre Teppichreinigung
in einem benutzerfreundlichen 3-Schritt-Formular bestellen können.

## Funktionen

- **Zwei Reinigungsarten** mit eigenem m²-Preis und Infotext:
  - Vollautomatische Reinigung (Standard 8 €/m²)
  - Handwäsche (Standard 16 €/m²)
- **„Unsicher?"-Beratung**: Dritte Option mit Telefon- und WhatsApp-Button
- **Reinigungsart pro Teppich** frei wählbar
- **Live-Preisberechnung** aus Breite × Länge (cm → m²)
- **Maß-Grenzen**: Breite 60–300 cm, Länge 90–500 cm (im Admin einstellbar)
- **Foto-Upload** für Verschmutzungen (pro Teppich, mehrere Fotos)
- **„Weiteren Teppich hinzufügen"** – beliebig viele Teppiche pro Bestellung
- **WhatsApp-Hinweis** oben im Formular für Direktbestellung
- **Abhol- und optionale Lieferadresse**
- **PLZ-Prüfung**: Nur erlaubte Postleitzahlen können bestellen (Weiter-Button
  bleibt sonst gesperrt). Die 195 PLZ des Abhol-/Liefergebiets sind vorausgefüllt.
- **PLZ-Referenz im Backend**: Zu jeder Abhol-PLZ wird der Ort (und die Entfernung
  ab dem alten Standort Fechenheim, nur zur Info – **nicht** preisrelevant) angezeigt
- **Mindestbestellwert** (Standard 30 €): Liegt der Preis darunter, muss der Kunde
  den Fehlbetrag ausdrücklich übernehmen, um fortzufahren
- **WooCommerce-Anbindung**: Ein Produkt „Teppichreinigung" wird mit allen
  Teppich-Metadaten in den Warenkorb gelegt → Weiterleitung zur Kasse → Bestellung
- Alle Teppichdaten, Fotos und Adressen erscheinen in der Bestellung im Admin und
  in den Bestell-E-Mails
- **Admin-Einstellungsseite** für Preise, Infotexte, PLZ-Liste, Mindestbestellwert
  und Foto-Limits

## Installation

1. Den Ordner `teppichfee-bestellformular` in `wp-content/plugins/` hochladen
   (oder als ZIP über *Plugins → Installieren → Plugin hochladen*).
2. Plugin aktivieren. **WooCommerce muss installiert und aktiv sein.**
3. Beim Aktivieren wird automatisch:
   - ein verstecktes Produkt „Teppichreinigung" angelegt,
   - die Standardkonfiguration gesetzt.

## Konfiguration

Unter **Teppichfee** (im WordPress-Menü) einstellbar:

| Einstellung | Beschreibung |
|---|---|
| Preise | m²-Preise für beide Reinigungsarten |
| Mindestbestellwert | Standard 30 € |
| Infotexte | Text, der bei Auswahl der jeweiligen Reinigungsart erscheint |
| Einleitungstext | Text oben im Formular |
| Erlaubte PLZ | Eine PLZ oder ein Bereich pro Zeile, z. B. `70173` oder `70000-71999`. Mehrere Werte auch komma-getrennt. **Leer = keine Einschränkung** |
| Hinweis bei fremder PLZ | Text, wenn die PLZ außerhalb des Gebiets liegt |
| Foto-Limits | Maximale Anzahl und Dateigröße pro Foto |

## Einbindung

Den Shortcode auf einer beliebigen Seite einfügen:

```
[teppichfee_formular]
```

## Ablauf für den Kunden

1. **Teppiche** – Reinigungsart wählen, Maße angeben, optional Fotos hochladen,
   weitere Teppiche hinzufügen.
2. **Adresse** – Abholadresse (mit PLZ-Prüfung), optional abweichende Lieferadresse.
3. **Übersicht** – Alle Teppiche + Gesamtpreis; ggf. Mindestbestellwert bestätigen;
   „Zahlungspflichtig zur Kasse".

Danach landet der Kunde auf der WooCommerce-Kasse. Die Abholadresse wird dort
vorbefüllt (klassische Shortcode-Kasse, siehe Hinweis unten).

## Sicherheit

- Alle AJAX-Anfragen sind mit einem Nonce geschützt.
- **Der Preis wird immer serverseitig neu berechnet** – der im Browser angezeigte
  Preis dient nur der Anzeige.
- Uploads werden auf Bildtypen und Dateigröße geprüft.
- Die PLZ-Beschränkung und der Mindestbestellwert werden serverseitig erzwungen.

## Hinweise

- **Block-Checkout:** Die automatische Vorbefüllung der Kasse funktioniert mit der
  klassischen Shortcode-Kasse (`[woocommerce_checkout]`). Beim neuen Block-Checkout
  wird die Bestellung ebenfalls korrekt verarbeitet, die Felder werden dort aber
  nicht automatisch vorbefüllt.
- Das Produkt „Teppichreinigung" ist im Katalog versteckt und wird nur über das
  Formular verwendet.
- HPOS (High-Performance Order Storage) von WooCommerce wird unterstützt.

## Dateien

```
teppichfee-bestellformular/
├── teppichfee-bestellformular.php   Haupt-Plugindatei
├── uninstall.php                    Aufräumen bei Deinstallation
├── includes/
│   ├── functions.php                Preis, PLZ, Formatierung
│   ├── class-tf-settings.php        Admin-Einstellungen
│   ├── class-tf-form.php            Shortcode & Assets
│   ├── class-tf-ajax.php            Upload, PLZ-Check, Warenkorb
│   └── class-tf-woocommerce.php     Produkt, Preis, Bestell-Metadaten
├── templates/
│   └── form.php                     Formular-Markup
└── assets/
    ├── css/teppichfee.css
    └── js/teppichfee.js
```
