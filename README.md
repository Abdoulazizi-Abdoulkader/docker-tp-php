# TP Docker PHP/Apache — Activité S3 D-CLIC DevOps

Auteur : ABDOULAZIZI YAFOUZA Abdoul-Kader — Formation D-CLIC DevOps (OIF), semaine 3.

## Description

Petite application PHP servie par Apache dans un conteneur Docker. Elle expose trois pages : `/` (page d'accueil avec la version applicative), `/info.php` (informations non sensibles en JSON) et `/health.php` (état de santé utilisé par le HEALTHCHECK). Le TP montre la construction de deux versions (1.0.0 et 1.1.0), leur publication sur Docker Hub, le déploiement avec Docker Compose et le retour arrière (rollback) vers 1.0.0.

## Prérequis

- Windows 10/11 64 bits, virtualisation activée
- WSL 2
- Docker Desktop 4.103.0 (moteur Docker 29.10.2), contexte `desktop-linux`

## Structure du dépôt

```
docker-tp-php/
├── index.php
├── info.php
├── health.php
├── Dockerfile
├── .dockerignore
├── compose.yaml
├── .env.example
├── .gitignore
├── README.md
├── docs/
│   ├── procedure-deploiement.md
│   └── retour-experience.md
└── preuves/
    ├── 01-docker-windows.png
    ├── 02-image-1-0.png
    ├── 03-version-1-1.png
    ├── 04-registre.png
    └── 05-rollback.png
```

## Lancement rapide

```powershell
Copy-Item .env.example .env
docker compose up -d
docker compose ps
```

Les images sont publiques sur Docker Hub ; pour les récupérer sans les reconstruire :

```powershell
docker pull aaaky/mon-app-php:1.0.0
docker pull aaaky/mon-app-php:1.1.0
```

URL de test :
- http://localhost:8080/
- http://localhost:8080/info.php
- http://localhost:8080/health.php

## Versions et images

| Version | Image locale | Image Docker Hub | Changement visible |
|---|---|---|---|
| 1.0.0 | mon-app-php:1.0.0 | aaaky/mon-app-php:1.0.0 | Version initiale (accueil, info.php, health.php) |
| 1.1.0 | mon-app-php:1.1.0 | aaaky/mon-app-php:1.1.0 | Sous-titre « Nouvelle version » sur la page d'accueil |

Lien Docker Hub : https://hub.docker.com/r/aaaky/mon-app-php

## Mise à jour et rollback

La version déployée est choisie par la variable `APP_VERSION` (fichier `.env` ou variable d'environnement), utilisée dans `compose.yaml` pour le tag de l'image. Mise à jour : `APP_VERSION=1.1.0` puis `docker compose up -d`. Rollback : `APP_VERSION=1.0.0` puis `docker compose up -d`, sans `--build`. Détail dans [docs/procedure-deploiement.md](docs/procedure-deploiement.md).

## Arrêt et nettoyage

```powershell
docker compose down
docker image prune -f
docker system df
```

## Preuves

| Fichier | Ce qu'il montre |
|---|---|
| preuves/01-docker-windows.png | `docker version` (client Windows, serveur Linux) et hello-world |
| preuves/02-image-1-0.png | Page en 1.0.0, conteneur healthy, `health.php` = ok |
| preuves/03-version-1-1.png | Page en 1.1.0, `docker compose ps`, les deux tags locaux, `health.php` |
| preuves/04-registre.png | Onglet Tags de aaaky/mon-app-php sur Docker Hub (1.0.0 et 1.1.0) |
| preuves/05-rollback.png | Page revenue en 1.0.0 et `docker compose ps` sur mon-app-php:1.0.0 |

## Sécurité

- Le fichier `.env` n'est pas versionné (`.gitignore`) ; seul `.env.example` est fourni.
- La connexion à Docker Hub s'est faite avec un jeton d'accès personnel saisi à l'invite de `docker login`, suivie de `docker logout`. Aucun jeton ni mot de passe n'apparaît dans les fichiers ni dans les captures.
- `info.php` n'affiche que des informations non sensibles (pas de `phpinfo()`).

## Retour d'expérience

Voir [docs/retour-experience.md](docs/retour-experience.md).


Dépôt GitHub : https://github.com/Abdoulazizi-Abdoulkader/docker-tp-php