# Bereich 2 – SEO und Messung

## Ziel
Mehr organische Anfragen außerhalb der Markensuche, vor allem lokal und zu Kosten-Suchbegriffen.

## Stand (08.12.2026) ✅
- 56–57 Ortsseiten `/teppichreinigung-<ort>/`, alle individuell (Frankfurt 3591, Wiesbaden 3592, Mainz 3593, Offenbach 3594, Darmstadt 3595, Rodgau 3752, Maintal 3753); Footer 84 „Einsatzgebiete“; areaServed in Schnipsel 1246.
- Ratgeber (Kat. 43): 4087 Wollteppich fusselt (8.12.), 3625 Urinflecken, 3626 Wie oft, 3627 Handwäsche vs. Maschine, 3703 Kosten, 3821 Hundehaare, 3823 Rotwein/Kaffee, 3825 Milben. Übersicht Seite 1451 „Wissenswertes“.
- Teppichart-Seiten: 3758 Orient, 3759 Berber, 3760 Shaggy, 3761 Wolle, 3762 Kinderteppich (verlinkt aus 1451 und 1467).
- FAQ-Seite 3686. Schema: Firma, FAQ, Artikel, Video.
- Technik: www → ohne www (301), /elementor-2704/ → /ueber-uns/ (301), drop-off-locations noindex.
- Titel ≤ 60, Beschreibungen ≤ 160 Zeichen auf 45+ Seiten.

## Messung ✅
- GA4-Schlüsselereignisse: „Buchung“ (page_location enthält order-received), form_submit. whatsapp_click (click + link_url enthält wa.me) angelegt; anruf_click per Elementor „Individueller Code“ (Test offen).
- Diese Ereignisse NICHT in Google Ads importieren (siehe DECISIONS).
- Daten: GA4 8.9.–6.12.: ~80 % der Sitzungen bezahlt, organisch 88. GSC: Impressionen steigen (7 Tage bis 6.12.: 33 → 100/Tag), Klicks fast nur Marke. Kelkheim Pos. 5,5, Hofheim 6–7, „kosten teppichreinigung“ 10,8.
- Exporte und SEO-Übergabe: Projektdateien `seo/`.

## Nächste Ratgeber-Themen
Selbst waschen vs. reinigen lassen, richtig lagern, Wasserschaden, Geruch, Winter/Streusalz, Kerzenwachs, Kaugummi, Kinderzimmer, Fußbodenheizung, Fransen, Schimmel.

## Werkzeuge
Skill „teppichfee-seo“ (Wochenbericht) · Skripte in `werkzeuge/`.

## Offene Aufgaben
Siehe `03_OPERATIONS/TASKS.md`, Bereich 2.

## Suchvolumen je Ort (Keyword-Planer, „teppichreinigung <ort>“, Ø/Monat, Gebot oben, 09.12.2026)
Frankfurt 880 / 4,49 € · Darmstadt 590 / 2,78 € · Wiesbaden 480 / 2,89 € · Mainz 480 / 2,89 € · Offenbach 320 / 3,31 € · Hanau 320 / 3,23 € · Bad Homburg 170 / 2,07 € · Bad Vilbel 170 / 3,31 € · Kronberg 170 / – · Bad Nauheim 110 / 1,38 € · Rüsselsheim 110 / 1,24 € · Friedberg 70 · Limburg 70 / 1,47 € · Weiterstadt 70 / – · Dreieich 40 · Neu-Isenburg, Oberursel, Rodgau, Friedrichsdorf, Usingen je 30 · Kelkheim, Hofheim, Bad Soden, Eschborn, Idstein, Taunusstein, Langen, Maintal, Dietzenbach, Hattersheim je 20 · Königstein, Bad Camberg, Eltville, Flörsheim, Hochheim, Mörfelden, Schwalbach, Diez je 10.

## Routen-Umsetzung 09.12.2026
- Nachbarorte-Block „Auch in der Nachbarschaft für Sie da“ jetzt auch auf den Hauptseiten Frankfurt, Darmstadt, Wiesbaden, Kelkheim, Hofheim, Bad Homburg, Bad Soden, Eschborn, Königstein (hatten vorher keine Städte-Links). Ergänzt: Langen (+Darmstadt, +Egelsbach), Dreieich (+Frankfurt), Mörfelden-Walldorf (+Weiterstadt), Kronberg (+Oberursel, +Kelkheim), Darmstadt/Weiterstadt (+Erzhausen). Backups: private Seiten 4091, 4096.
- Neue Seiten: /teppichreinigung-egelsbach/ (4092, PLZ 63329) und /teppichreinigung-erzhausen/ (4094, PLZ 64390), Vorlage Langen, beide Mindestbestellwert 80 € (minOrderZones im Buchungs-Plugin). Indexierung in GSC noch beantragen.
- Cem 09.12.: Darmstadt inkl. Wixhausen + Eberstadt wird angefahren; in Kronberg ist Teppich-Fee fast jeden Tag (steht so auf der Seite, Text + FAQ). Offen: Fotos/Aufträge für Bausteine D1, K1, K2; D2 (Di–Fr A5-Tour) wartet auf Cems Ja. Bausteine: /mnt/project-files/seo/textbausteine_darmstadt_kronberg.md

