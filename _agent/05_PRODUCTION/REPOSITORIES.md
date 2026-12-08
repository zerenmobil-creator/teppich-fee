# REPOSITORIES – Repo, Branches, Umgebung

- **Repo:** `zerenmobil-creator/teppich-fee` ⚠️ laut GitHub noch öffentlich (geprüft 08.12.2026 12:31 UTC), soll privat werden (TASKS Nr. 1).
- **Hauptbranch:** `main`. Push auf `main` erlaubt (siehe `APPROVALS.md`). Wo die Umgebung nur einen Arbeitsbranch zulässt: Branch pushen und in `main` übernehmen.
- **Cloud-Umgebung:** ⚠️ eigene Umgebung „Teppich-Fee“ geplant (nur teppich-fee.de freigeben, WP-Anwendungspasswort als Netzwerk-Secret für den Host). Bis dahin: teppich-fee.de aus der Standardumgebung nur lesend per WebFetch.
- **Inhalt außerhalb von `_agent/`:**
  - `UEBERGABE.md` – Stand 07.12.2026 (wird nach und nach in `06_BEREICHE/` überführt; danach nach `99_ARCHIVE/`)
  - `.claude/skills/teppichfee/SKILL.md` – alte Arbeitsanleitung (/teppichfee)
  - `werkzeuge/` – Skripte (von dort starten): `rat/milben.py` Ratgeber-Vorlage (`python3 rat/X.py [id]`, ohne id neuer Entwurf), `rat/shot_m.py` Screenshots, `ort_build2.py` + `ort2/towns.py` Ortsseiten, `pwshim/` Playwright-Shim.
  - `logos/` Original-Logos · `fertig/posts`, `fertig/reels` fertige Medien (große Rohvideos nicht ins Repo).
- **Projektdateien (außerhalb des Repos):** Übergaben und Datenexporte im Claude-Projekt unter `google-ads/` und `seo/`.
