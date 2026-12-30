# Journal de la séance 6 : Docker

|                                  |                                                  |
| :------------------------------- | :----------------------------------------------- |
| **Numéro ETU**                   | ETU003193                                        |
| **Nom et prénom**                | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                         | 30 décembre 2026                                 |
| **Durée réelle**                 | 4 heures                                         |
| **Dépôt public**                 | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**         | `journal/seance-06/journal-seance-06.md`         |
| **Dernier commit**               | 75ba84b06e9c365a145b2af8bdcdcc188d62af82         |
| **Système et version de Docker** | Ubuntu 24, docker 29.4.1,                        |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                               | 1   | 2   | 3   | 4   |
| :------------------------------------------------------- | :-- | :-- | :-- | :-- |
| Lancer et arrêter un conteneur                           | ☐   | x   | ☐   | ☐   |
| Lire un `Dockerfile`                                     | ☐   | ☐   | x   | ☐   |
| Écrire un fichier Docker Compose                         | x   | ☐   | ☐   | ☐   |
| Utiliser un volume pour conserver des données            | x   | ☐   | ☐   | ☐   |
| Configurer une application par variables d'environnement | ☐   | x   | ☐   | ☐   |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
```bash
docker --version
Docker version 29.4.1, build 055a478
#créer un conteneur à partir de l'image hello-world(la télécharge s'il n'existe pas encore)
docker run --rm hello-world

Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/
 
 # créer un conteneur à partir de l'image php:8.3-cli(la télecharge s'il n'existe pas encore) et lance la commande php -v pour savoir la version de php et supprime automatiquement le conteneur dès qu'il s'arrête. 
docker run --rm php:8.3-cli php -v 
Unable to find image 'php:8.3-cli' locally
8.3-cli: Pulling from library/php
7f268cb208f4: Pull complete 
95e67d9a68c4: Pull complete 
0c512769c254: Pull complete 
57f08b5e6e72: Pull complete 
f6cd98373707: Pull complete 
03387bf029d0: Pull complete 
b07f20d7dfa7: Pull complete 
2353db6fb655: Pull complete 
729e5e614fa5: Pull complete 
fd426132cc46: Pull complete 
Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies
    
docker run --rm php:8.3-cli php -m
#créer un conteneur à partir de l'image php:8.3-cli(la télecharge s'il n'existe pas encore) et lance la commande php -m pour lister les modules installés dans php et supprime automatiquement le conteneur dès qu'il s'arrête.
[PHP Modules]
Core
ctype
curl
date
dom
fileinfo
filter
hash
iconv
json
libxml
mbstring
mysqlnd
openssl
pcre
PDO
pdo_sqlite
Phar
posix
random
readline
Reflection
session
SimpleXML
sodium
SPL
sqlite3
standard
tokenizer
xml
xmlreader
xmlwriter
Zend OPcache
zlib

[Zend Modules]
Zend OPcache

docker images
# liste de tous les images
                                                                                                                                                                            i Info →   U  In Use
IMAGE                                        ID             DISK USAGE   CONTENT SIZE   EXTRA
01-tp-php-mysql-docker-web:latest            cec34b1b943e        706MB          175MB        
2-crud-app:latest                            dc5f01599ae7        975MB          241MB        
4-optmisiation_e-commerce-web:latest         f73873129e1f        513MB          130MB        
actualite-web:latest                         98749b9c3ba0        990MB          235MB        
apache/airflow:2.10.5-python3.12             6499a680a934       2.13GB          434MB        
apirestetudiant-frontend:latest              bf58be0f9ea3       81.5MB         23.1MB        
apirestetudiant-spring-app:latest            1617627e3479        724MB          240MB        
backend-app:latest                           e84d47659256       1.71GB          418MB        
chesspongejb-wildfly:latest                  7e472c32c05b       1.29GB          474MB        
chessponggameserver-gameserver:latest        a59815b79134        277MB         77.3MB        
clouds5-app:latest                           09a2b6c1a114       1.92GB          456MB        
clouds5-frontend:latest                      c3a658d45a24         96MB         26.7MB        
deviseejb-wildfly-ejb:latest                 9f983a8dccc5       1.31GB          482MB        
deviseejb-wildfly:latest                     475ea958256d       1.28GB          470MB        
docker/welcome-to-docker:latest              c4d56c24da4f       22.2MB         6.03MB        
eclipse-temurin:17-jdk                       7ae04083f881        634MB          198MB        
hello-world:latest                           54e66cc1dd1f       20.3kB         3.96kB    U   
jboss/wildfly:latest                         35320abafdec       1.17GB          401MB        
job_airflow-backend:latest                   5b35b46e5d43        287MB         68.6MB        
job_airflow-frontend:latest                  6e9047473943        553MB          114MB        
maptiler/tileserver-gl:latest                0472aa881c99       1.66GB          380MB        
mcr.microsoft.com/dotnet/sdk:8.0             8f710c2f7f3e        1.2GB          316MB        
mcr.microsoft.com/mssql/server:2022-latest   ba4c8329f48f        593MB          593MB        
mongo:7                                      82db6c6c8103       1.13GB          280MB        
my-app-app:latest                            981c406b311d        975MB          241MB        
my-app:latest                                3c2c1ff237cd        815MB          199MB        
mysql:5.6                                    20575ecebe62        422MB          103MB        
mysql:8                                      6e60ad6d61d8       1.07GB          237MB        
mysql:8.0                                    64756cc92f70       1.07GB          232MB        
nginx:1.25                                   a484819eb602        273MB           71MB        
nginx:latest                                 553f64aecdc3        225MB         59.8MB        
node:latest                                  6d362f0df704       1.62GB          406MB        
php:8.1-apache                               6086751dcb33        706MB          175MB        
php:8.3-cli                                  19b402dd653a        743MB          181MB        
postgres:15-alpine                           1d1095b05031        392MB          109MB        
postgres:16-alpine                           16bc17c64a57        395MB          110MB        
restmongo-restmongo:latest                   5c7f94b81eab        694MB          226MB        
wildfly-ejb-app:latest                       b17c5ba3f345       1.17GB          401MB      

docker ps -a
# liste des conteneurs arrêtés
CONTAINER ID   IMAGE                                        COMMAND                  CREATED        STATUS                      PORTS     NAMES
0bf774164d56   hello-world                                  "/hello"                 22 hours ago   Exited (0) 22 hours ago               zen_lehmann
026ed6956a84   mcr.microsoft.com/mssql/server:2022-latest   "/opt/mssql/bin/laun…"   3 months ago   Exited (137) 3 months ago             sqlserver2022
 
 docker run --rm -v "$(pwd)":/app -w /app composer:2 install
Composer could not detect the root package (etu003193/pret-materiel) version, defaulting to '1.0.0'. See https://getcomposer.org/root-version
Installing dependencies from lock file (including require-dev)
Verifying lock file contents can be installed on current platform.
Package operations: 1 install, 0 updates, 0 removals
  - Downloading flightphp/core (v3.19.6)
  - Installing flightphp/core (v3.19.6): Extracting archive
Generating autoload files

docker run --rm -v "$(pwd)":/app -w /app php:8.3-cli php tests/modeles.php
OK      tous() retourne les 4 équipements du schéma
OK      tous('Vidéoprojecteur') retourne 1 équipement
OK      tous(' OR '1'='1) retourne 0 équipement
OK      trouver(1) retourne l'équipement VP-001
OK      trouver(999999) retourne null
OK      disponibles() retourne 2 équipements (VP-001, RP-003)
OK      valider() accepte un cas valide
OK      valider() rejette un email invalide
OK      valider() rejette un équipement déjà prêté (PC-014)
OK      validerRetour() échec date retour > 14 jours
OK      enregistrer() réussit sur VP-001 disponible
OK      enregistrer() passe l'équipement à 'Prêté'
OK      rendre() réussit sur le prêt en cours de VP-001
OK      rendre() remet l'équipement à 'Disponible'

✅ Tous les tests passent.
```


