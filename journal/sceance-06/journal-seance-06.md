# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h42 |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | Sceance 6 : Mode développement |
| **Système et version de Docker** | Windows; Docker 29.10.2  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

-  `docker --version`
> PS C:\Users\PC> docker --version
Docker version 29.10.2, build 57d3ebd

- `docker run hello-world`
>PS C:\Users\PC> docker run hello-world
Unable to find image 'hello-world:latest' locally
latest: Pulling from library/hello-world
4f55086f7dd0: Pull complete
d5e71e642bf5: Download complete
Digest: sha256:8c1bdbe92e92a6c632bd8ece95b3547a40c7607df1e44fd91f649a030a4abdd1
Status: Downloaded newer image for hello-world:latest

> Hello from Docker!
This message shows that your installation appears to be working correctly.

> To generate this message, Docker took the following steps:
> 1. The Docker client contacted the Docker daemon.
> 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
> 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
> 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

> To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

> Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

> For more examples and ideas, visit:
 https://docs.docker.com/get-started/ 

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:50 | 1 | Création du premier conteneur et téléchargement des images | - | - |
| 21:20 | 2 | Complétion des trous dans Dockerfile et création des fichiers de docker | - | - |
| 22:01 | 3 | Docker Compose et configuration | - | - |
| 22:41 | 4 | Persistance des données, Expérience A : avec et sans volume | - | - |
| 23:05 | 5 | Couches et cache, Expérience B : mesurer le cache | - | - |
| 23:35 | 6 | Créer un `docker-compose.override.yml` qui monte le code source dans le conteneur pour éviter de reconstruire l'image à chaque modification | - | - |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : `--rm` supprime le conteneur quand il s’arrête. `-v` partage un dossier de votre machine avec le conteneur. Le conteneur utilise sa propre version de PHP. Elle peut donc différer de celle de votre machine.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : Copier d’abord `composer.json` et `composer.lock` permet à Docker de mettre en cache l’installation des dépendances. À la deuxième construction, si ces fichiers n’ont pas changé, Docker réutilise cette couche en cache. Apache sert `public/` pour exposer uniquement les fichiers accessibles aux visiteurs et protéger le reste du projet.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l’environnement pour adapter l’application à chaque contexte sans modifier le code. Cela évite aussi d’y intégrer des secrets. `docker compose down` arrête et supprime les conteneurs et le réseau. `docker compose down -v` supprime aussi les volumes : les données qu’ils contiennent peuvent être perdues.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Les données à conserver, comme la base SQLite et les fichiers téléversés, méritent un volume. Les journaux aussi, s’ils doivent survivre à la suppression du conteneur.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : À chaque modification, COPY . . invaliderait le cache Docker. composer install serait alors relancé, même si les fichiers Composer n’ont pas changé. Les constructions seraient plus lentes.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Oui, l'application est accessible sur `http://localhost:8080` | Oui |
| Logs du premier démarrage : création de la base | `Attaching to web-1 : web-1  / Première exécution : création de la base web-1  / Base créée : 4 équipements` | Oui |
| Logs d'un second démarrage : pas de recréation | Plus aucune création de table | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt est encore présent dans la base | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | La base subit un reset après `docker compose down --v` | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | HTTP 200 ; avertissement `session_start()` | Oui |
| `php tests/modeles.php` sur la machine hôte | Réussi : 13 tests affichent `OK`. | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : 
    - **avec volume :** Le prêt est sauvegardé.
    - **avec `down -v` :** Le prêt n'est pas sauvegardé.
    - **sans volume :** Le prêt n'est pas sauvegardé.
- **Expérience B : durée de la 2e construction sans modification** : 1.56 secondes
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : Après modification de la vue, `COPY . .` (10), `composer dump-autoload` (11), la copie de l'entrypoint (12) et `chmod` (13) ont été recalculées. Après modification de `composer.json`, toutes les étapes suivantes (10 à 13) ont été recalculées.
- **Expérience B : taille de l'image et couche la plus lourde** : `sceance-06-web:latest` occupe 775 Mo sur disque et sa taille de contenu est de 196 Mo. La plus grosse couche de l'image a une taille de 365 MB ; parmi les couches ajoutées par le projet, `apt-get install git unzip` est la plus lourde avec 38 MB.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 15min
- **Prompt envoyé** : « Apprends moi à écrire `docker-compose.yml`. »
- **Réponse retenue (résumé)** : Le service `web` construit l'image, publie `8080:80`, transmet `DB_FILE` et monte le volume nommé `donnees` sur `/var/www/html/data`. PHP lit `DB_FILE` avec `getenv()` et garde `data/pret.sqlite` par défaut.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée ; la solution a été gardée.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l config/config.php` et les 13 tests de `php tests/modeles.php` réussissent. Compose n'a pas pu être lancé dans l'environnement de vérification, où la commande `docker` n'est pas reconnue.
- **Apprentissage (une phrase, avec vos mots)** : Compose peut fournir le chemin de la base par variable d'environnement, et le volume nommé conserve les données du conteneur.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Création de `sceance-06/docker-compose.override.yml` avec un bind mount `.:/var/www/html` pour rendre le code source de l'hôte visible dans le conteneur. Le volume nommé `donnees` défini dans `docker-compose.yml` reste monté sur `/var/www/html/data`.
- **Résultat** (captures dans `journal/seance-06/captures/`) : -
- **Limites constatées** : Le montage expose les fichiers du dossier du projet au conteneur et peut masquer le code intégré à l'image. Les changements de dépendances ou du Dockerfile nécessitent toujours une reconstruction.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Une image est le modèle ; un conteneur est une instance en cours d’exécution.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume conserve les données, comme la base SQLite, après l’arrêt du conteneur.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Les couches stables placées tôt sont réutilisées ; les changements de code recalculent moins d’étapes.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Les variables d’environnement permettent d’adapter la configuration selon l’environnement.

**5. À quoi sert un fichier `.dockerignore` ?**

> `.dockerignore` exclut du contexte de construction les fichiers inutiles ou sensibles.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Docker rend l’environnement reproductible ; il ajoute des outils et des notions à apprendre.

---

## 9. Bilan

- **Une notion maintenant claire** : Utiliser un volume pour conserver des données
- **Une notion encore floue** : Lire un `Dockerfile`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite stocke la base dans un fichier ; un serveur de base de données gère les données dans un service dédié.
  2. SQLite est simple à installer ; un serveur demande généralement une configuration et une gestion de service.
  3. SQLite convient bien à une application légère ; un serveur est souvent mieux adapté à plusieurs utilisateurs simultanés.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☒ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [OK] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-06/` du dépôt public
- [OK] Captures dans `journal/seance-06/captures/`
- [OK] Sources placées dans `seance-06/`, commits poussés
- [OK] Tag `seance-06` créé et poussé
