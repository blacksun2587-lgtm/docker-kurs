# Derselbe Aufbau mit docker compose

Gerade eben hast du WordPress mit vielen langen `docker run`-Befehlen gestartet. Docker Compose beschreibt denselben Aufbau in einer Datei.

## Schritt 1: Alten Stack stoppen

Der Stack aus der vorigen Aufgabe belegt Port 8080. Stopp ihn zuerst:

```bash
docker rm -f wordpress db
```

## Schritt 2: Vergleichen

Öffne `compose.yaml` in diesem Ordner und leg sie neben die Befehle aus `02-wordpress-run`. Fülle die Tabelle:

| docker run | compose.yaml |
|---|---|
| `--name db` | |
| `-e MARIADB_DATABASE=wordpress` | |
| `-p 8080:80` | |
| `-v wp-db-daten:/var/lib/mysql` | |
| `--network wp-netz` | |
| `mariadb:11.4` am Ende | |

Für das Netzwerk steht in der Datei nichts. Was macht Compose stattdessen?

Hinweis zu `$$` in der Datei: Compose würde ein einzelnes `$` als eigene Variable lesen. `$$` schreibt ein echtes Dollarzeichen.

## Schritt 3: Starten

```bash
cd tag3/03-compose
docker compose up -d
docker compose ps
docker compose logs -f
```

Beende das Mitlesen mit Strg+C. Öffne Port 8080 und installiere WordPress.

Ist dein Beitrag aus der vorigen Aufgabe zu sehen? Prüfe mit `docker volume ls`, wie die Volumes jetzt heißen.

## Schritt 4: Weitere Befehle

Probiere aus und notiere, was passiert:

```bash
docker compose stop
docker compose start
docker compose restart wordpress
docker compose exec db mariadb -uwpuser -pwpgeheim wordpress -e "SHOW TABLES;"
docker compose down
docker compose up -d
```

1. Ist WordPress nach `down` und `up` noch installiert?
2. Was ist der Unterschied zwischen `stop` und `down`?

## Schritt 5: Bewerten

Schreib zwei Vorteile von Compose gegenüber vielen `docker run`-Befehlen auf.
