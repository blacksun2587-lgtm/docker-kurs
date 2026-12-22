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
| Image | Speicherplatz | Content Size |
|---|---:|---:|
| nginx:1.27 | 282 MB | 75,5 MB |
| nginx:1.27-alpine | 74,5 MB | 21,9 MB |
| nginx:latest | 244 MB | 66,9 MB |

### 3. Welche Variante ist am kleinsten? Was bedeutet „alpine“?

Die kleinste Variante ist nginx:1.27-alpine mit 74,5 MB.

Alpine ist eine besonders schlanke Linux-Distribution, die nur die
wichtigsten Systemkomponenten enthält.

Vorteile:
- Geringerer Speicherbedarf
- Schnellere Downloads
- Weniger vorinstallierte Pakete
- Potenziell kleinere Angriffsfläche

### 4. Was bedeuten die drei Teile der Versionsnummer 1.27.3?

Nach dem Prinzip der semantischen Versionierung:

- 1 (Major) = Hauptversion, grundlegende Änderungen
- 27 (Minor) = Nebenversion, neue Funktionen und Erweiterungen
- 3 (Patch) = Fehlerbehebungen und Sicherheitsupdates

Die genaue Bedeutung kann je nach Softwareprojekt abweichen.

### 5. Welches Problem entsteht, wenn nur nginx ohne Tag verwendet wird?

Ohne Angabe eines Tags verwendet Docker automatisch den Tag „latest“.

In einem Jahr kann dieser Tag auf eine andere Version verweisen.
Dadurch können folgende Probleme entstehen:

- Kompatibilitätsprobleme
- Veränderte Funktionen
- Fehlerhafte Konfigurationen
- Nicht mehr reproduzierbare Installationen

Lösung:
Eine feste Versionsnummer angeben, beispielsweise nginx:1.27.3.
Dadurch lässt sich die verwendete Softwareversion besser kontrollieren.

## 1. Lies die Ausgabe in Ruhe. Docker erklärt darin selbst, welche vier Schritte passiert sind. Schreib sie in eigenen Worten auf.

**Antwort:**

1. Der Docker-Client nimmt den Befehl entgegen und kontaktiert den Docker-Daemon.
2. Der Docker-Daemon lädt das Image `hello-world` von Docker Hub herunter, da es lokal noch nicht vorhanden ist.
3. Der Docker-Daemon erstellt aus dem Image einen Container und führt das enthaltene Programm aus.
4. Der Docker-Daemon sendet die Ausgabe an den Docker-Client zurück, der sie im Terminal anzeigt.

## 2. Führ den Befehl noch einmal aus. Was fehlt diesmal in der Ausgabe und warum?

**Antwort:**

Beim zweiten Ausführen fehlt der Download des Images, da dieses bereits lokal auf dem Rechner gespeichert ist. Docker kann direkt einen neuen Container daraus erstellen und starten.

## 3. Läuft der Container noch? Was ist der Unterschied zwischen den beiden Befehlen?

**Antwort:**

Nein, der Container läuft nicht mehr, da er seine Aufgabe erfüllt hat und sich anschließend automatisch beendet.

- `docker ps` zeigt nur aktuell laufende Container an.
- `docker ps -a` zeigt alle vorhandenen Container an, einschließlich der bereits beendeten Container.

Da der Befehl `docker run hello-world` zweimal ausgeführt wurde, sollten zwei beendete Container mit dem Status `Exited (0)` angezeigt werden.

`Exited (0)` bedeutet, dass das Programm erfolgreich und ohne Fehler beendet wurde.

## Teil E: Der erste Webserver

```bash
docker run -d --name web -p 8080:80 nginx:1.27
```

**Erklärung des Befehls**

| Bestandteil | Bedeutung |
|-------------|-----------|
| docker | Ruft Docker auf |
| run | Erstellt und startet einen neuen Container |
| -d | Detached Mode – Container läuft im Hintergrund |
| --name web | Vergibt den Containernamen „web“ |
| -p | Veröffentlicht einen Port |
| 8080 | Port des Hosts |
| 80 | Port innerhalb des Containers |
| nginx | Name des Images (Webserver) |
| 1.27 | Versions-Tag des Images |

### 1. Öffne die Seite über den Reiter „Ports“ im Browser.

**Antwort**

Über den Reiter „Ports“ wird der Port 8080 im Browser geöffnet.

Bei einer lokalen Installation ist der Webserver unter folgender Adresse erreichbar:

http://localhost:8080

Im Browser erscheint die Standardseite von nginx mit der Meldung:

„Welcome to nginx!“

Dies zeigt, dass der Container erfolgreich gestartet wurde und der Webserver erreichbar ist.

Die Portweiterleitung 8080:80 bedeutet, dass Anfragen an Port 8080 des Hosts an Port 80 des Containers weitergeleitet werden.


### 2. Spiel den Lebenszyklus durch und prüfe nach jedem Schritt mit `docker ps -a` und im Browser, was sich ändert.

#### Schritt 1 – Container stoppen

```bash
docker stop web
docker ps -a
```

**Erwartetes Ergebnis**

- Der Container wird gestoppt.
- Der Status wechselt von „Up“ zu „Exited“.
- Die Webseite ist nach dem Aktualisieren nicht mehr erreichbar.
- Der Container bleibt weiterhin gespeichert und kann erneut gestartet werden.


