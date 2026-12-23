## Aufgabe 1: Einzelne Befehle

```bash
docker run -d --name web -p 8080:80 nginx:1.27
docker exec web ls /usr/share/nginx/html
docker exec web cat /usr/share/nginx/html/index.html
docker exec web cat /etc/os-release
```

Auf welcher Linux-Distribution basiert das nginx-Image?

**Antwort:**

Das nginx-Image basiert auf Debian GNU/Linux 12 (Bookworm).
Mit dem Befehl `cat /etc/os-release` lassen sich die Informationen über die verwendete Linux-Distribution anzeigen.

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

   **Antwort:**

   Die Webseite zeigt jetzt die Überschrift „Geändert per exec“ an, da die ursprüngliche index.html überschrieben wurde.

2. `ps aux` gibt es im Container eventuell nicht. Was sagt das über die Größe von Images aus?

   **Antwort:**

   Docker-Images werden möglichst klein gehalten und enthalten häufig nur die Programme und Abhängigkeiten, die für den Betrieb der Anwendung notwendig sind. Dadurch werden Speicherplatz und Downloadzeit eingespart.

3. Läuft der Container nach `exit` weiter? Vergleiche mit `docker run -it` von gestern.

   **Antwort:**

   Ja, der Container läuft weiter, weil mit `docker exec -it` lediglich eine zusätzliche Shell im laufenden Container geöffnet wurde. Mit `exit` wird nur diese Shell beendet.

   Bei `docker run -it` mit einer Shell als Hauptprozess wird durch `exit` der Hauptprozess beendet und damit auch der Container gestoppt.

## Aufgabe 3: run oder exec?

Ordne zu, welcher Befehl passt:

| Situation | run oder exec? |
|---|---|
| Ich will einen neuen Webserver starten. | docker run |
| Ich will nachsehen, welche Dateien in meinem laufenden Webserver liegen. | docker exec |
| Ich will in der laufenden Datenbank eine Tabelle anlegen. | docker exec |
| Ich will einmalig einen Befehl in einem frischen Alpine ausführen. | docker run |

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

   **Antwort:**

   Nein, die Tabelle ist im neuen Container nicht mehr vorhanden. MariaDB verwendet standardmäßig ein anonymes Volume. Beim erneuten Erstellen des Containers wird ein neues Volume verwendet. Das alte Volume wird nicht automatisch wieder eingebunden.

2. Ändere den Startbefehl so, dass die Daten in einem Named Volume `schul-db` liegen. Der Pfad im Container ist `/var/lib/mysql`. Teste, ob die Tabelle jetzt ein Löschen überlebt.

   **Antwort:**

   Alten Container löschen:

   ```bash
   docker rm -f db
   ```

   Named Volume erstellen:

   ```bash
   docker volume create schul-db
   ```

   Container mit Named Volume starten:

   ```bash
   docker run -d --name db \
     -e MARIADB_ROOT_PASSWORD=geheim \
     -e MARIADB_DATABASE=schule \
     -v schul-db:/var/lib/mysql \
     mariadb:11.4
   ```

   Warten, bis die Datenbank bereit ist:

   ```bash
   docker logs db
   ```

   Datenbank öffnen:

   ```bash
   docker exec -it db mariadb -uroot -pgeheim schule
   ```

   Tabelle erneut erstellen und Daten einfügen:

   ```sql
   CREATE TABLE azubis (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50));
   INSERT INTO azubis (name) VALUES ('Alex'), ('Kim');
   SELECT * FROM azubis;
   exit
   ```

   Container erneut löschen:

   ```bash
   docker rm -f db
   ```

   Container mit demselben Named Volume neu erstellen:

   ```bash
   docker run -d --name db \
     -e MARIADB_ROOT_PASSWORD=geheim \
     -e MARIADB_DATABASE=schule \
     -v schul-db:/var/lib/mysql \
     mariadb:11.4
   ```

   Warten, bis die Datenbank bereit ist, und anschließend überprüfen:

   ```bash
   docker exec -it db mariadb -uroot -pgeheim schule
   ```

   ```sql
   SELECT * FROM azubis;
   exit
   ```

   **Erwartetes Ergebnis:**

   | id | name |
   |----|------|
   | 1 | Alex |
   | 2 | Kim |

   Ja, die Tabelle und beide Datensätze bleiben erhalten, weil die Daten dauerhaft im Named Volume `schul-db` gespeichert werden. Das Volume bleibt unabhängig vom Container bestehen und wird beim erneuten Erstellen wieder eingebunden.

## Aufräumen

```bash
docker rm -f web db
```

Das Volume `schul-db` darf bleiben.
