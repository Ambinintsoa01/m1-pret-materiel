# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael |
| **Date** | 28/12/2026 |
| **Durée réelle** | 3h13 |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Scance 4: Prêts en retard |
| **Système et version de PHP** | Windows ; php 8.2.12|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:45 | 1 | Les modeles, complétion des trous. | - | - |
| 09:03 | 2 | Chargeur automatique et point d'entrée | - | - |
| 09:22 | 3 | Contrôleurs et routeur | - | - |
| 10:23 | 4 | Test des modèles sans navigateur. | - | - |
| 10:34 | 5 | Modification de la règle de gestion de la durée max de prêt a 14j, et audite des dépendances. | Audite des dépendances. Commandes  non pris en charge par Powershell | `Get-ChildItem app\Controllers, app\Views -Recurse -File Select-String -Pattern "Database" -CaseSensitive`, `Get-ChildItem app\Models -Recurse -File / Select-String -Pattern 'echo/<html/<div' -CaseSensitive`, `Get-ChildItem app\Models, app\Views -Recurse -File / Select-String -Pattern '\$_GET/\$_POST' -CaseSensitive` |
| 11:14 | 6 | Ajouter `Pret::enRetard()` et une page `/prets/retards` qui liste les prêts non rendus dont la date de retour prévue est dépassée | - | - |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une méthode indique que celle-ci appartient à la classe, pas à une instance. La connexion est conservée dans une propriété statique afin de conserver la même connexion et d'éviter d'en oubrir une nouvelle à chaque appel. `self::` accède a un attribut de la class, tandis que `$this->` accède a une instance particuliaire.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur automatique lorsqu’un code utilise une classe, interface, trait ou énumération qui n’a pas encore été chargée. Quand le nom de fichier ne correspond pas au nom de la classe, PHP retourne une erreur indiquant que la classe est introuvable.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est publique parce que le routeur l’appelle directement pour afficher les erreurs 404 et 405. Regrouper la validation dans le modèle évite de disperser les règles entre les contrôleurs.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les tests de modèles ne vérifient pas le parcours HTTP complet. Ils ne permettent pas non plus de valider l’interactivité ni le rendu responsive. Ces aspects nécessitent des tests d’intégration ou des tests navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14j n'a nécessité la modification que d'1 seul fichier : `Prêt.php`. Le regroupement des regles de gestions dans un modèle évite de trouver le bout de code qui contient les conditions comme dans la scéance 2.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 vérifications écrites, 10 réussies | Oui |
| `grep -rnE "echo/<html/<div" app/Models` | Aucune occurrence trouvée | Oui |
| `grep -rnE "echo/<html/<div" app/Models` | Aucune occurrence trouvée | Oui |
| `grep -rnE "\$_GET/\$_POST" app/Models app/Views` | Aucune occurrence trouvée | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Adresses et codes 200, 404, 405 conservés ; la redirection est 303, comme en séance 3 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : `Class::Pret; dateDifference($datePret, $dateRendu)`
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`
- **Conclusion sur la séparation des responsabilités** :
> La séparation des responsabilités diminue la longueur du code dans un fichier, et assure la répartition des fonctions dans chaque partie.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 4, Niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 10min.
- **Prompt envoyé** : « Dans `tests/modeles.php`, écrivez un script avec une base SQLite temporaire, au moins huit vérifications des modèles, puis supprimez la base et terminez avec un code non nul en cas d’échec. »
- **Réponse retenue (résumé)** : Un script isolé teste les équipements et les prêts sans utiliser la vraie base ; la configuration permet de fournir `DB_FILE` avant son inclusion.
- **Réponse rejetée ou modifiée, avec la raison** : La définition constante initiale de `DB_FILE` empêchait le remplacement par le chemin temporaire ; elle a été rendue conditionnelle pour que le test ne touche pas à la base réelle.
- **Vérification effectuée (documentation, test, relecture du code)** : `php tests/modeles.php` a affiché 10 vérifications `OK` et s’est terminé avec le code 0.
- **Apprentissage (une phrase, avec vos mots)** : Une base temporaire permet de tester les modèles sans modifier les données de l’application.

### Échange n° 2

- **Partie / niveau** : Partie 6, Niveau 3.
- **Essai seul avant le prompt (durée, résultat)** : 8min.
- **Prompt envoyé** : « Ajouter `Pret::enRetard()` et une page `/prets/retards` qui liste les prêts non rendus dont la date de retour prévue est dépassée. »
- **Réponse retenue (résumé)** : Le modèle sélectionne les prêts échus et non rendus ; le contrôleur, la route, la vue et le lien de navigation permettent d’afficher la liste et d’enregistrer un retour.
- **Réponse rejetée ou modifiée, avec la raison** : Les données de test ont été complétées avec un courriel obligatoire, et le statement PDO a été libéré avant la suppression du fichier temporaire, après l’échec du premier essai.
- **Vérification effectuée (documentation, test, relecture du code)** : Les 13 tests modèles passent ; un test d’intégration vérifie le rendu de `/prets/retards` avec un prêt en retard ; les fichiers PHP concernés passent `php -l`.
- **Apprentissage (une phrase, avec vos mots)** : Le modèle filtre les données, le contrôleur choisit la vue et la vue présente les prêts en retard.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout de `Pret::enRetard()` pour sélectionner les prêts non rendus dont la date prévue est dépassée, puis de `PretController::retards()`, de la route GET `/prets/retards`, de la vue dédiée et d’un lien dans la navigation.
- **Résultat** (captures dans `journal/seance-04/captures/`) : Les 13 tests modèles passent et la page affiche les prêts échus avec une action pour enregistrer leur retour. Aucune capture d’écran n’a été enregistrée.
- **Limites constatées** : Le retard est calculé par rapport à la date courante de SQLite. La page n’envoie pas de rappels et n’indique pas le nombre de jours de retard.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle gère les données et les règles métier. La vue affiche les données. Le contrôleur relie la requête, le modèle et la vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur peut appeler le modèle et choisir une vue. Le modèle et la vue ne dépendent pas du contrôleur.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur inclut le fichier correspondant lorsqu’une classe est utilisée, selon le chemin associé à son espace de noms.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Les tests sont plus rapides et vérifient les règles métier sans dépendre de l’interface.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> `Equipement::tous()` s’appelle sur la classe ; `$this->request->get('q')` s’appelle sur une instance de `Request`.

**6. Deux limites de ce MVC fait maison**

> Il manque des outils intégrés de validation des routes et de gestion des erreurs. Il faut aussi coder soi-même des fonctions qu’un framework fournirait.

---

## 9. Bilan

- **Une notion maintenant claire** : Séparation du modèle, vue et contrôleur.
- **Une notion encore floue** : Utiliser les espaces de noms et le chargement automatique.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur qui associe les adresses aux contrôleurs et gère les erreurs 404/405.
  2. L’objet de requête qui lit et normalise la méthode, le chemin et les paramètres HTTP.
  3. Le chargement automatique des classes PSR-4, que Composer peut configurer.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [OK] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-04/` du dépôt public
- [OK] Captures dans `journal/seance-04/captures/`
- [OK] Sources placées dans `seance-04/`, commits poussés
- [OK] Tag `seance-04` créé et poussé
