# Quiz Tag 1

1. Was teilen sich alle Container auf einem Rechner?
   - [x ] Den Arbeitsspeicher eines gemeinsamen Gastsystems
   - [x ] Den Kernel des Host-Betriebssystems
   - [x ] Eine gemeinsame IP-Adresse
   - [ ] Ein gemeinsames Image

# 2. Was ist Docker Hub?

Docker Hub ist eine zentrale Online-Plattform (Registry), auf der Docker-Images gespeichert, heruntergeladen und veröffentlicht werden können.

# 3. Welches Image lädt `docker pull nginx` herunter? Schreib den vollständigen Namen mit Tag.

`docker.io/library/nginx:latest`

Wird kein Tag angegeben, verwendet Docker automatisch den Tag „latest“.

# 4. Was ist der Unterschied zwischen einem Image und einem Container?

Ein Image ist eine schreibgeschützte Vorlage, die eine Anwendung und alle benötigten Abhängigkeiten enthält.

Ein Container ist eine aus einem Image erstellte Instanz, die gestartet, gestoppt und gelöscht werden kann.

Merksatz: Image = Bauplan, Container = daraus erstelltes Gebäude.

# 5. Was zeigt `docker ps -a`, das `docker ps` nicht zeigt?

- `docker ps` zeigt nur aktuell laufende Container.
- `docker ps -a` zeigt alle Container, einschließlich gestoppter und beendeter Container.

# 6. Warum sollte man in Anleitungen und Skripten immer einen festen Tag angeben?

Ein fester Versions-Tag sorgt für eine bessere Reproduzierbarkeit und verhindert unerwartete Versionswechsel.

Dadurch lassen sich folgende Probleme vermeiden:

- Kompatibilitätsprobleme
- Unerwartete Änderungen
- Fehlerhafte Konfigurationen
- Unterschiedliche Softwareversionen

Beispiel: `nginx:1.27.3` statt `nginx:latest`

# 7. Was bedeutet „alpine“ in `nginx:1.27-alpine`?

„alpine“ bedeutet, dass das Image auf der Linux-Distribution Alpine Linux basiert.

Vorteile:

- Geringere Image-Größe
- Weniger Speicherplatzbedarf
- Schnellere Downloads
- Weniger vorinstallierte Pakete

# 8. Nenne einen Grund, warum Container schneller starten als virtuelle Maschinen.

Container nutzen den Kernel des Host-Betriebssystems und müssen deshalb kein eigenes vollständiges Betriebssystem hochfahren.

Dadurch können sie häufig innerhalb weniger Sekunden oder sogar Millisekunden starten.
