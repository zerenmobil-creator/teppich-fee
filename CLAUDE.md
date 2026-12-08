# Teppich-Fee – Einstieg für Claude

Die führende Wissensbasis ist `_agent/`. Diese zwei Dateien werden bei jedem Sitzungsstart geladen:

@_agent/AGENT.md
@_agent/INDEX.md

## Neuer Arbeitsblock in der Cloud
Prüfe bei neuen Aufträgen einmal den aktuellen Stand von `main` auf GitHub. Ist dein Checkout älter, lies Rolle, Index und benötigte Notizen vom geprüften Stand. Klappt der Abruf nicht, kennzeichne den Stand als nicht aktualisiert.

## Nur für Claude
- Weitere Dateien aus `_agent/` nur lesen, wenn INDEX.md sie für die Aufgabe nennt.
- Zugänge liegen als Netzwerk-Secrets der Cloud-Umgebung (siehe `_agent/05_PRODUCTION/REPOSITORIES.md`). Neue Zugänge nur über das sichere Formular anfragen, nie im Chat.
- Commits mit Co-Authored-By-Zeile.
- Wissen nur in `_agent/` ändern, nicht in dieser Datei.
