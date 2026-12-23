# WordPress mit MariaDB per docker run

Du startest zwei Container, die miteinander sprechen, und brauchst dafür alles von gestern: Ports, Umgebungsvariablen und Volumes.

## Schritt 1: Ein gemeinsames Netzwerk

Damit WordPress die Datenbank unter ihrem Namen `db` findet, brauchen beide Container ein gemeinsames Netzwerk.

```bash
docker network create wp-netz
docker network ls
```

## Schritt 2: Die Datenbank

```bash
docker run -d --name db \
  --network wp-netz \
  -e MARIADB_ROOT_PASSWORD=rootgeheim \
  -e MARIADB_DATABASE=wordpress \
  -e MARIADB_USER=wpuser \
  -e MARIADB_PASSWORD=wpgeheim \
  -v wp-db-daten:/var/lib/mysql \
  mariadb:11.4
```

Prüfe mit `docker logs db`, ob die Datenbank bereit ist.

**Antwort:**

Wenn in den Logs die Meldung „ready for connections“ beim endgültigen Serverstart erscheint, ist die Datenbank bereit und kann Verbindungen entgegennehmen.

## Schritt 3: WordPress

```bash
cd tag3/02-wordpress-run
docker run -d --name wordpress \
  --network wp-netz \
  -p 8080:80 \
  -e WORDPRESS_DB_HOST=db \
  -e WORDPRESS_DB_USER=wpuser \
  -e WORDPRESS_DB_PASSWORD=wpgeheim \
  -e WORDPRESS_DB_NAME=wordpress \
  -e WORDPRESS_CONFIG_EXTRA="$(cat wp-codespaces.php)" \
  -v wp-dateien:/var/www/html \
  wordpress:6.7-apache
```

Die Zeile mit `WORDPRESS_CONFIG_EXTRA` brauchst du nur in Codespaces. Sie sorgt dafür, dass WordPress die richtige Adresse kennt.

## Schritt 4: Installieren

1. Öffne Port 8080 im Browser.
2. Führe die WordPress-Installation durch und schreib einen ersten Beitrag.
3. Erscheint „Fehler beim Aufbau einer Datenbankverbindung“? Dann war WordPress schneller als die Datenbank. Warte kurz und lade neu.

   **Antwort:**

   Die Fehlermeldung kann auftreten, wenn die Datenbank noch nicht vollständig gestartet ist. Sobald die Datenbank bereit ist, kann WordPress die Verbindung herstellen. Falls der Fehler weiterhin besteht, sollten die Zugangsdaten und Netzwerkeinstellungen überprüft werden.

## Schritt 5: Verstehen

Beantworte mithilfe der Befehle von oben:

1. Welche Variablen müssen bei `db` und `wordpress` zusammenpassen?

   **Antwort:**

   | MariaDB | WordPress | Wert |
   |---|---|---|
   | MARIADB_DATABASE | WORDPRESS_DB_NAME | wordpress |
   | MARIADB_USER | WORDPRESS_DB_USER | wpuser |
   | MARIADB_PASSWORD | WORDPRESS_DB_PASSWORD | wpgeheim |

   Zusätzlich muss `WORDPRESS_DB_HOST=db` mit dem Containernamen der Datenbank übereinstimmen.

   Das Root-Passwort `MARIADB_ROOT_PASSWORD` wird von WordPress nicht benötigt.

2. Warum hat die Datenbank kein `-p`?

   **Antwort:**

   Die Datenbank benötigt keine Portfreigabe nach außen, da beide Container über das gemeinsame Docker-Netzwerk `wp-netz` miteinander kommunizieren.

   WordPress kann die Datenbank intern über den Standardport 3306 erreichen. Dadurch wird eine unnötige Portfreigabe vermieden und die Sicherheit erhöht.

3. Woher weiß WordPress, dass die Datenbank unter `db` erreichbar ist?

   **Antwort:**

   Durch die Umgebungsvariable `WORDPRESS_DB_HOST=db` weiß WordPress, unter welchem Namen die Datenbank erreichbar ist.

   Docker besitzt in benutzerdefinierten Netzwerken einen internen DNS-Dienst, der den Containernamen `db` automatisch in die zugehörige IP-Adresse auflöst.

4. Welche Daten liegen in `wp-db-daten`, welche in `wp-dateien`?

   **Antwort:**

   | Volume | Speicherort im Container | Inhalt |
   |---|---|---|
   | wp-db-daten | /var/lib/mysql | Datenbank, Beiträge, Benutzer, Kommentare, Einstellungen und Seiten |
   | wp-dateien | /var/www/html | WordPress-Dateien, Plugins, Themes, Bilder, Uploads und Konfigurationsdateien |

   Beide Volumes sorgen dafür, dass die jeweiligen Daten auch nach dem Löschen der Container erhalten bleiben.

## Schritt 6: Überlebt alles?

```bash
docker rm -f wordpress db
```

Starte beide Container mit denselben Befehlen neu. Ist dein Beitrag noch da?

**Antwort:**

Ja, der Beitrag sollte weiterhin vorhanden sein, da die Daten in den Named Volumes `wp-db-daten` und `wp-dateien` gespeichert werden.

Beim Löschen der Container bleiben die Volumes erhalten. Beim erneuten Erstellen der Container werden dieselben Volumes wieder eingebunden, sodass WordPress auf die bisherigen Daten zugreifen kann.

Auch Benutzerkonten, Einstellungen, Plugins, Themes und hochgeladene Bilder bleiben erhalten.

## Schritt 7: Nachschauen

```bash
docker exec -it db mariadb -uwpuser -pwpgeheim wordpress -e "SELECT post_title FROM wp_posts;"
docker exec wordpress ls /var/www/html/wp-content
```

Findest du deinen Beitrag in der Datenbank?

**Antwort:**

Ja, der erstellte Beitrag sollte mit seinem Titel in der Datenbanktabelle `wp_posts` angezeigt werden.

Der erste Befehl liest mithilfe einer SQL-Abfrage die gespeicherten Titel aus der Datenbank aus.

Der zweite Befehl zeigt den Inhalt des Verzeichnisses `wp-content` im WordPress-Container an.

Dort befinden sich unter anderem folgende Verzeichnisse:

- `plugins` – installierte Erweiterungen
- `themes` – installierte Designs
- `uploads` – hochgeladene Bilder und Dateien, sofern bereits vorhanden

Der Beitrag selbst wird in der Datenbank gespeichert, während beispielsweise hochgeladene Bilder im Dateisystem abgelegt werden.

Lass den Stack laufen, du brauchst ihn gleich zum Vergleich.
