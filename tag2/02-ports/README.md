# docker run: Ports mit -p

Ein Container hat sein eigenes Netzwerk. Von außen kommt man nur heran, wenn man einen Port weiterleitet.

## Aufgabe 1: Ohne Port

```bash
docker run -d --name ohne-port nginx:1.27
curl http://localhost:80
```

Warum kommt keine Antwort, obwohl nginx im Container läuft?

## Aufgabe 2: Mit Port

```bash
docker run -d --name mit-port -p 8080:80 nginx:1.27
curl http://localhost:8080
```

1. Öffne die Seite auch im Browser über den Reiter „Ports“.
2. Welche Zahl in `8080:80` gehört zum Host, welche zum Container?
3. Zeig die Weiterleitung an:

   ```bash
   docker port mit-port
   docker ps
   ```

## Aufgabe 3: Mehrere Webserver

Starte zwei weitere nginx-Container so, dass alle drei gleichzeitig erreichbar sind: auf 8080, 8081 und 8085. Prüfe alle drei im Browser.

## Aufgabe 4: Zwei Weiterleitungen

In Codespaces wird der Port zweimal weitergeleitet. Zeichne den Weg einer Anfrage von deinem Browser bis zum nginx im Container. Benutze diese Stationen: Browser, GitHub-Weiterleitung, Codespace (Host), Docker, Container.

## Aufräumen

```bash
docker rm -f ohne-port mit-port
```

Lösche auch die Container aus Aufgabe 3.
