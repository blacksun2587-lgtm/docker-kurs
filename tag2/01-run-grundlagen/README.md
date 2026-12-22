# docker run: Vordergrund, Hintergrund, Namen, Logs

## Aufgabe 1: Vordergrund

docker run nginx:1.27

1. Was passiert im Terminal? Kannst du noch Befehle eingeben?

   **Antwort:** Der Container läuft im Vordergrund und zeigt seine Protokollausgaben an. Weitere Shell-Befehle können in diesem Terminal währenddessen nicht ausgeführt werden.

2. Beende den Container mit Strg+C.

   **Antwort:** Mit Strg+C wird der Hauptprozess beendet und der Container gestoppt.

3. Prüfe mit `docker ps -a`: Welchen Namen hat Docker dem Container gegeben?

   **Antwort:** Docker vergibt automatisch einen zufälligen Namen, beispielsweise `happy_einstein`. Der tatsächliche Name steht in der Spalte NAMES.

## Aufgabe 2: Hintergrund mit -d

docker run -d nginx:1.27 docker ps

1. Was gibt Docker nach dem Start aus?

   **Antwort:** Docker gibt die vollständige Container-ID aus. Der Container läuft im Hintergrund und das Terminal ist wieder verfügbar.

2. Starte noch zwei weitere Container mit demselben Befehl. Wie viele laufen jetzt?

   **Antwort:** Es laufen jetzt drei neu gestartete Nginx-Container.

3. Wie unterscheidest du die Container ohne eigenen Namen?

   **Antwort:** Anhand ihrer eindeutigen Container-ID oder der automatisch von Docker vergebenen Namen.

## Aufgabe 3: Eigene Namen mit --name

docker run -d --name webserver1 nginx:1.27 docker run -d --name webserver1 nginx:1.27

1. Was passiert beim zweiten Befehl? Lies die Fehlermeldung.

   **Antwort:** Docker gibt eine Fehlermeldung (Conflict) aus, da der Name `webserver1` bereits vergeben ist. Jeder Container muss einen eindeutigen Namen besitzen.

2. Starte einen zweiten Container mit dem Namen `webserver2`.

   **Antwort:** `docker run -d --name webserver2 nginx:1.27`

## Aufgabe 4: Logs lesen

docker logs webserver1 docker logs -f webserver1

1. Was zeigt `docker logs`?

   **Antwort:** Der Befehl zeigt die bisherigen Protokollausgaben des Containers, beispielsweise Startmeldungen, Fehlermeldungen und Zugriffsprotokolle.

2. Was ist bei `-f` anders? Beende mit Strg+C. Läuft der Container danach noch?

   **Antwort:** Mit `-f` (Follow) werden neue Protokollausgaben fortlaufend in Echtzeit angezeigt. Strg+C beendet lediglich die Live-Anzeige. Der Container läuft weiterhin im Hintergrund.

## Aufgabe 5: Interaktiv mit -it

docker run -it alpine:3.20 sh

Du bist jetzt in einer Shell im Container. Probiere aus:

cat /etc/os-release ls / hostname exit

1. Welches Betriebssystem meldet der Container?

   **Antwort:** Alpine Linux in der Version 3.20.x.

2. Prüfe mit `docker ps -a`: Läuft der Container nach `exit` noch?

   **Antwort:** Nein, der Container wird gestoppt, da die Shell sein Hauptprozess ist. Er wird mit dem Status Exited angezeigt.

3. Was bedeuten `-i` und `-t` einzeln? Lies nach mit `docker run --help`.

   **Antwort:**
   - `-i` (Interactive) hält die Standardeingabe geöffnet und ermöglicht Eingaben.
   - `-t` (TTY) stellt ein virtuelles Terminal bereit.
   - `-it` ermöglicht zusammen die interaktive Bedienung des Containers.

## Aufgabe 6: Automatisch aufräumen mit --rm

docker run --rm alpine:3.20 echo "Hallo aus dem Container" docker ps -a

1. Taucht der Container in der Liste auf?

   **Antwort:** Nein, durch `--rm` wird der Container nach seiner Beendigung automatisch gelöscht. Das verwendete Image bleibt erhalten.

2. Für welche Art von Aufgaben ist `--rm` praktisch?

   **Antwort:** Für einmalige Befehle, Tests, temporäre Aufgaben und kurze Skripte, bei denen der Container anschließend nicht mehr benötigt wird.

## Aufgabe 7: Aufräumen

1. Zeig alle Container an, auch gestoppte.

   **Antwort:** `docker ps -a`

2. Lösche alle Container aus dieser Aufgabe.

   **Antwort:**

   `docker rm -f webserver1 webserver2`

   `docker rm -f ID1 ID2 ID3 ID4 ID5`

   Die Platzhalter ID1 bis ID5 müssen durch die tatsächlichen Container-IDs der übrigen fünf Container ersetzt werden.

3. Was macht `docker container prune`? Probier es aus.

   **Antwort:** Der Befehl löscht nach einer Sicherheitsabfrage alle gestoppten Container auf dem Docker-Host. Auch gestoppte Container aus anderen Aufgaben werden gelöscht. Laufende Container und Images bleiben erhalten.
