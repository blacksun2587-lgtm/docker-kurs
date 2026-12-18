# docker exec: In laufende Container schauen

`docker run` startet einen neuen Container. `docker exec` führt einen Befehl in einem Container aus, der schon läuft.

## Aufgabe 1: Einzelne Befehle

```bash
docker run -d --name web -p 8080:80 nginx:1.27
docker exec web ls /usr/share/nginx/html
docker exec web cat /usr/share/nginx/html/index.html
docker exec web cat /etc/os-release
```

Auf welcher Linux-Distribution basiert das nginx-Image?

## Aufgabe 2: Eine Shell öffnen

```bash
docker exec -it web bash
```

Im Container:

```bash
echo "<h1>Geändert per exec</h1>" > /usr/share/nginx/html/index.html
ps aux
exit
```

1. Lade die Seite im Browser neu.
2. `ps aux` gibt es im Container eventuell nicht. Was sagt das über die Größe von Images aus?
3. Läuft der Container nach `exit` weiter? Vergleiche mit `docker run -it` von gestern.

## Aufgabe 3: run oder exec?

Ordne zu, welcher Befehl passt:

| Situation | run oder exec? |
|---|---|
| Ich will einen neuen Webserver starten. | |
| Ich will nachsehen, welche Dateien in meinem laufenden Webserver liegen. | |
| Ich will in der laufenden Datenbank eine Tabelle anlegen. | |
| Ich will einmalig einen Befehl in einem frischen Alpine ausführen. | |

## Aufgabe 4: In die Datenbank

```bash
docker run -d --name db \
  -e MARIADB_ROOT_PASSWORD=geheim \
  -e MARIADB_DATABASE=schule \
  mariadb:11.4
```

Warte ein paar Sekunden, bis die Datenbank bereit ist (`docker logs db`). Dann:

```bash
docker exec -it db mariadb -uroot -pgeheim schule
```

Im MariaDB-Client:

```sql
CREATE TABLE azubis (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50));
INSERT INTO azubis (name) VALUES ('Alex'), ('Kim');
SELECT * FROM azubis;
exit
```

1. Lösch den Container mit `docker rm -f db` und starte ihn mit demselben Befehl neu. Ist die Tabelle noch da?
2. Ändere den Startbefehl so, dass die Daten in einem Named Volume `schul-db` liegen. Der Pfad im Container ist `/var/lib/mysql`. Teste, ob die Tabelle jetzt ein Löschen überlebt.

## Aufräumen

```bash
docker rm -f web db
```

Das Volume `schul-db` darf bleiben.
