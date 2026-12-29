# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael |
| **Date** | 29/12/2026 |
| **Durée réelle** | 1h45 |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | Sceance 5 : Groupe de routes et filtre |
| **Système et version de Composer et PHP** | Windows; Composer 2.6.5; PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. Le routeur qui associe les adresses aux contrôleurs et gère les erreurs 404/405.
  2. L’objet de requête qui lit et normalise la méthode, le chemin et les paramètres HTTP.
  3. Le chargement automatique des classes PSR-4, que Composer peut configurer.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:30 | 1 | Initialisation et chargeur de composer | - | - |
| 08:42 | 2 | Configuration des routes et paramètrage des requêtes Flight | `Flight::route('POST /prets/@id:motif/retour', [PretController::class, 'retour']);` | `Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);` |
| 09:00 | 3 | Migration des contrôleurs et des vues | - | - |
| 09:35 | 4 | tableau de comparaison | - | - |
| 09:45 | 5 | Lecture et compréhension du code de la bibliothèque. | - | - |
| 10:00 | 6 | Regrouper les routes `/prets/...` avec `Flight::group` et ajouter un filtre qui journalise chaque requête dans `data/acces.log` | - | - |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` enregistre les versions exactes des dépendances, leurs références de source et leurs dépendances transitives. On le versionne pour que chaque installation (développeurs et intégration continue) utilise le même ensemble de versions. `composer install` installe les versions du fichier lock ; `composer update` résout les versions compatibles avec `composer.json` et met à jour le lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c’est Flight qui instancie le contrôleur à partir du callback `[Classe::class, 'méthode']`, puis appelle la méthode avec le paramètre capturé dans l’URL. Ce paramètre arrive comme une chaîne, même si l’URL contient des chiffres. Avec `int $id`, l’appel échoue avec :
>
> `TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in D:\Github\m1-pret-materiel\sceance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 and defined in D:\Github\m1-pret-materiel\sceance-05\app\Controllers\EquipementController.php:25` 

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---:|
| Lecture de la méthode et du chemin | `Request` lit `$_SERVER` et expose `methode()` et `chemin()`. | Flight construit l’objet de requête et transmet les requêtes au routeur. | ~12 |
| Correspondance des routes | `Router` parcourt la table, compare la méthode et exécute `preg_match()`. | `Flight::route()` déclare les routes ; Flight les compare et les distribue. | ~20 |
| Paramètres d’URL | Le routeur extrait les captures et les convertit en entiers. | Flight nomme les paramètres (`@id:[0-9]+`) et les passe comme chaînes ; le contrôleur les convertit. | ~4 |
| Lecture de GET et POST | `Request::get()` et `post()` lisent et nettoient les valeurs. | Les contrôleurs lisent `Flight::request()->query` et `->data`. | ~12 |
| Rendu des vues | `Controller::vue()` gérait le tampon de sortie et incluait la mise en page. | `afficher()` utilise `Flight::render()` pour rendre le contenu puis la mise en page. | ~15 |
| Réponses 404 et 405 | Le routeur décidait lui-même entre 404 et 405 et appelait le contrôleur de base. | `Flight::map('notFound', ...)` personnalise la 404 ; Flight gère la 405. | ~15 |
| Redirection | Le contrôleur envoyait l’en-tête `Location` et terminait le script. | Le contrôleur appelle `Flight::redirect()` (303 par défaut). | ~6 |
| Chargement des classes | `app/autoload.php` contenait un autoloader PSR-4 écrit à la main. | Composer charge les classes de l’application et celles de Flight. | ~14 |

> Réponse : Flight prend en charge les mécanismes génériques du micro-framework : lecture et distribution des requêtes, correspondance des routes, paramètres d’URL, rendu, réponses HTTP et redirections. Cela réduit le code d’infrastructure à maintenir. L’application reste responsable de déclarer ses routes et contraintes, de convertir les paramètres, d’implémenter les contrôleurs et les règles métier, de valider les formulaires, de fournir ses modèles et ses vues, et de personnaliser les erreurs et la navigation. Les estimations sont indicatives et certaines lignes du routeur de la séance 4 servaient à plusieurs fonctions ; elles ne sont donc pas à additionner.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | `200 OK` ; page d'accueil affichée. | Oui |
| `GET /equipements/2` | `200 OK` ; détail de l'équipement affiché. | Oui |
| `GET /equipements/abc` | `404 Not Found` ; l'URL ne correspond pas à la contrainte `[0-9]+`. | Oui |
| `GET /equipements/999` | `404 Not Found` ; équipement introuvable. | Oui |
| `POST /prets/nouveau` avec des données invalides | `200 OK` ; formulaire réaffiché avec les erreurs de validation. | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | `303 See Other` ; redirection vers `/equipements/{id}` après enregistrement (comportement prévu par le contrôleur). | Oui, si l'équipement est disponible |
| `GET /prets/3/retour` (route déclarée en POST seulement) | `405 Method Not Allowed` ; en-tête `Allow: POST, OPTIONS`. | Oui |
| `php tests/modeles.php` | `OK` pour les 13 vérifications ; code de sortie `0`. | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : dans `vendor/flightphp/core/flight/net/Route.php`, lignes 151–160, `preg_replace_callback()` transforme le paramètre nommé en capture `(?P<id>[0-9]+)`. `matchUrl()` l’insère ensuite dans le motif complet testé par `preg_match()` (ligne 167).
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `405 Method Not Allowed`, avec `Allow: POST, OPTIONS`. `Router.php`, lignes 283–287, repère que le chemin correspond à une route dont la méthode ne correspond pas. `Engine.php`, lignes 701–703, appelle alors `methodNotFound()` ; `_methodNotFound()` fixe l’en-tête `Allow` et appelle `halt(405, ...)` (lignes 912–922).
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : `303 See Other`. Il est défini par défaut dans la signature de `Engine::_redirect()` (`$code = 303`, ligne 928). Un appel HTTP de test à `Flight::redirect('/apres')` a renvoyé `303` et `Location: /apres`. C’est le même code que l’ancien helper de la séance 4, qui envoyait explicitement `Location` avec `303`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2, niveau 1.
- **Essai seul avant le prompt (durée, résultat)** : 8min
- **Prompt envoyé** : J'ai partagé l'échec de `php tests/modeles.php` (`Class "App\Core\Database" not found`), puis les consignes pour compléter le point d'entrée, déclarer les premières routes Flight et lire `q` avec la requête Flight.
- **Réponse retenue (résumé)** : Corriger le mapping PSR-4 Composer vers `App\` → `app/`, démarrer Flight, déclarer les routes avec une contrainte numérique et convertir en entier les identifiants reçus comme chaînes.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée. 
- **Vérification effectuée (documentation, test, relecture du code)** : Autoloader régénéré avec Composer; `php tests/modeles.php` passe (13 vérifications); tests HTTP des routes : `200` pour les pages valides et `404` pour `/equipements/abc`.
- **Apprentissage (une phrase, avec vos mots)** : Le namespace et le dossier doivent correspondre dans l'autoload Composer, et les paramètres de route Flight doivent être convertis explicitement si le modèle attend un entier.

### Échange n° 2

- **Partie / niveau** : Partie 3, Niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 12min, j'ai utilisé `vue()` au lieux de `affichage()`
- **Prompt envoyé** : « Est-ce que mes changements correspondent a ce cahier des charges? », puis « applique les modifications suivant le cahier de charge ».
- **Réponse retenue (résumé)** : Remplacer le rendu maison par `afficher()` utilisant `Flight::render()`, mapper les pages introuvables, appeler `Flight::redirect()` et déterminer la navigation active avec `Flight::request()`.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture des API Flight; `php tests/modeles.php` passe; vérifications HTTP : pages valides en `200`, erreurs en `404`, méthode incorrecte en `405`, et `Flight::redirect()` en `303`.
- **Apprentissage (une phrase, avec vos mots)** : Flight prend en charge les mécanismes HTTP génériques, mais je dois toujours écrire les règles métier, les contraintes de route et la présentation de l'application.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught ReflectionException: Class "App\Core\Database" does not exist in D:\Github\m1-pret-materiel\sceance-05\tests\modeles.php:133` | L'autoload Composer pointait vers `3303\PretMateriel\` et `src/`, mais les classes sont sous `App\` dans `app/`. | Configurer le mapping PSR-4 `App\` → `app/`, puis exécuter `composer dump-autoload`. | Vérifier que namespace et chemin PSR-4 correspondent, puis lancer le test après toute modification de l'autoload. |
| `PHP Fatal error: Uncaught TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in D:\Github\m1-pret-materiel\sceance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 and defined in D:\Github\m1-pret-materiel\sceance-05\app\Controllers\EquipementController.php:25` | Flight transmet les paramètres d'URL comme chaînes ; le dispatcher strict ne convertit pas automatiquement `"2"` en `int`. | Déclarer le paramètre en `string`, puis le convertir explicitement en entier dans le contrôleur. | Se rappeler que les paramètres de route sont des chaînes et tester les actions avec un identifiant numérique. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Regroupement des quatre routes `/prets/...` avec `Flight::group('/prets', ...)`. Ajout d'un middleware de groupe qui ajoute à `data/acces.log` la date, la méthode HTTP et l'URL de chaque requête.
- **Résultat** (captures dans `journal/seance-05/captures/`) : 
  - routes.png
