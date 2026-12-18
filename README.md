# Docker-Kurs (Modul M3.5 Container)

In diesem Repo liegen alle Übungen für die drei Kurstage. Du arbeitest in GitHub Codespaces. Dort ist Docker schon installiert, auf deinem Rechner brauchst du nur einen Browser.

## Einrichten (einmalig)

1. Melde dich bei GitHub an.
2. Klicke oben rechts auf „Use this template“ und dann auf „Create a new repository“. Name übernehmen, „Create repository“ klicken.
3. In deinem neuen Repo: grüner Button „Code“, Reiter „Codespaces“, „Create codespace on main“.
4. Der erste Start dauert ein bis zwei Minuten. Danach siehst du VS Code im Browser.
5. Teste im Terminal unten:

   ```bash
   docker version
   ```

Wenn eine Ausgabe mit „Client“ und „Server“ erscheint, bist du startklar.

## Codespace wiederfinden

Unter https://github.com/codespaces findest du deinen Codespace. Öffne immer denselben und lege keinen zweiten an. Deine Dateien, Images und Volumes bleiben darin erhalten.

Wenn du Pause machst, schließ einfach den Tab. Nach 30 Minuten ohne Aktivität stoppt der Codespace von selbst.

## Webseiten aus Containern öffnen

Startest du einen Container mit `-p 8080:80`, erscheint unten rechts ein Hinweis mit „Open in Browser“. Alternativ öffnest du unten im Panel den Reiter „Ports“ und klickst beim passenden Port auf das Globus-Symbol.

Taucht ein Port nicht auf, klick im Reiter „Ports“ auf „Add Port“ und trag die Nummer ein.

Zum schnellen Testen ohne Browser:

```bash
curl http://localhost:8080
```

## Inhalt

| Tag | Ordner | Thema |
|---|---|---|
| Montag | `tag1/` | Was ist Docker, Docker Hub, Tags und Versionen, erster Test |
| Dienstag | `tag2/01-run-grundlagen/` | `docker run` mit `-d`, `-it`, `--rm`, `--name`, Logs |
| | `tag2/02-ports/` | Ports mit `-p` |
| | `tag2/03-umgebungsvariablen/` | Umgebungsvariablen mit `-e` |
| | `tag2/04-volumes/` | Daten speichern mit `-v` |
| | `tag2/05-fehlersuche/` | Kaputte Befehle reparieren |
| Mittwoch | `tag3/01-exec/` | In laufende Container schauen mit `docker exec` |
| | `tag3/02-wordpress-run/` | WordPress mit MariaDB per `docker run` |
| | `tag3/03-compose/` | Derselbe Aufbau mit `docker compose` |
| | `tag3/04-stack-veraendern/` | Den WordPress-Stack ändern und reparieren |
| | `tag3/05-ausblick-dockerfile/` | Eigene Images bauen (Ausblick) |

## Spickzettel

| Befehl | Wirkung |
|---|---|
| `docker run -d --name web -p 8080:80 nginx:1.27` | Container im Hintergrund starten, Port 8080 auf Port 80 weiterleiten |
| `docker ps` / `docker ps -a` | Laufende / alle Container anzeigen |
| `docker logs web` / `docker logs -f web` | Ausgaben anzeigen / live mitlesen (Abbruch mit Strg+C) |
| `docker exec -it web sh` | Shell im laufenden Container öffnen (verlassen mit `exit`) |
| `docker stop web` / `docker start web` | Container anhalten / wieder starten |
| `docker rm -f web` | Container stoppen und löschen |
| `docker images` | Lokale Images anzeigen |
| `docker pull nginx:1.27` | Image herunterladen |
| `docker volume ls` | Volumes anzeigen |
| `docker network ls` | Netzwerke anzeigen |
| `docker compose up -d` | Alle Dienste aus `compose.yaml` starten |
| `docker compose down` | Alle Dienste stoppen und entfernen |

## Nach dem Kurs

Lösche deinen Codespace unter https://github.com/codespaces („…“ und dann „Delete“). Dein Repo kannst du behalten.
