# Den WordPress-Stack verändern

Du arbeitest mit der `compose.yaml` aus `03-compose`. Mach vorher eine Sicherheitskopie:

```bash
cd tag3/03-compose
cp compose.yaml compose.original.yaml
```

Nach jeder Änderung übernimmst du sie mit:

```bash
docker compose up -d
```

Compose erkennt selbst, welche Container neu erstellt werden müssen.

Schreib bei jeder Aufgabe zusätzlich auf, wie der passende `docker run`-Befehl aussähe.

## Aufgabe 1: Port ändern

WordPress soll auf Port 8085 statt 8080 erreichbar sein.

1. Was musst du ändern?
2. Welcher Container wird neu erstellt, welcher nicht? (Ausgabe von `docker compose up -d` lesen)

## Aufgabe 2: Passwort nur auf einer Seite ändern

Ändere `MARIADB_PASSWORD` auf `neuesgeheim`, `WORDPRESS_DB_PASSWORD` aber nicht.

1. Funktioniert WordPress noch?
2. Ändere jetzt auch `WORDPRESS_DB_PASSWORD`. Funktioniert es dann?
3. Lies in der Doku des mariadb-Images nach, wann die Variablen `MARIADB_*` ausgewertet werden. Erklärt das dein Ergebnis?
4. Stell beide Passwörter wieder auf `wpgeheim`.

## Aufgabe 3: Version wechseln

Ändere das WordPress-Image von `wordpress:6.7-apache` auf `wordpress:6.8-apache`.

1. Wird der Container neu erstellt?
2. Melde dich im WordPress-Dashboard an. Welche Version zeigt es an (unten rechts oder unter „Aktualisierungen“)?
3. Erkläre das Ergebnis. Tipp: Wo liegen die WordPress-Dateien?

## Aufgabe 4: down und down -v

```bash
docker compose down
docker compose up -d
```

Sind deine Beiträge noch da?

```bash
docker compose down -v
docker compose up -d
```

Und jetzt? Was macht `-v` bei `down`? Wann wäre das im Betrieb gefährlich?

## Aufgabe 5: Adminer ergänzen

Adminer ist eine Weboberfläche für Datenbanken. Ergänze in `compose.yaml` einen dritten Dienst:

- Name `adminer`
- Image `adminer:4`
- Port 8081 auf dem Host, 8080 im Container

Melde dich in Adminer mit den Zugangsdaten der Datenbank an. Als Server trägst du `db` ein.

1. Findest du die Tabelle `wp_posts` und deine Beiträge?
2. Vergleiche mit `docker compose exec db mariadb ...`: Siehst du dieselben Daten?

## Aufgabe 6: Kaputte Datei reparieren

Im Ordner `kaputt/` liegt eine `compose.yaml` mit mehreren Fehlern. Stopp zuerst deinen Stack:

```bash
cd tag3/03-compose
docker compose down
cd ../04-stack-veraendern/kaputt
docker compose up -d
```

Repariere die Datei Fehler für Fehler, bis WordPress und Adminer laufen. Notiere jeden Fehler mit Ursache und Lösung. Tipp: `docker compose config` prüft die Datei, ohne etwas zu starten.