- **Limites constatées** : Le filtre ne journalise que les routes du groupe `/prets`, pas les routes d'accueil ou d'équipements. L'écriture dépend des permissions du dossier `data/` ; en cas d'échec, un message est envoyé au journal d'erreurs PHP.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les dépendances et charge automatiquement les classes PHP.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` garantit les mêmes versions pour tous ; `vendor/` peut être recréé avec Composer.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight compare l’URL et la méthode HTTP à la route, puis appelle le contrôleur et sa méthode.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Pour une URL connue appelée avec la mauvaise méthode, Flight répond `405` avec `Allow`, tandis que notre routeur affichait sa propre page d’erreur.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> L’application doit écrire ses règles métier et la validation de ses formulaires.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Il simplifie le routage et les réponses HTTP ; pour un très petit projet, il peut ajouter une dépendance inutile.

---

## 9. Bilan

- **Une notion maintenant claire** : Utilisation de Composer
- **Une notion encore floue** : Déclaration des routes avec contraintes
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `/equipements/@id:[0-9]+` eventuellement `@id:[0-9]+`
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [OK] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-05/` du dépôt public
- [OK] Captures dans `journal/seance-05/captures/`
- [OK] Sources placées dans `seance-05/`, commits poussés
- [OK] Tag `seance-05` créé et poussé
