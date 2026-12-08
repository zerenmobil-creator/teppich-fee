# TOOLS – Systeme und Zugangsstand
Keine Zugangsdaten in diese Datei. Stand der Zugänge je Dienst: OK / Blocker / ungeprüft.

| Dienst | Wofür | Stand |
|---|---|---|
| WordPress REST (teppich-fee.de) | Seiten, Ratgeber, Elementor, SEOPress | ⚠️ Cloud-Standardumgebung: curl gesperrt (Proxy 403), WebFetch nur lesend. Schreiben nur in einer Umgebung mit Netzwerkfreigabe + Anwendungspasswort |
| Metricool (Konnektor) | FB + IG planen | ungeprüft (Startprompt) |
| Google Analytics 4 | Messung | info@teppich-fee.de ist Admin ✅; altes Inhaberkonto ohne Mailzugriff ⚠️ |
| Google Search Console | SEO-Daten | Exporte von Cem; info@teppich-fee.de als Inhaber noch offen ⚠️ |
| Adspirer (Konnektor) | Google-Ads-/GSC-Abfragen | GSC-Kontingent bis 05.01.2027 aufgebraucht ⚠️ |
| Google Ads | SEA | nur lesend/auswerten, Cem ändert ✅ |
| Claude Sheet „Auftragsliste“ | Bereich 6 | siehe `06_BEREICHE/6_AUFTRAGSLISTE.md` |
| Artlist (KI-Bild/Video) | Social-Medien | Guthaben leer ⚠️ |
| Playwright | Screenshots, Live-Prüfung | in der Cloud vorhanden; `PYTHONPATH=werkzeuge/pwshim` |

## Technik-Eigenheiten teppich-fee.de ✅
- WordPress, Elementor Pro (Hello-Theme), SEOPress, WP Fastest Cache, WooCommerce (Mollie), Trustindex, Complianz, eigenes Buchungs-Plugin.
- REST: `/wp-json/wp/v2/…`; Ratgeber = Kategorie 43. SEOPress-Robots: `/seopress/v1/posts/{id}/meta-robot-settings`.
- Footer 84 (Einsatzgebiete, Handy-Leiste 7fb4a01) + Footer 560 (Buchungsseite, 7fb4a02) immer beide ändern.
- Header 787: Bewertungs-Badge fest eingetragen. LocalBusiness-Schema: Schnipsel 1246.
- noindex: Warenkorb, Kasse, Mein Konto, /shop/, Produkte 2834 + 133, Seite 1411, drop-off-locations.