## Formular-Tracking 10.12.2026 ✅
- Buchungsformular (#tf-form) und Preisrechner (#preisrechner) haben kein `<form>`-Tag → GA4-Formularmessung greift nicht.
- Elementor „Individueller Code“ **Formular-Tracking** (Post 4100, Globale Seite, Body-Ende), Kopie in `/mnt/project-files/seo/formular-tracking-snippet.html`. Ereignisse: `buchung_start`, `buchung_schritt` (Parameter schritt), `buchung_absenden`, `preisrechner_genutzt`, `preisrechner_zur_buchung`, `startseite_zur_buchung` (11.12., Klick „Weiter zur Buchung“ im Rechner der Startseite; braucht Text „Weiter zur Buchung“ in #tf-form). Keine Eingabedaten.
- ⚠️ Ankunft in GA4 prüfen, dann ggf. als Schlüsselereignis markieren (nicht in Ads importieren).
- GA4 zählt nur Besucher mit Statistik-Einwilligung (Complianz).
- Indexierung (11.12.): GSC-Bericht Stand 7.12.: 66 indexiert, 31 nicht (21 drop-off noindex, 3 noindex, 3 Weiterleitungen, 2×404, türkische Seite). Bericht hinkt nach: Stichproben (Hanau, Dreieich, Kosten-Ratgeber, Wollteppich-Ratgeber, Shaggy, hali-yikama) sind inzwischen indexiert. Indexierung beantragt: Darmstadt, Maintal, /teppichreinigung-buchen/, Mühlheim. ⚠️ /order_status/bewertungsmail/ ist indexiert, sollte noindex.

## Nachschärfen 11.12.2026 (Cem Ja) ✅
- Orientteppich 3758: Einstieg „Orientteppich-Reinigung mit Abholservice“, Größen-Tabelle (16 €/m²), „Welche Orientteppiche reinigen wir?“ (Perser, Berber, Nepal, Kelim/Flachgewebe mit Farbtest, maschinell im Orient-Design meist Waschstraße, nicht Seide/antik), „Woran erkennen Sie einen handgeknüpften …“, „In Ihrer Nähe“ (11 Ortslinks), 3 FAQ + Schema. Links aufs Lexikon. Backup 4119.
- Hochflor/Shaggy 3760: H1 „… : Kosten und Ablauf“, Einstiegssatz „Hochflor-Teppich reinigen lassen – Kosten auf einen Blick“, Lexikon-Link. Slug bleibt. Backup 4120.
- Kronberg 3612: H1 + SEO-Titel „Kronberg im Taunus“ (häufigste GSC-Suche), erster Satz mit Suchbegriff, Block „Welche Teppiche wir in Kronberg reinigen“ (Links Teppichart-Seiten + Lexikon). Backup 4121.
- Taunusstein 3659: „Teppich Fee“ → „Teppich-Fee“, gleicher Teppicharten-Block. Backup 4122.
- Nachbarort-Links: Kronberg ← Kelkheim, Schwalbach; Taunusstein ← Niedernhausen, Eppstein. Backup 4125.
- /preise/ 327: Link auf Kosten-Ratgeber (/2026/12/02/was-kostet-teppichreinigung/) unter der Preistabelle. Backup 4126.
- Neue Seite /teppichreinigung-abholservice/ (4127, Cem Ja 11.12.): Ablauf, Preise, 18 Ortslinks, Teppicharten, 6 FAQ + Schema, SEO-Titel „Teppichreinigung mit Abholservice | Teppich-Fee“. Verlinkt von /preise/ („Abholung und Lieferung“, Backup 4128) und Ablauf-Seite 858 (Schritt 1, Backup 4129). Keine km-Angabe (Darmstadt liegt über 25 km).
- 12.12.2026 Rückruf-Leiste Startseite (Cem „Perfekt“ nach Vorschau): dunkelblaue Leiste unter dem Kostenrechner „Maße nicht zur Hand? Wir rufen Sie zurück und beraten Sie.“ + gelber Knopf „📞 Rückruf anfordern“ → Pop-up (Name, Telefon, PLZ, optional „Worum geht es?“, Einverständnis-Haken). Elementor-Snippet 4144 (Body-Ende, Code läuft nur auf /), Backend = Elementor-Pro-Formular tfrrf01 auf versteckter Seite 4143 /rueckruf-anfordern/ (noindex) → Mail an info@teppich-fee.de + Elementor → Übermittlungen. GA4: rueckruf_geoeffnet, rueckruf_angefordert. Elementor lehnt Leerzeichen in Telefonnummern ab → Snippet entfernt sie vor dem Senden. Code: website/snippets/4144.html. Rückbau: Snippet 4144 auf Entwurf.
- 12.12.2026 (Cem): Startseiten-Rechner Unsicher-Link heißt „Unsicher bei Maßen oder Reinigung?“; Box: Anrufen/WhatsApp zentriert + größer, dazu gelber Knopf „📞 Rückruf anfordern“ (öffnet Pop-up, Nachricht vorausgefüllt). Alles in Snippet 4144, nur .tf-compact. Backup localStorage tf_backup_snippet4144_1212a.
