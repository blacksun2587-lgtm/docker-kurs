# docker run: Daten speichern mit -v

Alles, was ein Container schreibt, verschwindet beim Löschen des Containers. Mit Volumes bleiben Daten erhalten.

## Aufgabe 1: Der Container vergisst alles

```bash
docker run --name notizen alpine:3.20 sh -c "echo 'Wichtige Notiz' > /notiz.txt"
docker rm notizen
docker run --rm alpine:3.20 cat /notiz.txt
```

Wo ist die Notiz geblieben?

**Antwort:**

Die Notiz wurde im Dateisystem des ersten Containers gespeichert.
Durch das Löschen des Containers wurde auch die Notiz gelöscht.
Der neue Container besitzt ein eigenes Dateisystem und kann deshalb nicht auf die Notiz zugreifen.

## Aufgabe 2: Named Volume

```bash
docker volume create meine-daten
docker run --rm -v meine-daten:/daten alpine:3.20 sh -c "echo 'Wichtige Notiz' > /daten/notiz.txt"
docker run --rm -v meine-daten:/daten alpine:3.20 cat /daten/notiz.txt
```

1. Ist die Notiz diesmal noch da, obwohl beide Container gelöscht wurden?

**Antwort:**

Ja, die Notiz ist noch vorhanden, da sie in einem Named Volume gespeichert wurde.
Das Volume existiert unabhängig vom Container und bleibt nach dessen Löschung erhalten.

2. Was bedeuten die beiden Teile von `meine-daten:/daten`?

**Antwort:**

- `meine-daten` = Name des von Docker verwalteten Volumes.
- `:` = Trennzeichen zwischen Quelle und Ziel.
- `/daten` = Verzeichnis innerhalb des Containers, in das das Volume eingebunden wird.

3. Schau dir das Volume an:

   ```bash
   docker volume ls
   docker volume inspect meine-daten
   ```

   Wo liegt es auf dem Host?

**Antwort:**

Standardmäßig liegt das Volume unter Linux in folgendem Verzeichnis:

```bash
/var/lib/docker/volumes/meine-daten/_data
```

Der genaue Speicherort wird bei `docker volume inspect meine-daten` unter dem Eintrag `Mountpoint` angezeigt.

4. Häng dasselbe Volume an einen dritten Container und füge eine zweite Zeile an die Notiz an. Lies das Ergebnis mit einem vierten Container.

**Antwort:**

Dritter Container – zweite Zeile hinzufügen:

```bash
docker run --rm -v meine-daten:/daten alpine:3.20 sh -c "echo 'Zweite wichtige Notiz' >> /daten/notiz.txt"
```

Vierter Container – Inhalt auslesen:

```bash
docker run --rm -v meine-daten:/daten alpine:3.20 cat /daten/notiz.txt
```

Ausgabe:

```text
Wichtige Notiz
Zweite wichtige Notiz
```

- `>` = Datei erstellen oder vorhandenen Inhalt überschreiben.
- `>>` = Inhalt an eine bestehende Datei anhängen, ohne den bisherigen Inhalt zu überschreiben.

## Aufgabe 3: Bind-Mount

Ein Bind-Mount bindet einen Ordner vom Host direkt in den Container ein. In diesem Ordner liegt `html/index.html`.

```bash
cd tag2/04-volumes
docker run -d --name eigene-seite -p 8080:80 \
  -v "$(pwd)/html:/usr/share/nginx/html" \
  nginx:1.27
```

1. Öffne Port 8080 im Browser. Welche Seite siehst du?

**Antwort:**

Es wird die eigene Webseite aus der Datei `html/index.html` angezeigt.
Durch den Bind-Mount wird das Standardverzeichnis von nginx mit dem lokalen HTML-Ordner überlagert.

2. Ändere `html/index.html` im Editor, speichere und lade die Seite neu.

**Antwort:**

Die Änderungen werden nach dem Neuladen der Webseite direkt angezeigt.
Ein Neustart des Containers ist nicht erforderlich, da der lokale Ordner direkt in den Container eingebunden ist.

3. Leg im Editor eine zweite Datei `html/team.html` an und ruf sie im Browser auf (`/team.html` an die Adresse anhängen).

**Antwort:**

Die Datei `team.html` wird im HTML-Ordner erstellt und kann direkt über den Browser aufgerufen werden.

Beispielinhalt:

```html
<!DOCTYPE html>
<html>
<head>
    <title>Unser Team</title>
</head>
<body>
    <h1>Willkommen auf unserer Teamseite</h1>
    <p>Hier stellt sich unser Team vor.</p>
</body>
</html>
```

Aufruf bei lokaler Ausführung:

```text
http://localhost:8080/team.html
```

## Aufgabe 4: Nur lesen

```bash
docker rm -f eigene-seite
docker run -d --name eigene-seite -p 8080:80 \
  -v "$(pwd)/html:/usr/share/nginx/html:ro" \
  nginx:1.27
docker exec eigene-seite touch /usr/share/nginx/html/test.txt
```

Der letzte Befehl versucht, im laufenden Container eine Datei anzulegen. `docker exec` lernst du morgen genauer kennen.

Was bedeutet `:ro`? Warum ist das bei einem Webserver sinnvoll?

**Antwort:**

`:ro` bedeutet Read Only (schreibgeschützt).

Der Container darf die eingebundenen Dateien lesen, aber nicht verändern, erstellen oder löschen.

Der Befehl `touch` schlägt deshalb mit folgender Fehlermeldung fehl:

```text
touch: cannot touch '/usr/share/nginx/html/test.txt': Read-only file system
```

Vorteile bei einem Webserver:

- Schutz vor ungewollten Veränderungen.
- Schutz vor Manipulation der Webseite durch einen kompromittierten Container.
- Verhinderung versehentlicher Löschungen durch den Container.
- Erhöhung der IT-Sicherheit durch Einschränkung der Zugriffsrechte.
- Umsetzung des Least-Privilege-Prinzips (Prinzip der minimalen Rechte).

Die Dateien können weiterhin auf dem Host bearbeitet werden.

## Aufgabe 5: Vergleich

| | Named Volume | Bind-Mount |
|---|---|---|
| Wer legt den Speicherort fest? | Docker | Der Benutzer |
| Wie sieht der Teil vor dem Doppelpunkt aus? | Name des Volumes, z. B. `meine-daten` | Verzeichnispfad auf dem Host, z. B. `$(pwd)/html` |
| Typischer Einsatz | Datenbanken und dauerhaft gespeicherte Anwendungsdaten | Webseiten, Konfigurationsdateien und Entwicklungsumgebungen |

## Aufräumen

```bash
docker rm -f eigene-seite
docker volume rm meine-daten
```
