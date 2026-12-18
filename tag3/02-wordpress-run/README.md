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

## Schritt 5: Verstehen

Beantworte mithilfe der Befehle von oben:

1. Welche Variablen müssen bei `db` und `wordpress` zusammenpassen?
2. Warum hat die Datenbank kein `-p`?
3. Woher weiß WordPress, dass die Datenbank unter `db` erreichbar ist?
4. Welche Daten liegen in `wp-db-daten`, welche in `wp-dateien`?

## Schritt 6: Überlebt alles?

```bash
docker rm -f wordpress db
```

Starte beide Container mit denselben Befehlen neu. Ist dein Beitrag noch da?

## Schritt 7: Nachschauen

```bash
docker exec -it db mariadb -uwpuser -pwpgeheim wordpress -e "SELECT post_title FROM wp_posts;"
docker exec wordpress ls /var/www/html/wp-content
```

Findest du deinen Beitrag in der Datenbank?

Lass den Stack laufen, du brauchst ihn gleich zum Vergleich.