#### Schritt 2 – Container starten

```bash
docker start web
docker ps -a
```

**Erwartetes Ergebnis**

- Der vorhandene Container wird erneut gestartet.
- Der Status wechselt von „Exited“ zu „Up“.
- Die Webseite ist wieder erreichbar.
- Die bisherigen Einstellungen bleiben erhalten.


#### Schritt 3 – Laufenden Container löschen

```bash
docker rm web
docker ps -a
```

**Erwartetes Ergebnis**

- Docker gibt eine Fehlermeldung aus.
- Der Container wird nicht gelöscht.
- Der Status bleibt „Up“.
- Die Webseite ist weiterhin erreichbar.


### Warum klappt `docker rm web` nicht, solange der Container läuft? Wie geht es trotzdem?

**Antwort**

Docker verhindert standardmäßig das Löschen eines laufenden Containers, um ein unbeabsichtigtes Beenden laufender Prozesse und mögliche Datenverluste zu vermeiden.

Es gibt zwei Möglichkeiten, den Container zu löschen.

**Möglichkeit 1 – Container ordnungsgemäß stoppen und anschließend löschen**

```bash
docker stop web
docker rm web
docker ps -a
```

Der Container wird zunächst kontrolliert beendet und anschließend gelöscht.

**Möglichkeit 2 – Löschen erzwingen**

```bash
docker rm -f web
docker ps -a
```

Das `-f` steht für „force“ (erzwingen).

Der laufende Container wird sofort zwangsweise beendet und anschließend gelöscht. Dabei können ungespeicherte Daten verloren gehen.

**Erwartetes Ergebnis nach dem Löschen**

- Der Container wird nicht mehr unter `docker ps -a` angezeigt.
- Die Webseite ist nicht mehr erreichbar.
- Das ursprüngliche nginx-Image bleibt erhalten.
- Änderungen innerhalb der beschreibbaren Containerschicht gehen verloren.
- Separat gespeicherte Daten in Volumes bleiben normalerweise erhalten.


### Übersicht der Zustandsänderungen

| Befehl | Status bei docker ps -a | Webseite erreichbar |
|--------|-------------------------|--------------------|
| docker run | Up | Ja |
| docker stop web | Exited | Nein |
| docker start web | Up | Ja |
| docker rm web (laufend) | Up – Fehlermeldung | Ja |
| docker rm -f web | Nicht mehr vorhanden | Nein |


### 3. Zeichne den Lebenszyklus eines Containers als einfaches Bild: erstellt, läuft, gestoppt, gelöscht.

```mermaid
flowchart TD
    A["Erstellt (Created)"] -->|docker start| B["Läuft (Up)"]
    B -->|docker stop| C["Gestoppt (Exited)"]
    C -->|docker start| B
    C -->|docker rm| D["Gelöscht"]
    B -->|docker rm -f| D
```

**Erklärung**

- Erstellt (Created) = Der Container wurde erstellt, aber noch nicht gestartet.
- Läuft (Up) = Der Container ist aktiv und führt seine Anwendung aus.
- Gestoppt (Exited) = Der Container wurde beendet, bleibt aber gespeichert.
- Gelöscht (Removed) = Der Container wurde vollständig entfernt und muss bei Bedarf neu erstellt werden.

**Merksatz**

`docker run` kombiniert das Erstellen und Starten eines Containers.

`docker create` + `docker start` = `docker run`


## Teil F: Begriffe zuordnen

Ordne zu: Image, Container, Registry, Docker Engine, Tag.

| Beschreibung | Begriff |
|--------------|---------|
| Vorlage, aus der Container gestartet werden | Image |
| Laufende Instanz einer Vorlage | Container |
| Server, auf dem Vorlagen gespeichert werden, zum Beispiel Docker Hub | Registry |
| Programm auf dem Rechner, das Container startet und verwaltet | Docker Engine |
| Versionsbezeichnung hinter dem Doppelpunkt | Tag |


### Erklärung der Begriffe

**Image**

Eine schreibgeschützte Vorlage, die eine Anwendung und alle benötigten Abhängigkeiten enthält. Aus einem Image können mehrere Container erstellt werden.

Beispiel: nginx:1.27


**Container**

Eine aus einem Image erstellte Instanz, die unabhängig von anderen Containern gestartet, gestoppt und gelöscht werden kann.

Beispiel: Der erstellte Webserver mit dem Namen „web“.


**Registry**

Ein zentraler Speicherort für Docker-Images. Images können dort hochgeladen, gespeichert und heruntergeladen werden.

Beispiel: Docker Hub.


**Docker Engine**

Die Software, die für das Erstellen, Starten, Stoppen und Verwalten von Containern zuständig ist. Sie verwaltet außerdem Images, Netzwerke und Volumes.


**Tag**

Eine Kennzeichnung, mit der verschiedene Versionen oder Varianten eines Images unterschieden werden können.

Beispiele:

- nginx:latest = Standard-Tag
- nginx:1.27 = Versionsreihe 1.27
- nginx:1.27.3 = Konkrete Versionsnummer
- nginx:1.27-alpine = Versionsreihe 1.27 auf Alpine-Linux-Basis
