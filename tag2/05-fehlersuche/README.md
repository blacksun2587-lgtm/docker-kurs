# Fehlersuche: Was stimmt hier nicht?

Jeder Fall enthält einen Fehler, wie er im Alltag oft vorkommt. Führ den Befehl aus, finde die Ursache und schreib den korrigierten Befehl auf.

Hilfreiche Befehle: `docker ps -a`, `docker logs <name>`, `docker port <name>`, `docker inspect <name>`.

Räum nach jedem Fall mit `docker rm -f <name>` auf.

## Fall 1

```bash
docker run -d --name seite1 -p 8080:80 nginx:1.27
docker run -d --name seite2 -p 8080:80 nginx:1.27
```

Der zweite Container startet nicht.

## Fall 2

```bash
docker run -d --name falsch -p 80:8080 nginx:1.27
curl http://localhost:8080
```

Der Container läuft, die Seite ist trotzdem nicht erreichbar.

## Fall 3

```bash
docker run -d --name datenbank mariadb:11.4
```

`docker ps` zeigt den Container nicht an.

## Fall 4

```bash
docker run -d --name alt nginx:1.99
```

Das Image wird nicht gefunden.

## Fall 5

```bash
cd tag2/04-volumes
docker run -d --name meineseite -p 8081:80 -v html:/usr/share/nginx/html nginx:1.27
```

Statt der eigenen Seite erscheint die Standardseite von nginx. Tipp: `docker volume ls`.

## Fall 6

```bash
docker run --name rechner alpine:3.20 sh
```

Der Container beendet sich sofort, statt eine Shell zu öffnen.

## Fall 7

```bash
docker run -d --name web -p 8080:80 nginx:1.27
docker run -d --name web -p 8085:80 nginx:1.27
```

Der zweite Webserver soll auf Port 8085 laufen, startet aber nicht.
