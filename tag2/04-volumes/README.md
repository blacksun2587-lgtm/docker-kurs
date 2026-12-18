# docker run: Daten speichern mit -v

Alles, was ein Container schreibt, verschwindet beim Löschen des Containers. Mit Volumes bleiben Daten erhalten.

## Aufgabe 1: Der Container vergisst alles

```bash
docker run --name notizen alpine:3.20 sh -c "echo 'Wichtige Notiz' > /notiz.txt"
docker rm notizen
docker run --rm alpine:3.20 cat /notiz.txt
```

Wo ist die Notiz geblieben?

## Aufgabe 2: Named Volume

```bash
docker volume create meine-daten
docker run --rm -v meine-daten:/daten alpine:3.20 sh -c "echo 'Wichtige Notiz' > /daten/notiz.txt"
docker run --rm -v meine-daten:/daten alpine:3.20 cat /daten/notiz.txt
```

1. Ist die Notiz diesmal noch da, obwohl beide Container gelöscht wurden?
2. Was bedeuten die beiden Teile von `meine-daten:/daten`?
3. Schau dir das Volume an:

   ```bash
   docker volume ls
   docker volume inspect meine-daten
   ```

   Wo liegt es auf dem Host?

4. Häng dasselbe Volume an einen dritten Container und füge eine zweite Zeile an die Notiz an. Lies das Ergebnis mit einem vierten Container.

## Aufgabe 3: Bind-Mount

Ein Bind-Mount bindet einen Ordner vom Host direkt in den Container ein. In diesem Ordner liegt `html/index.html`.

```bash
cd tag2/04-volumes
docker run -d --name eigene-seite -p 8080:80 \
  -v "$(pwd)/html:/usr/share/nginx/html" \
  nginx:1.27
```

1. Öffne Port 8080 im Browser. Welche Seite siehst du?
2. Ändere `html/index.html` im Editor, speichere und lade die Seite neu.
3. Leg im Editor eine zweite Datei `html/team.html` an und ruf sie im Browser auf (`/team.html` an die Adresse anhängen).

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

## Aufgabe 5: Vergleich

| | Named Volume | Bind-Mount |
|---|---|---|
| Wer legt den Speicherort fest? | | |
| Wie sieht der Teil vor dem Doppelpunkt aus? | | |
| Typischer Einsatz | | |

## Aufräumen

```bash
docker rm -f eigene-seite
docker volume rm meine-daten
```
