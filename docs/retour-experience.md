# Retour d'expérience

J'ai installé Docker Desktop avec WSL 2 sous Windows, puis pris en main la ligne de commande avec Alpine et Nginx. J'ai ensuite conteneurisé une application PHP/Apache avec un Dockerfile et un HEALTHCHECK, testé un bind mount, déployé l'application avec Docker Compose en deux versions taguées (1.0.0 et 1.1.0), publié ces images sur Docker Hub et effectué un retour arrière vers la 1.0.0.

La principale difficulté a été l'accès au dépôt de paquets Alpine. Dans le conteneur, `apk update` renvoyait « Connection refused » vers cdn.alpinelinux.org, alors que Docker téléchargeait les images sans problème. Pour isoler la cause, j'ai testé le même serveur depuis Windows (échec aussi), puis un autre site depuis un conteneur (succès). Le problème venait donc de mon réseau, qui bloquait ce serveur, et non de Docker. J'ai remplacé le dépôt par le miroir mirrors.edge.kernel.org dans /etc/apk/repositories, et l'installation de curl a fonctionné.

Deuxième incident : le premier envoi de la version 1.0.0 vers Docker Hub a échoué par dépassement de délai sur une couche volumineuse. La relance a réussi, car les couches déjà envoyées n'ont pas été retransmises.

Je retiens la différence entre une image et un conteneur, entre COPY (le code est figé dans l'image) et le bind mount (le code de l'hôte est vu en direct), et l'intérêt des tags explicites : le rollback se fait en changeant une variable, sans reconstruire. Il ne faut jamais relancer avec --build lors d'un rollback.

Comme amélioration, je pourrais automatiser la construction et la publication des images avec le pipeline Jenkins de la semaine 2, déclenché par un tag Git v*.
