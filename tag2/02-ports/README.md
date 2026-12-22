# docker run: Ports mit -p

Ein Container hat sein eigenes Netzwerk. Von außen kommt man nur heran, wenn man einen Port weiterleitet.

## Aufgabe 1: Ohne Port

```bash
docker run -d --name ohne-port nginx:1.27
curl http://localhost:80
```

Warum kommt keine Antwort, obwohl nginx im Container läuft?

**Antwort:** Weil ich keine Portweiterleitung eingerichtet habe. Der nginx-Webserver läuft zwar im Container auf Port 80, aber der Host hat keine Weiterleitung zu diesem Port.

## Aufgabe 2: Mit Port

```bash
docker run -d --name mit-port -p 8080:80 nginx:1.27
curl http://localhost:8080
```

1. Öffne die Seite auch im Browser über den Reiter „Ports“.

   **Antwort:** Über den Reiter „Ports“ kann ich den Port 8080 öffnen und die Standardseite „Welcome to nginx!“ aufrufen.

2. Welche Zahl in `8080:80` gehört zum Host, welche zum Container?

   **Antwort:** Die erste Zahl (8080) gehört zum Host und die zweite Zahl (80) zum Container. Alle Anfragen an Port 8080 werden an Port 80 im Container weitergeleitet.

3. Zeig die Weiterleitung an:

   ```bash
   docker port mit-port
   docker ps
   ```

   **Antwort:** Mit `docker port mit-port` kann ich mir die Portweiterleitung des Containers anzeigen lassen. Bei `docker ps` sehe ich die Weiterleitung in der Spalte PORTS.

   `0.0.0.0:8080->80/tcp`

## Aufgabe 3: Mehrere Webserver

Starte zwei weitere nginx-Container so, dass alle drei gleichzeitig erreichbar sind: auf 8080, 8081 und 8085. Prüfe alle drei im Browser.

**Antwort:** Da der erste Webserver bereits auf Port 8080 läuft, starte ich zwei weitere Container mit unterschiedlichen Host-Ports.

```bash
docker run -d --name webserver2 -p 8081:80 nginx:1.27
docker run -d --name webserver3 -p 8085:80 nginx:1.27
```

| Container  | Host-Port | Container-Port |
|------------|-----------|----------------|
| mit-port   | 8080      | 80             |
| webserver2 | 8081      | 80             |
| webserver3 | 8085      | 80             |

Alle drei Webserver können gleichzeitig laufen, weil sie unterschiedliche Host-Ports verwenden. Innerhalb der Container kann ich jeweils Port 80 verwenden, da jeder Container seine eigene Netzwerkumgebung hat.

Über den Reiter „Ports“ kann ich alle drei Webseiten einzeln öffnen und überprüfen.

## Aufgabe 4: Zwei Weiterleitungen

In Codespaces wird der Port zweimal weitergeleitet. Zeichne den Weg einer Anfrage von deinem Browser bis zum nginx im Container. Benutze diese Stationen: Browser, GitHub-Weiterleitung, Codespace (Host), Docker, Container.

**Antwort:**

Browser  
↓  
GitHub-Weiterleitung  
↓  
Codespace (Host, Port 8080)  
↓  
Docker (Portweiterleitung 8080:80)  
↓  
Container (nginx, Port 80)

Meine Anfrage wird zuerst von GitHub an den Port 8080 meines Codespaces weitergeleitet. Anschließend leitet Docker die Anfrage vom Port 8080 des Hosts an den Port 80 des Containers weiter. Dort verarbeitet nginx die Anfrage und liefert die Webseite an meinen Browser zurück.

## Aufräumen

```bash
docker rm -f ohne-port mit-port
```

Lösche auch die Container aus Aufgabe 3.

**Antwort:** Mit folgendem Befehl lösche ich die beiden weiteren Container aus Aufgabe 3.

```bash
docker rm -f webserver2 webserver3
```

Durch `-f` kann ich auch laufende Container direkt stoppen und löschen.

Anschließend überprüfe ich, ob alle Container aus der Aufgabe gelöscht wurden.

```bash
docker ps -a
```
