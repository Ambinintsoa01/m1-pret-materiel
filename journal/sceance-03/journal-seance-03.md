# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2h13 |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Sceance 3 : capture de message de confirmation |
| **Système et version de PHP** | Windows ; php 8.2.12|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☒ | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

> - Code répétitif 
> - Traitement et affichage dans un seul fichier
> - Titre dans header static

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:32 | 1 | Un seul point d'entrée. Isolation du chemin demandé et isolation de la connexion et la configuration. | - | - |
| 22:53 | 2 | Branchement de toute la structure du projet dans `public/index.php` et configuration des routages. | - | - |
| 23:21 | 3 | Migration de l'application dans la nouvelle structure du projet. | Les actions doivent gérer les données et les validations, tandis que les gabarits ne font qu’afficher le résultat. | J’ai déplacé le traitement et les accès à la base dans les actions, puis transmis leurs données aux gabarits avec `vue()`. |
| 00:10 | 4 | Teste des routeurs et verifications des codes attendus. | - | - |
| 00:14 | 5 | Testes experimentales pour la partie securité de données et routage. | - | - |
| 00:23 | 6 | Après un prêt enregistré ou un retour, afficher un message (« Prêt enregistré ») une seule fois, grâce à la session PHP | - | - |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans rtrim, `/equipements` correspond à la route, mais `/equipements/` ne correspond pas à son motif exact. Avec rtrim, les deux deviennent `/equipements`. La racine `/` est gardée à part pour éviter qu’elle devienne vide. `public/` comme racine web est une limite de sécurité et d’organisation. Le serveur expose les fichiers destinés au navigateur, sans rendre directement accessibles `src/`, `templates/` ou `data/`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` déplie un tableau d’arguments pour appeler la fonction désignée par `$action`. Distinguer 404 et 405 rend le comportement de l’application ou de l’API beaucoup plus précis. 


**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul le fichier `public/index.php` est accessible directement depuis le navigateur. Les éléments répétés entre les pages étaient surtout le squelette HTML : en-tête, navigation, pied de page et chargement des styles/scripts

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Garder dans `public/` uniquement les fichiers destinés à être accessibles par le navigateur. Les sources, la configuration, les mots de passes et la base de données doivent rester en dehors de la racine publique.

---

## 3. Tests du routeur (partie 4)

| Requête | Code attendu | Code obtenu |
|---|---:|---:|
| `GET /` | 200 | 200 |
| `GET /equipements/` | 200 | 200 |
| `GET /equipements/3?q=x` | 200 | 200 |
| `GET /equipements/999` | 404 | 404 |
| `GET /equipements/abc` | 404 | 404 |
| `POST /equipements` | 405 | 405 |
| `GET /prets/3/retour` | 405 | 405 |
| `POST /prets/3/retour` (prêt déjà rendu) | 303 | 303 |
| `GET /index.php` | 404 | 404 |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
> - Adresse : http://localhost:8000/pret.sqlite
> - Code obtenu : 404 
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
> - `/src/db.php` : 404
> - `/templates/layout.php` : 404
> - `/data/pret.sqlite` : 404
- **Explication du risque** :
> Le routeur ne déclare pas ces chemins, donc le serveur testé répond 404. 
- **Règle d'architecture retenue** :
> Garder dans `public/` uniquement les fichiers destinés à être accessibles par le navigateur. Les sources, la configuration, les secrets et la base de données doivent rester en dehors de la racine publique. 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt** : 12min.
- **Prompt envoyé** : « Explique moi ce qu'est un gabarit. »
- **Réponse retenue (résumé)** : Les actions gèrent les requêtes et la base, les gabarits affichent les données reçues et `vue()` compose les pages avec la mise en page commune.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune proposition rejetée. 
- **Vérification effectuée (documentation, test, relecture du code)** : Lint PHP, contrôle des gabarits, tests HTTP et parcours de prêt/retour sur une copie de la base.
- **Apprentissage (une phrase, avec vos mots)** : Séparer les actions et les gabarits rend le code plus clair et permet de centraliser les éléments communs.

### Échange n° 2

- **Partie / niveau** : Partie 6, niveau 3.
- **Essai seul avant le prompt** : 8min.
- **Prompt envoyé** : « Que fait une session quand je veux afficher une pastille lors d'un enregistrement d'un prêt? »
- **Réponse retenue (résumé)** : La session démarre dans le point d’entrée; les actions placent un message en session avant la redirection, puis la mise en page le lit et le supprime après affichage.
- **Réponse rejetée ou modifiée, avec la raison** : Le message du retour est « Retour enregistré » plutôt que « Prêt enregistré », pour décrire correctement l’action réalisée. 
- **Vérification effectuée (documentation, test, relecture du code)** : Tests HTTP avec cookie de session sur une copie de la base : chaque message apparaît après la redirection une fois, puis disparaît à la requête suivante.
- **Apprentissage (une phrase, avec vos mots)** : Une session permet de conserver un message à travers une redirection, puis de l’afficher une seule fois en le consommant.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Cannot redeclare e() (previously declared in D:\Github\m1-pret-materiel\sceance-03\src\db.php:19) in D:\Github\m1-pret-materiel\sceance-03\src\helpers.php on line 4` | `e()` était encore définie dans `db.php` alors qu'elle avait été centralisée dans `helpers.php`. | Suppression de la définition en double dans `src/db.php`. | Garder chaque helper dans un seul fichier commun et tester une requête HTTP complète, car `php -l` ne détecte pas ce doublon entre fichiers. |
| `Call to undefined function erreur()` — `src/router.php:24` | Le routeur appelait `erreur()` sur un chemin inconnu, mais cette fonction n'était pas définie. | Définition de `erreur()` dans `src/helpers.php`, puis chargement des helpers par le point d'entrée. | Définir les fonctions utilisées par le routeur et tester les chemins 404/405. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Démarrer la session dans `public/index.php`, enregistrer un message flash après la création d’un prêt ou son retour, puis le lire et le supprimer dans la mise en page après la redirection.
- **Résultat** (captures dans `journal/seance-03/captures/`) : 
  - retour.png
  - prêt.png 
