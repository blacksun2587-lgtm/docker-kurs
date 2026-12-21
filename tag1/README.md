# Tag 1: Was ist Docker?

## Teil A: Container und virtuelle Maschine

Arbeitet zu zweit. Füllt die Tabelle nach der Einführung aus. Danach vergleichen wir gemeinsam.

| Frage | Virtuelle Maschine | Container |
|---|---|---|
| Hat ein eigenes, vollständiges Betriebssystem? |ja |nein |
| Wie lange dauert der Start ungefähr? |solange der computer hochfährt |sehr schnell |
| Wie groß ist so etwas ungefähr? |30-100GB |wenige mb |
| Wie viele passen auf einen Rechner? | limitiert durch ressourcen|viele mehr |
| Kann ein Windows-Programm auf einem Linux-Rechner laufen? |ja mit VM alles |NEIN |

Nennt eine Situation, in der ihr lieber eine VM nehmen würdet.

## Teil B: Docker Hub erkunden

Öffne https://hub.docker.com und such nach `nginx`.

1. Woran erkennst du ein offizielles Image („Docker Official Image“)? Warum ist das wichtig?
  
   weil diese Images regelmäßig aktualisiert,überprüft und bestimmte Sicherheitsstandards erfüllt werden.

2. Wie oft wurde nginx heruntergeladen? 

1B+ über 1 Milliarde mal.

3. Such zusätzlich nach `mariadb` und `wordpress`. Sind das auch offizielle Images?
   
| Image     | Docker Official Image | Downloads | Funktion                    |
| --------- | --------------------- | --------- | --------------------------- |
| nginx     | Ja                    | 1B+       | Webserver                   |
| mariadb   | Ja                    | 1B+       | Datenbankserver             |
| wordpress | Ja                    | 1B+       | Content-Management-System   |
Alle 3 Offiziel und regelmäßig autualiesiert also recht sicher.

4. Such nach einem Image, das kein offizielles ist. Woran erkennst du den Unterschied?
 
[![linuxserver/nginx](https://img.shields.io/badge/linuxserver%2Fnginx-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://hub.docker.com/r/linuxserver/nginx)
Erkennbar an folgenden Merkmalen:  Kennzeichnung „Docker Official Image“ fehlt, Herausgeber steht vor dem Imagenamen, besitzt die Kennzeichnung „Sponsored OSS“. Docker Image
Ein inoffizielles Image kann trotzdem vertrauenswürdig sein.

5. Öffne die Seite des offiziellen nginx-Images und such den Abschnitt „How to use this image“. Was steht dort?

Dort wird beschrieben wie man: einen NGINX-Container startet, eigene HTML-Webseiten bereitstellt, ein eigenes Image mit einem Dockerfile erstellt, Ports freigibt, die Konfiguration anpasst.

## Teil C: Tags und Versionen

Ein Image-Name besteht aus Name und Tag, getrennt durch einen Doppelpunkt: `nginx:1.27`. Lässt man den Tag weg, nimmt Docker automatisch `latest`.

1. Öffne auf Docker Hub beim nginx-Image den Reiter „Tags“. Notiere drei Tags.
2. Lade drei Varianten herunter und vergleiche sie:

   ```bash
   docker pull nginx:1.27
   docker pull nginx:1.27-alpine
   docker pull nginx:latest
   docker images nginx
   ```

3. Welche Variante ist am kleinsten? Was bedeutet „alpine“?
4. Eine Versionsnummer wie `1.27.3` hat drei Teile. Was könnten die bedeuten?
5. Ein Kollege schreibt in alle Anleitungen nur `nginx` ohne Tag. Welches Problem bekommt er in einem Jahr?

## Teil D: Der erste Test

```bash
docker run hello-world
```

1. Lies die Ausgabe in Ruhe. Docker erklärt darin selbst, welche vier Schritte passiert sind. Schreib sie in eigenen Worten auf.
2. Führ den Befehl noch einmal aus. Was fehlt diesmal in der Ausgabe und warum?
3. Läuft der Container noch? Prüfe es:

   ```bash
   docker ps
   docker ps -a
   ```

   Was ist der Unterschied zwischen den beiden Befehlen?

## Teil E: Der erste Webserver

```bash
docker run -d --name web -p 8080:80 nginx:1.27
```

1. Öffne die Seite über den Reiter „Ports“ im Browser.
2. Spiel den Lebenszyklus durch und prüfe nach jedem Schritt mit `docker ps -a` und im Browser, was sich ändert:

   ```bash
   docker stop web
   docker start web
   docker rm web
   ```

   Warum klappt `docker rm web` nicht, solange der Container läuft? Wie geht es trotzdem?

3. Zeichne den Lebenszyklus eines Containers als einfaches Bild: erstellt, läuft, gestoppt, gelöscht.

## Teil F: Begriffe zuordnen

Ordne zu: Image, Container, Registry, Docker Engine, Tag.

| Beschreibung | Begriff |
|---|---|
| Vorlage, aus der Container gestartet werden | |
| Laufende Instanz einer Vorlage | |
| Server, auf dem Vorlagen gespeichert werden, zum Beispiel Docker Hub | |
| Programm auf dem Rechner, das Container startet und verwaltet | |
| Versionsbezeichnung hinter dem Doppelpunkt | |
