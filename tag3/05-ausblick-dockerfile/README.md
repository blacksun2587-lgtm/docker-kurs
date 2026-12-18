# Ausblick: Eigene Images mit einem Dockerfile

Bisher hast du nur fertige Images von Docker Hub benutzt. Mit einem Dockerfile baust du ein eigenes Image. Das ist Thema in der Abschlussprüfung, deshalb hier ein kurzer Einblick.

Ein Dockerfile ist eine Textdatei mit Bauanleitung. In diesem Ordner liegt ein Beispiel:

```dockerfile
FROM nginx:1.27-alpine
COPY index.html /usr/share/nginx/html/index.html
EXPOSE 80
```

| Anweisung | Bedeutung |
|---|---|
| `FROM` | Auf welchem Image baue ich auf? |
| `COPY` | Welche Datei kommt ins Image, und wohin? |
| `RUN` | Welcher Befehl wird beim Bauen ausgeführt, zum Beispiel eine Installation? |
| `EXPOSE` | Auf welchem Port lauscht die Anwendung? (nur Dokumentation) |
| `CMD` | Welcher Befehl startet beim Start des Containers? |

## Ausprobieren (freiwillig)

```bash
cd tag3/05-ausblick-dockerfile
docker build -t meineseite:1.0 .
docker images meineseite
docker run -d --name meineseite -p 8081:80 meineseite:1.0
```

Öffne Port 8081. Vergleiche mit dem Bind-Mount von Dienstag: Wo liegt die Seite diesmal?

## Fragen

1. Was ist der Unterschied zwischen einem Bind-Mount und `COPY` im Dockerfile?
2. Warum steht hinter `meineseite` ein Tag wie `1.0`?
3. Warum ist ein Dockerfile praktisch, wenn ein Kollege genau dasselbe Image bauen soll?
