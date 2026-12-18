# docker run: Vordergrund, Hintergrund, Namen, Logs

## Aufgabe 1: Vordergrund

```bash
docker run nginx:1.27
```

1. Was passiert im Terminal? Kannst du noch Befehle eingeben?
2. Beende den Container mit Strg+C.
3. Prüfe mit `docker ps -a`: Welchen Namen hat Docker dem Container gegeben?

## Aufgabe 2: Hintergrund mit -d

```bash
docker run -d nginx:1.27
docker ps
```

1. Was gibt Docker nach dem Start aus?
2. Starte noch zwei weitere Container mit demselben Befehl. Wie viele laufen jetzt?
3. Wie unterscheidest du die Container ohne eigenen Namen?

## Aufgabe 3: Eigene Namen mit --name

```bash
docker run -d --name webserver1 nginx:1.27
docker run -d --name webserver1 nginx:1.27
```

1. Was passiert beim zweiten Befehl? Lies die Fehlermeldung.
2. Starte einen zweiten Container mit dem Namen `webserver2`.

## Aufgabe 4: Logs lesen

```bash
docker logs webserver1
docker logs -f webserver1
```

1. Was zeigt `docker logs`?
2. Was ist bei `-f` anders? Beende mit Strg+C. Läuft der Container danach noch?

## Aufgabe 5: Interaktiv mit -it

```bash
docker run -it alpine:3.20 sh
```

Du bist jetzt in einer Shell im Container. Probiere aus:

```sh
cat /etc/os-release
ls /
hostname
exit
```

1. Welches Betriebssystem meldet der Container?
2. Prüfe mit `docker ps -a`: Läuft der Container nach `exit` noch?
3. Was bedeuten `-i` und `-t` einzeln? Lies nach mit `docker run --help`.

## Aufgabe 6: Automatisch aufräumen mit --rm

```bash
docker run --rm alpine:3.20 echo "Hallo aus dem Container"
docker ps -a
```

1. Taucht der Container in der Liste auf?
2. Für welche Art von Aufgaben ist `--rm` praktisch?

## Aufgabe 7: Aufräumen

1. Zeig alle Container an, auch gestoppte.
2. Lösche alle Container aus dieser Aufgabe.
3. Was macht `docker container prune`? Probier es aus.
