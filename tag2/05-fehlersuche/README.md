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

**Antwort:**

Der Host-Port 8080 ist bereits durch den ersten Container belegt. Der zweite Container benötigt einen anderen Host-Port.

```bash
docker rm -f seite2
docker run -d --name seite2 -p 8081:80 nginx:1.27
```

## Fall 2

```bash
docker run -d --name falsch -p 80:8080 nginx:1.27
curl http://localhost:8080
```

Der Container läuft, die Seite ist trotzdem nicht erreichbar.

**Antwort:**

Host-Port und Container-Port wurden vertauscht. nginx lauscht standardmäßig auf Port 80 im Container. Der Host-Port muss 8080 sein.

```bash
docker rm -f falsch
docker run -d --name falsch -p 8080:80 nginx:1.27
curl http://localhost:8080
```

## Fall 3

```bash
docker run -d --name datenbank mariadb:11.4
```

`docker ps` zeigt den Container nicht an.

**Antwort:**

MariaDB benötigt bei der ersten Einrichtung eine Angabe zum Root-Passwort. Da diese fehlt, beendet sich der Container sofort. Mit `docker logs datenbank` kann die Fehlermeldung angezeigt werden.

```bash
docker rm -f datenbank
docker run -d --name datenbank -e MARIADB_ROOT_PASSWORD=Testpasswort123 mariadb:11.4
```

## Fall 4

```bash
docker run -d --name alt nginx:1.99
```

Das Image wird nicht gefunden.

**Antwort:**

Der angegebene Tag 1.99 existiert nicht. Es muss eine verfügbare Version des Images verwendet werden.

```bash
docker run -d --name alt nginx:1.27
```

## Fall 5

```bash
cd tag2/04-volumes
docker run -d --name meineseite -p 8081:80 -v html:/usr/share/nginx/html nginx:1.27
```

Statt der eigenen Seite erscheint die Standardseite von nginx. Tipp: `docker volume ls`.

**Antwort:**

Docker interpretiert `html` als Named Volume. Für die Einbindung des lokalen HTML-Ordners muss ein Bind Mount mit dem entsprechenden Verzeichnispfad verwendet werden. `$(pwd)` gibt das aktuelle Arbeitsverzeichnis zurück.

```bash
docker rm -f meineseite
docker run -d --name meineseite -p 8081:80 -v "$(pwd)/html:/usr/share/nginx/html" nginx:1.27
```

## Fall 6

```bash
docker run --name rechner alpine:3.20 sh
```

Der Container beendet sich sofort, statt eine Shell zu öffnen.

**Antwort:**

Die Optionen `-it` fehlen. `-i` hält die Standardeingabe geöffnet und `-t` stellt ein virtuelles Terminal bereit.

```bash
docker rm -f rechner
docker run -it --name rechner alpine:3.20 sh
```

## Fall 7

```bash
docker run -d --name web -p 8080:80 nginx:1.27
docker run -d --name web -p 8085:80 nginx:1.27
```

Der zweite Webserver soll auf Port 8085 laufen, startet aber nicht.

**Antwort:**

Der Containername `web` ist bereits vergeben. Jeder Container benötigt einen eindeutigen Namen. Die Portzuweisung ist korrekt.

```bash
docker run -d --name web2 -p 8085:80 nginx:1.27
```
