---
name: teppichfee
description: Arbeitsanleitung für Teppich-Fee (teppich-fee.de, Metricool, Bilder). Nur laden, wenn Cem /teppichfee sagt.
disable-model-invocation: true
---

# Teppich-Fee

Nur Webseite teppich-fee.de, Metricool, Bilder. CARE-LAB-App ist ein anderes Projekt: nie erwähnen.

## Arbeitsweise
- Deutsch, kurz. Spracheingaben erst zusammenfassen, auf „Ja“ warten.
- Sichtbare Änderungen: erst Handy-Screenshots, dann live (Ausnahme Ortsseiten). Nur sinnvolle Korrekturen, keine Kosmetik.
- Nach größeren Blöcken kurz an /compact erinnern.
- Nie Passwörter/Schlüssel abfragen oder speichern. Keine echten Kundendaten in Dateien.

## Inhalt (fest)
- Vollautomatisch 8 €/m², Handwäsche (Orient, Berber, handgeknüpft) 16 €/m², inkl. MwSt.
- Nicht: Seide, antik, Jute/Kokos/Sisal. Beschädigt nur „auf eigene Gefahr“.
- Mindestbestellwert 50 €, Plugin-Zone 80 € (kein 70 €). Nie „wie neu“. Nichts erfinden.
- NAP: Teppich-Fee Teppichreinigung · Großer Haingraben 9, 65779 Kelkheim (Taunus) · 0172 517 22 53 (auch WhatsApp) · info@teppich-fee.de
- Buchung: /teppichreinigung-buchen/

## Technik
- WordPress-REST über Proxy (ohne Login): /wp-json/wp/v2/… ; Ratgeber = Kategorie 43.
- SEOPress-Metas im Post-`meta`; Teilbild Medien-ID 3634 je Seite setzen. Robots: /seopress/v1/posts/{id}/meta-robot-settings.
- WP Fastest Cache: Speichern über wp/v2 leert ihn; sonst Cem „Alle Cache löschen“.
- Footer 84 (Einsatzgebiete, Handy-Leiste 7fb4a01) + Footer 560 (Buchungsseite, 7fb4a02) immer beide ändern. Header 787: Bewertungs-Badge fest eingetragen. LocalBusiness-Schema: Schnipsel 1246.
- Metricool: Marke 8251057, Europe/Berlin, FB+IG um 18:00, Text endet mit „(Auf Instagram: Link in der Bio)“.
- Täglicher Ratgeber: geplante Aufgabe trig_01T4NpvrYJwuisveJo68B7G8 (Mo–Fr 9:47), veröffentlichen erst nach „Ja“.
- Skripte in `werkzeuge/` (von dort starten): `rat/milben.py` = Ratgeber-Vorlage (`python3 rat/X.py [id]`, ohne id neuer Entwurf), `rat/shot_m.py` Screenshots, `ort_build2.py` + `ort2/towns.py` Ortsseiten. Playwright: PYTHONPATH=werkzeuge/pwshim.
- Stand und offene Punkte: `UEBERGABE.md` (nur bei Bedarf lesen).
