# Procédure de déploiement

Toutes les commandes sont lancées dans PowerShell, depuis le dossier `C:\docker-tp-php`.

## 1. Lancement

```powershell
Copy-Item .env.example .env        # APP_VERSION=1.0.0, APP_PORT=8080
docker compose up -d
docker compose ps
```

Attendu : le conteneur `tp-php-web-1` est « Up » puis « (healthy) », avec `0.0.0.0:8080->80/tcp`. La page http://localhost:8080 affiche « Version applicative : 1.0.0 ».

## 2. Diagnostic

```powershell
docker compose ps                                   # état et santé
docker compose logs web                             # journaux Apache
docker inspect (docker compose ps -q web) --format "{{json .State.Health}}"
docker port (docker compose ps -q web)
Invoke-RestMethod http://localhost:8080/health.php  # status = ok
Invoke-RestMethod http://localhost:8080/info.php    # version en cours
```

Si le port 8080 est déjà pris, changer `APP_PORT` dans `.env`.

## 3. Mise à jour vers 1.1.0

```powershell
docker build -t mon-app-php:1.1.0 .
$env:APP_VERSION="1.1.0"
docker compose up -d
docker compose ps                                   # IMAGE = mon-app-php:1.1.0
docker inspect --format "{{.Config.Image}} {{.Image}}" (docker compose ps -q web)
docker image ls mon-app-php                         # tags 1.0.0 et 1.1.0
```

Publication sur Docker Hub :

```powershell
$DockerUser = "aaaky"
docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
docker login --username $DockerUser    # jeton d'accès saisi à l'invite
docker push "$DockerUser/mon-app-php:1.0.0"
docker push "$DockerUser/mon-app-php:1.1.0"
docker logout
```

## 4. Rollback vers 1.0.0

```powershell
$env:APP_VERSION="1.0.0"
docker compose up -d                   # SANS --build
docker compose ps                      # IMAGE = mon-app-php:1.0.0
Invoke-RestMethod http://localhost:8080/info.php
Remove-Item Env:APP_VERSION
```

L'image réellement exécutée se lit dans la colonne IMAGE de `docker compose ps` et dans `info.php` (champ version). On n'utilise pas `--build` : Compose reconstruirait l'image taguée 1.0.0 à partir du code actuel (celui de la 1.1.0) et le rollback ne reviendrait pas à l'ancienne version. Le rollback est rapide car l'image 1.0.0 existe déjà, localement et sur Docker Hub.

## 5. Nettoyage

```powershell
docker compose down
docker image prune -f
docker system df
```

On évite `docker system prune -a`, qui supprimerait aussi les images 1.0.0 et 1.1.0 nécessaires au rollback.
