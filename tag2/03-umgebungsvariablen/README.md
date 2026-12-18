# docker run: Umgebungsvariablen mit -e

Mit `-e NAME=wert` gibst du einem Container beim Start Einstellungen mit. So konfiguriert man Images, ohne sie zu verändern.

## Aufgabe 1: Variablen sichtbar machen

```bash
docker run --rm alpine:3.20 env
docker run --rm -e KURS=Docker -e ORT=Oldenburg alpine:3.20 env
```

Was hat sich in der Ausgabe verändert?

## Aufgabe 2: MariaDB ohne Einstellungen

```bash
docker run -d --name db1 mariadb:11.4
docker ps -a
docker logs db1
```

1. Läuft der Container?
2. Was sagt die Fehlermeldung in den Logs? Welche Variable fehlt?

## Aufgabe 3: Doku lesen

Öffne auf Docker Hub die Seite des offiziellen `mariadb`-Images und such den Abschnitt zu den Umgebungsvariablen. Notiere, wofür diese Variablen gut sind:

| Variable | Bedeutung |
|---|---|
| `MARIADB_ROOT_PASSWORD` | |
| `MARIADB_DATABASE` | |
| `MARIADB_USER` | |
| `MARIADB_PASSWORD` | |

## Aufgabe 4: MariaDB richtig starten

```bash
docker rm db1
docker run -d --name db2 \
  -e MARIADB_ROOT_PASSWORD=geheim \
  -e MARIADB_DATABASE=schule \
  mariadb:11.4
docker logs db2
```

1. Läuft der Container jetzt?
2. Such in den Logs die Zeile, die zeigt, dass die Datenbank bereit ist.
3. Das Passwort steht im Klartext im Befehl. Wo könnte das ein Problem sein? Tipp: `docker inspect db2` und dort nach „Env“ suchen.

## Aufgabe 5: Noch ein Image mit Einstellungen

Such auf Docker Hub das offizielle Image `postgres`. Starte einen Postgres-Container mit Passwort und einer Datenbank namens `ausbildung`. Prüfe mit `docker logs`, ob er läuft.

## Aufräumen

```bash
docker rm -f db2
```

Lösche auch deinen Postgres-Container.