- **Limites constatées** : Le message dépend du maintien de la session par le navigateur et est consommé par la prochaine page rendue; si les cookies sont désactivés, il ne sera pas conservé.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> `public/index.php` est le point d'entrée unique : il charge les fichiers nécessaires et transmet la méthode et le chemin au routeur. Cela évite que chaque page soit un point d'accès séparé avec son propre traitement et sa propre structure HTML.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour que seuls le point d'entrée et les fichiers publics soient accessibles par le navigateur. Les sources, la configuration et la base de données restent hors de la racine web et ne peuvent pas être téléchargées directement.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient le chemin demandé et, s’il y en a une, la chaîne de paramètres. Par exemple, pour `/equipements/3?q=x`, il contient cette URI complète.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> On a 404 quand la page dans l'url n'est pas définie dans le routeur. On a 405 quand la page est définie dans le routeur mais est inaccessible.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met en mémoire tampon l'affichage du gabarit. `ob_get_clean()` récupère ce contenu et vide la mémoire tampon afin que `vue()` puisse l'insérer dans la mise en page commune.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les fonctions globales peuvent entrer en conflit de noms, et les actions mélangent le traitement des requêtes avec le SQL, ce qui rend le code plus difficile à tester et à faire évoluer.

---

## 9. Bilan

- **Une notion maintenant claire** : Importance de la structure du projet. 
- **Une notion encore floue** : Utilisation ses fonctions de mise en tampon.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : - 
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les fonctions sont globales et sans espace de noms, ce qui peut provoquer des conflits de noms.
  2. Les actions mélangent les requêtes SQL, les validations et le traitement HTTP; extraire l'accès aux données faciliterait les tests et la maintenance.
  3. Les vérifications sont surtout manuelles avec `curl`; il n'y a pas de tests automatisés pour détecter les régressions.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [OK] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-03/` du dépôt public
- [OK] Captures dans `journal/seance-03/captures/`
- [OK] Sources placées dans `seance-03/`, commits poussés
- [OK] Tag `seance-03` créé et poussé
