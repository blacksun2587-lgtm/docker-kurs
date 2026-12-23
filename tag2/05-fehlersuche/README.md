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

Der Host-Port 8080 wird bereits vom ersten Container verwendet. Jeder Container benötigt bei gleicher Host-IP einen eigenen Host-Port. Der interne Container-Port darf gleich bleiben.

**Korrigierter Befehl:**

```bash
docker rm -f seite2
docker run -d --name seite2 -p 8081:80 nginx:1.27
```

**Aufräumen:**

```bash
docker rm -f seite1 seite2
```

## Fall 2

```bash
docker run -d --name falsch -p 80:8080 nginx:1.27
curl http://localhost:8080
```

Der Container läuft, die Seite ist trotzdem nicht erreichbar.

**Antwort:**

Der Host-Port und der Container-Port wurden vertauscht. nginx lauscht standardmäßig im Container auf Port 80. Der Host soll über Port 8080 erreichbar sein.

**Korrigierter Befehl:**

```bash
docker rm -f falsch
docker run -d --name falsch -p 8080:80 nginx:1.27
curl http://localhost:8080
```

**Aufräumen:**

```bash
docker rm -f falsch
```

## Fall 3

```bash
docker run -d --name datenbank mariadb:11.4
```

`docker ps` zeigt den Container nicht an.

**Antwort:**

MariaDB benötigt bei der ersten Einrichtung eine Angabe zum Root-Passwort. Da diese fehlt, beendet sich der Container direkt nach dem Start. Mit `docker ps -a` kann man den beendeten Container sehen und mit `docker logs datenbank` die Fehlermeldung überprüfen.

**Korrigierter Befehl:**

```bash
docker rm -f datenbank
docker run -d --name datenbank -e MARIADB_ROOT_PASSWORD=Testpasswort123 mariadb:11.4
```

**Aufräumen:**

```bash
docker rm -f datenbank
```

## Fall 4

```bash
docker run -d --name alt nginx:1.99
```

Das Image wird nicht gefunden.

**Antwort:**

Der angegebene Tag 1.99 ist nicht verfügbar. Docker kann das Image deshalb nicht herunterladen. Es muss eine verfügbare Version angegeben werden.

**Korrigierter Befehl:**

```bash
docker run -d --name alt nginx:1.27
```

**Aufräumen:**

```bash
docker rm -f alt
```

## Fall 5

```bash
cd tag2/04-volumes
docker run -d --name meineseite -p 8081:80 -v html:/usr/share/nginx/html nginx:1.27
```

Statt der eigenen Seite erscheint die Standardseite von nginx. Tipp: `docker volume ls`.

**Antwort:**

Docker interpretiert `html` als benanntes Volume (Named Volume). Dadurch wird der lokale HTML-Ordner nicht eingebunden. Für einen Bind Mount muss der Pfad zum lokalen Ordner angegeben werden. Mit `$(pwd)` wird der aktuelle Verzeichnispfad ermittelt.

**Korrigierter Befehl:**

```bash
docker rm -f meineseite
docker run -d --name meineseite -p 8081:80 -v "$(pwd)/html:/usr/share/nginx/html" nginx:1.27
```

**Aufräumen:**

```bash
docker rm -f meineseite
```

## Fall 6

```bash
docker run --name rechner alpine:3.20 sh
```

Der Container beendet sich sofort, statt eine Shell zu öffnen.

**Antwort:**

Die Optionen `-it` fehlen. Dadurch wird keine interaktive Shell bereitgestellt.

- `-i` hält die Standardeingabe geöffnet.
- `-t` stellt ein virtuelles Terminal bereit.

**Korrigierter Befehl:**

```bash
docker rm -f rechner
docker run -it --name rechner alpine:3.20 sh
```

**Shell verlassen:**

```bash
exit
```

**Aufräumen:**

```bash
docker rm -f rechner
```

## Fall 7

```bash
docker run -d --name web -p 8080:80 nginx:1.27
docker run -d --name web -p 8085:80 nginx:1.27
```

Der zweite Webserver soll auf Port 8085 laufen, startet aber nicht.

**Antwort:**

Der Containername `web` ist bereits vergeben. Jeder Container benötigt einen eindeutigen Namen. Die Portzuweisung ist korrekt.

**Korrigierter Befehl:**

```bash
docker run -d --name web2 -p 8085:80 nginx:1.27
```

**Aufräumen:**

```bash
docker rm -f web web2
```