---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées                                                          | Difficulté rencontrée | Solution trouvée |
| :---- | :----- | :------------------------------------------------------------------------- | :-------------------- | :--------------- |
| 13h   | 1      | exécution des commandes                                                    |                       |                  |
| 14h   | 2      | configuration du fichier Dockerfile et build de l'application              |                       |                  |
| 15h   | 3      | ajout du fichier docker-compose.yml et modification des fichiers concernés |                       |                  |
| 16h   | 4      | test des commandes docker compose down et docker compose down -v           |                       |                  |
| 16h15 | 5      | modification du composer.json et re build de l'application                 |                       |                  |
| 19h   | 6      | multi staging                                                              |                       |                  |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm signifie supprimer automatiquement le container dès qu'il s'arrête
> `-v` (_volume_) relie un dossier de ta machine (l'hôte) à un dossier du conteneur — les fichiers sont **partagés en temps réel** entre les deux : ce que le conteneur écrit apparaît sur ta machine, et inversement.
> Le conteneur embarque sa propre version de PHP (celle de l'image `composer:2` ou `php:8.3-cli`) dans un système de fichiers isolé . Il n'utilise pas le PHP de la machine hôte. Les deux versions coexistent sans conflit, chacune dans son environnement

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : Car ce sont les fichiers qui contiennent les dépendances que le projet a besoin pour fonctionner, donc il faut télécharger les dépendances avant de lancer le projet et les mettre en cache
> Les dépendances et les images ne sont plus téléchargés car Docker les a mis en cache
> Pour éviter d'exposer des fichiers sensibles et que le client voient juste index.php et rien d'autres comme dans les autres séances

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Pour éviter qu'à on doit tout rebuilder(même code utiliser pour tous les environnements prod, preprod et test mais les variables changent) mais seulement configurer l'environnement. Ensuite ne pas divulger des informations sensibles telles que les mots de passe ou bien les clés api
> `docker compose down` arrête le conteneur tandis `docker compose down -v` arrête le conteneur en supprimant tout les volumes(bases de données)


**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : 
> ```bash
> docker volume inspect seance-06_donnees
> [
>     {
>         "CreatedAt": "2026-12-30T13:17:01Z",
>         "Driver": "local",
>         "Labels": {
>             "com.docker.compose.config-hash": "aeec088c9ae899ace265c4bea5ab064bd630a7a276d96922be97c0b30d83edd2",
>             "com.docker.compose.project": "seance-06",
>             "com.docker.compose.version": "2.39.2",
>             "com.docker.compose.volume": "donnees"
>         },
>         "Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data",
>         "Name": "seance-06_donnees",
>         "Options": null,
>         "Scope": "local"
>     }
> ]```
> La base de données et les fichiers de configurations s'il en existe méritent d'être dans des volumes 
> 

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : à chaque modification, `composer install` sera alors reéxecuter car elle vient après COPY . .  la suite sera relancer car c'est une chaîne 

---

## 3\. Vérifications de l'application conteneurisée

| Test                                                                             | Résultat observé                                          | Conforme à l'attendu ? |
| :------------------------------------------------------------------------------- | :-------------------------------------------------------- | :--------------------- |
| `docker compose up --build` : application accessible sur `http://localhost:8080` | application opérationnelle sur le port 8080 de ma machine | oui                    |
| Logs du premier démarrage : création de la base                                  | Première exécution : création de la base                  | oui                    |
| Logs d'un second démarrage : pas de recréation                                   | pas de nouvelle base créée                                | oui                    |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ?    | prêt encore présent                                       | oui                    |
| `docker compose down -v` puis `docker compose up` : état de la base              | la base n'existe plus et est recréée au prochaine build   | oui                    |
| Application lancée sans Docker (`php -S localhost:8000 -t public`)               | application qui marche sur 8080                           | oui                    |
| `php tests/modeles.php` sur la machine hôte                                      | tous les testes marchent                                  | oui                    |

---

## 4\. Expériences A et B (parties 4 et 5\)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :  avec volume  `down` le prêt existe encore mais  avec `down -v` le prêt n'est plus là car le volume a été supprimé
- **Expérience B : durée de la 2e construction sans modification** :  rapide, 5 secondes car aucun fichier n'a été modifié et les images sont mises en cache
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :  
	- une vue: couche recalculée : **`COPY . .`** et la suite(**`RUN composer dump-autoload --optimize …`**, **`COPY docker/entrypoint.sh`**,**`RUN chmod +x …`**, ...)
	- composer.jsonla couche des dépendances a été recalculées car l'on a modifié le fichier qui les configure. Voici les couches modifiées : 
COPY composer.json
RUN composer install
COPY . . 
RUN dump-autoload   
COPY entrypoint
RUN chmod
EXPOSE / ENTRYPOINT / CMD 
- **Expérience B : taille de l'image et couche la plus lourde** : taille de l'image la plus lourde  mcr.microsoft.com/mssql/server:2022-latest 593MB
  La couche la plus lourde : `RUN |1 ARG_MSSQL_PID=developer /bin/sh -c tar -h --no-same-owner -xf /install.tar` 1.39 GB
  ```bash
  docker history mcr.microsoft.com/mssql/server:2022-latest --format "{{.Size}}\t{{.CreatedBy}}" --no-trunc | sort -hr
233MB	RUN |1 ARG_MSSQL_PID=developer /bin/sh -c EXTRA_APT_PACKAGES="" /tmp/install.sh # buildkit
87.5MB	/bin/sh -c #(nop) ADD file:d025507456f1d7d19195885b1c02a346454d60c9348cbd3be92431f2d7e2666e in / 
1.39GB	RUN |1 ARG_MSSQL_PID=developer /bin/sh -c tar -h --no-same-owner -xf /install.tar # buildkit
0B	USER mssql
0B	LABEL vendor=Microsoft com.microsoft.product=Microsoft SQL Server com.microsoft.version=16.0.4265.3
0B	EXPOSE [1433/tcp]
0B	ENV MSSQL_RPC_PORT=135
0B	ENV MSSQL_PID=developer
0B	ENV CONFIG_EDGE_BUILD=
0B	ENTRYPOINT ["/opt/mssql/bin/launch_sqlservr.sh"]
0B	CMD ["/opt/mssql/bin/sqlservr"]
0B	/bin/sh -c #(nop)  LABEL org.opencontainers.image.version=22.04
0B	/bin/sh -c #(nop)  LABEL org.opencontainers.image.ref.name=ubuntu
0B	/bin/sh -c #(nop)  CMD ["/bin/bash"]
0B	/bin/sh -c #(nop)  ARG RELEASE
0B	/bin/sh -c #(nop)  ARG LAUNCHPAD_BUILD_ARCH
0B	ARG ARG_MSSQL_PID=developer

  ```

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  10 minutes
- **Prompt envoyé** :  à quoi sert l'option --rm et -v ?
- **Réponse retenue (résumé)** :  **`--rm`** supprime automatiquement le conteneur dès qu'il s'arrête — sans lui, le conteneur reste en `Exited` dans `docker ps -a` et il faut `docker rm` à la main. **`-v <hôte>:<conteneur>`** monte un dossier de la machine hôte dans le conteneur : les fichiers sont partagés en temps réel. Combiné avec **`-w /app`** (répertoire de travail), `docker run --rm -v "$(pwd)":/app -w /app composer:2 install` exécute `composer install` dans un conteneur isolé mais installe `vendor/` dans ton dossier local → tu récupères les dépendances chez toi sans installer PHP/Composer sur ta machine.
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : `rm` nettoie le conteneur après usage, `-v` relie un dossier de la machine au conteneur (les fichiers circulent dans les deux sens) — combinés avec `-w`, ils permettent de faire tourner un outil (Composer, PHP…) dans un conteneur isolé **tout en écrivant le résultat chez soi**.

### Échange n° 2

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** :  10 minutes
- **Prompt envoyé** :  Comment écrire un service sur docker et avoir l'environnement sur php ?  Donne des exemples complets pour ces fichiers concernés et les modifications à effectuer dans le DockerFile
- **Réponse retenue (résumé)** :  
  - **`docker-compose.yml`** : service `web` avec `build: .`, `ports: - "8080:80"` (hôte:conteneur), `environment: DB_FILE: /var/www/html/data/pret.sqlite` (injecté comme var d'env), `volumes: - donnees:/var/www/html/data` (volume **nommé** pour persister la base), et déclaration `volumes: donnees:` au top-level.
    
- **`Dockerfile`** : `EXPOSE 80`
    
- **`config/config.php`** : lire `DB_FILE` via **`getenv('DB_FILE')`** avec fallback sur `RACINE . '/data/pret.sqlite'` (valeur par défaut de la séance 5), en gardant `if (!defined('DB_FILE'))` pour la compatibilité avec `tests/modeles.php`.
    
- **`docker/entrypoint.sh`** : utiliser `$DB_FILE` (variable d'env) au lieu du chemin codé en dur pour tester l'existence de la base.
    
- **Lancement** : `docker compose up --build` → `http://localhost:8080`, base persistée dans le volume nommé `donnees` (survit à `docker compose down`, supprimé par `down -v`).
  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : Docker Compose relie les pièces (image, port, env, volume) en un seul fichier — `getenv('DB_FILE')` dans `config.php` fait le pont entre l'**environnement du conteneur** et la **config PHP**, et un **volume nommé** garantit que la base SQLite survit aux redémarrages sans dépendre d'un chemin local.
### Échange n° 3

- **Partie / niveau** :  partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** :  10 minutes
- **Prompt envoyé** :  différence entre le dockerfile et docker-compose.yml ?
- **Réponse retenue (résumé)** :Le **Dockerfile** est une suite d'**instructions** (`FROM`, `RUN`, `COPY`, `ENV`, `EXPOSE`, `ENTRYPOINT`, `CMD`…) qui **construit une image** (le « moule ») — commande `docker build` ou `docker compose build`. Le **`docker-compose.yml`** est un fichier **YAML déclaratif** qui **orchestre des conteneurs** à partir d'images (construites ou tirées) : il déclare les **services**, les **ports** mappés (`ports:`), les **volumes**, les **variables d'environnement** (`environment:`), les réseaux, les dépendances entre services (`depends_on`) — commande `docker compose up`. Dans le projet : le Dockerfile installe PHP + Apache + Composer + copie le code + configure Apache ; le compose lance un service `web` depuis cette image avec `ports: "8080:80"`, `DB_FILE` en env, et un volume nommé `donnees`. **`docker compose up --build`** enchaîne les deux (build via le Dockerfile puis up via le compose).
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : le **Dockerfile** construit **une image** (instructions → moule), le **compose** orchestre **des conteneurs** à partir d'images (services, ports, volumes, env → plan de lancement) — les deux sont **complémentaires** et `docker compose up --build` enchaîne build + up en une commande.
### Échange n° 4

- **Partie / niveau** :  partie 6, niveau 3
- **Essai seul avant le prompt (durée, résultat)** :  10 minutes
- **Prompt envoyé** :  comment fonctionne le multistaging ?
- **Réponse retenue (résumé)** :Un **multi-stage build** = un Dockerfile avec **plusieurs instructions `FROM`** → plusieurs **stages** (étapes) successifs. Chaque stage a sa **propre image de base** et son propre système de fichiers, mais **seul le dernier stage** produit l'image finale. On **copie des fichiers d'un stage à l'autre** avec **`COPY --from=<nom_ou_index> <source> <destination>`** — cela permet de **récupérer uniquement le résultat** d'un stage précédent (ex : `vendor/` installé par Composer) **sans** embarquer les outils qui ont servi à le produire. **Pattern classique** : stage 1 `builder` (`FROM composer:2 AS builder`) qui installe les dépendances + prépare `/app`, puis stage 2 `runtime` (`FROM php:8.3-apache`) qui fait `COPY --from=builder /app /var/www/html` → l'image finale contient **le code + `vendor/`**, mais **ni Composer ni Git** (restés dans le stage `builder`). Bénéfices : image **plus légère** (~100 Mo en moins), **surface d'attaque réduite** (pas d'outils de build au runtime), **démarrage plus rapide**. On peut cibler un stage précis avec `docker build --target builder` pour **déboguer** le stage intermédiaire (sinon, une erreur dans le stage 1 est peu visible dans le stage 2).
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : un multi-stage build, c'est plusieurs `FROM` dans le même Dockerfile. Le dernier stage devient l'image finale, et **`COPY --from=<stage>`** permet de récupérer uniquement le résultat (code + `vendor/`) d'un stage précédent sans embarquer les outils de build pour avoir une image plus légère

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Cause trouvée                                  | Correction             | Comment l'éviter                                                                          |
| :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--------------------------------------------- | :--------------------- | :---------------------------------------------------------------------------------------- |
| ```<br>Exception : Erreur lors de l'ajout du prêt : SQLSTATE[HY000]: General error: 8 attempt to write a readonly database<br>/var/www/html/app/Models/Pret.php:132<br><br>#0 /var/www/html/app/Controllers/PretController.php(46): App\Models\Pret::enregistrer(Array)<br>#1 /var/www/html/vendor/flightphp/core/flight/core/Dispatcher.php(344): App\Controllers\PretController->enregistrer()<br>#2 /var/www/html/vendor/flightphp/core/flight/Engine.php(659): flight\core\Dispatcher->execute(Array, Array)<br>#3 /var/www/html/vendor/flightphp/core/flight/core/FilteredCallable.php(52): flight\Engine->_start()<br>#4 /var/www/html/vendor/flightphp/core/flight/core/Dispatcher.php(105): flight\core\FilteredCallable->__invoke()<br>#5 /var/www/html/vendor/flightphp/core/flight/Engine.php(149): flight\core\Dispatcher->run('start', Array)<br>#6 /var/www/html/vendor/flightphp/core/flight/Flight.php(122): flight\Engine->__call('start', Array)<br>#7 /var/www/html/public/index.php(13): Flight::__callStatic('start', Array)<br>#8 {main}<br>``` | permission non accordé à l'écriture du fichier | accord des permissions | bien vérifier les droits d'écriture sur l'environnement car Docker utilise un noyau Linux |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  modification du DockerFile
- **Résultat** (captures dans `journal/seance-06/captures/`) :  
- **Limites constatées** : Un stage dépend d'un ancien stage s'il utilise `COPY --from=` entre eux, donc si un échoue alors le build s'arrête

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre une image et un conteneur**
L' image est un modèle construit par le Dockerfile, stocké en couches qui décrit le système de fichiers et la commande à exécuter, tandis que le conteneur est une instance en cours d'exécution de cette image

**2\. Rôle d'un volume et exemple de donnée à y placer**
Un volume est un espace de stockage géré par Docker et indépendant du cycle de vie du conteneur par exemple la base de donnée

**3\. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**
Car Docker met en cache les couches et dès qu'il voit que quelque chose à été modifiée sur les fichiers concrnés par cette couche il la recalcule ce qui augmentent la durée de la construction

**4\. Pourquoi lire la configuration dans les variables d'environnement ?**
Pour que la même image fonctionne dans tous les environnements (dev, test, prod) avec des paramètres différents sans rebuild

**5\. À quoi sert un fichier `.dockerignore` ?**
À exclure du contexte de build les fichiers dans le .dockerignore

**6\. Un avantage et une limite de Docker pour un projet d'étudiant**
Le projet tourne à l'identique sur toutes les machines(pas de cela marche dans mon PC)
La taille des images peuvent être très volumineux 

---

## 9\. Bilan

- **Une notion maintenant claire** :  différence entre image et conteneur, principe du build de l'application 
- **Une notion encore floue** :  les volumes
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  docker run --rm -v "$(pwd)":/app -w /app php:8.3-cli php tests/modeles.php
- **Part du travail assistée par l'IA** (estimation en %) :  45 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7\)** : 
  1\. SQLite lit un fichier en local 
  2\. Sur SQLite un seul utilisateur peut lire et écrire dans la base de donnée tandis que sur postgres il y a plusieurs utilisateurs
  3\.  SQLite facile à sauvegarder car tous est dans un seul fichier
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence                                               | 1   | 2   | 3   | 4   |
| :------------------------------------------------------- | :-- | :-- | :-- | :-- |
| Lancer et arrêter un conteneur                           | ☐   | ☐   | x   | ☐   |
| Lire un `Dockerfile`                                     | ☐   | ☐   | x   | ☐   |
| Écrire un fichier Docker Compose                         | ☐   | x   | ☐   | ☐   |
| Utiliser un volume pour conserver des données            | ☐   | x   | ☐   | ☐   |
| Configurer une application par variables d'environnement | ☐   | ☐   | x   | ☐   |

---

## 10\. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`  
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-06/` du dépôt public  
- [ ] Captures dans `journal/seance-06/captures/`  
- [x] Sources placées dans `seance-06/`, commits poussés  
- [x] Tag `seance-06` créé et poussé