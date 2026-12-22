# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003303 |
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h35 |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Sceance 2 : Capture tableau de bord |
| **Système et version de PHP** | Windows ; php 8.2.12|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:52 | 1 | Complétion des trous des trois fichiers : `schema.sql`, `db.php` et `init.php` | - | - |
| 19:14 | 2 | Affichage des équipements dans la base sqlite dans la liste | - | - |
| 19:31 | 3 | Execution du cahier des charges de formulaire.php | Tout affichage de valeur saisie est échappé | Ajout de la variable `$valeurSaisie` qui parse les valeurs saisies en `string` |
| 20:50 | 4 | Execution du cahier des charges de detail.php | - | - |
| 21:20 | 5 | Factoriser avec include | - | - |
| 21:25 | 6 | Tests experimentaux : injection SQL et faille XSS | - | - |
| 21:59 | 7 | Sur index.php, afficher le nombre d'équipements par état à l'aide d'une seule requête de regroupement | - | - |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : À la première exécution, `schema.sql` crée les tables et insère les données initiales. À la seconde, `DROP TABLE IF EXISTS` supprime d'abord les tables existantes, puis elles sont recréées et les mêmes données initiales sont réinsérées : toute donnée ajoutée ou modifiée entre les deux exécutions est donc perdue. `PDO::ERRMODE_EXCEPTION` demande à PDO de lever une `PDOException` lorsqu'une erreur survient, au lieu de laisser l'échec passer inaperçu ; le message aide à repérer et diagnostiquer l'erreur. Le fichier `.sqlite` est une base générée et modifiable, ignorée par Git pour éviter de versionner des données locales.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a aucune différence entre `<?= ... ?>` et `<?php echo ... ?>`. On met `(int)` devant `$eq['id]` pour que le `id` soit convertit en entier. 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après l'enregistrement, la redirection envoie le navigateur vers `liste.php` avec une requête GET. F5 actualise alors la liste sans renvoyer le formulaire, donc sans créer un second prêt. Sans redirection, la réponse resterait celle du POST : F5 peut demander de confirmer le renvoi du formulaire et, si confirmé, l'insertion serait exécutée une nouvelle fois, ce qui pourrait créer un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, les trois pages PHP (`detail.php`, `formulaire.php` et `liste.php`) avaient 39 lignes identiques. `include` et `require` chargent tous deux un fichier ; si le fichier manque, `include` émet un avertissement et le script continue, tandis que `require` provoque une erreur fatale et arrête le script. Un fichier inclus partage la portée de variables avec le fichier qui appel : les dépendances implicites, l'ordre d'inclusion et les collisions de noms rendent le code fragile.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. Une requête préparée sépare le SQL des valeurs fournies et protège les paramètres contre l'injection SQL, mais ne remplace ni la validation des règles métier ni les contrôles d'accès, et ne protège pas l'affichage HTML contre les attaques XSS. L'échappement HTML, par exemple avec `htmlspecialchars` via `e()`, neutralise les caractères spéciaux au moment de l'affichage.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Les erreurs des champs obligatoires sont affichées ; aucun prêt n'est enregistré. | Oui |
| E-mail invalide | Le message « Email invalide » est affiché ; aucun prêt n'est enregistré. | Oui |
| Retour antérieur à la sortie | Le message d'erreur sur l'ordre des dates est affiché ; aucun prêt n'est enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est ajouté et l'état de l'équipement passe à « Prêté ». | Oui |
| Actualisation (F5) après enregistrement | Après la redirection vers `liste.php`, l'actualisation en GET ne crée pas de doublon. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur rejette l'équipement indisponible et n'enregistre pas le prêt. | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE '%<q>%' ORDER BY reference');` 
- **Recherche normale** : `portable` retourne `PC-014 — Ordinateur portable`.
- **Recherche `' OR '1'='1`** : Avec le code préparé, aucun équipement ne correspond et la page affiche « Aucun équipement disponible. ». Cette saisie est traitée comme du texte ; la version vulnérable par concaténation n'a pas été exécutée.
- **Correction appliquée** : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference');` puis `$requete->execute(['designation' => '%' . $q . '%']);`.
- **Résultat après correction** : La recherche `' OR '1'='1` ne retourne aucune ligne et ne modifie pas la requête SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Un alerte s'affiche quand on clic sur le bouton `voir` qui redirige vers la page detail.
- **Explication** : Afficher une valeur enregistrée sans échappement peut faire interpréter son contenu comme du HTML/JavaScript par le navigateur (XSS stockée). L'encodage à l'affichage empêche cette interprétation.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>` dans `detail.php`. 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 — SQLite et PDO.
- **Essai seul avant le prompt** : 8 min.
- **Prompt envoyé** : Signalement de l'erreur SQLite « near FOREIGN: syntax error » dans `init.php` (la sélection dans l'éditeur portait aussi sur `fetchAll`).
- **Réponse retenue** : Déclarer `id` comme `INTEGER PRIMARY KEY AUTOINCREMENT` et utiliser `fetchColumn()` pour lire le résultat scalaire de `COUNT(*)`.
- **Réponse rejetée ou modifiée** : Aucune piste rejetée ; les deux corrections ciblées ont été retenues.
- **Vérification effectuée** : `php -l` et exécution du schéma sur une base SQLite en mémoire ; quatre équipements sont créés et les clés étrangères sont activées.
- **Apprentissage** : `fetchColumn()` convient à une valeur unique.

### Échange n° 2

- **Partie / niveau** : Partie 3 — validation du formulaire et échappement HTML.
- **Essai seul avant le prompt** : 12 min.
- **Prompt envoyé** : Que signifie "échapper les valeurs affichées"?.
- **Réponse retenue** : Les valeurs réaffichées passent par `e()` et sont encodées UTF-8.
- **Réponse rejetée ou modifiée** : Une première réécriture proposée a été annulée ; la version présente du formulaire a été conservée et vérifiée plutôt que remplacée.
- **Vérification effectuée** : Les six scénarios du tableau de tests ont été exécutés sur une copie temporaire de la base ; formulaire vide, e-mail invalide, dates inversées, prêt valide, actualisation GET et équipement indisponible.
- **Apprentissage** : Les contrôles côté serveur restent nécessaires même si le formulaire comporte des contrôles dans le navigateur.

### Échange n° 3

- **Partie / niveau** : Partie 6 — recherche SQL et sécurité de l'affichage.
- **Essai seul avant le prompt** : 8 min.
- **Prompt envoyé** : Explique moi ce qu'est l'injection SQL et l'échappement contre les XSS.
- **Réponse retenue** : C'est une manière d'injecter des script (HTML/JavaScript) dans les requêtes SQL grâce à des formulaires non échapppés. Pour y remedier, utiliser l'échappement `e()` afin de parser la valeur en `string`.
- **Réponse rejetée ou modifiée** : Aucune réponse a été rejetée.
- **Vérification effectuée** : `php -l` ; la recherche `portable` retourne `PC-014`, tandis que la chaîne de test SQL-like ne retourne aucun équipement ; relecture des appels à `e()` dans les sorties dynamiques.
- **Apprentissage** : Les paramètres SQL protègent la requête ; l'échappement protège le rendu HTML. Ces deux protections ne sont pas interchangeables.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 near "FOREIGN": syntax error in D:\Github\m1-pret-materiel\sceance-02\init.php:9` | Dans `schema.sql`, la colonne `id` était déclarée `INTEGER FOREIGN KEY AUTOINCREMENT` : SQLite attend une clé primaire pour `AUTOINCREMENT`. | Remplacer par `id INTEGER PRIMARY KEY AUTOINCREMENT`. | Vérifier la syntaxe du dialecte SQLite et tester le schéma sur une base de test avant d'initialiser les données. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Connexion avec PDO, puis une seule requête `SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat ORDER BY etat`. Les lignes obtenues sont affichées dans un tableau avec une boucle `foreach`.
- **Résultat** (captures dans `journal/seance-02/captures/`) : 
  - Dashboard.png
- **Limites constatées** : `GROUP BY` ne renvoie que les états présents dans la base ; un état avec zéro équipement n'apparaîtrait pas dans le tableau.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET est utilisé pour lister et afficher des données, tandis que POST est utilisé pour prendre des données d'un ou plusieurs champs.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée est plus robuste et moins vulnérable aux injections SQL qu'une concatenation.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` parce les valeurs saisie en `string` et empêche d'envoyer des scripts injectés dans les champs.

**4. Pourquoi rediriger après un POST réussi ?**

> On redirige après un POST réussi afin de pouvoir verifier que les valeurs saisies ont bien été enregistrées. 

**5. Différence entre `include` et `require`**

> `include` et `require` on la même fonction, mais `include` affiche un warning quand le fichier est introuvable, tandis que `require` arrête la lecture du script dès qu'il y a une erreur. 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> La logique PHP (requêtes et validations) est mélangée au HTML dans les pages, ce qui rend les changements et les tests plus difficiles. La navigation est répétée dans plusieurs fichiers.

---

## 9. Bilan

- **Une notion maintenant claire** : Sécurisation des formulaire; injection SQL; faille XSS; échappé les valeurs.
- **Une notion encore floue** : `' OR '1'='1`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `$q = is_string($q) ? trim($q) : '';`
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. La barre de navigation est répétée dans `index.php`, `liste.php`, `formulaire.php` et `detail.php`.
  2. Les requêtes SQL, le traitement PHP et le HTML sont encore regroupés dans les mêmes pages, ce qui complique leur évolution et leurs tests.
  3. `inc/header.php` utilise un titre fixe « Détail d'équipement », même lorsqu'il est inclus par la liste ou le formulaire.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `php init.php` recrée la base sans erreur
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-02/` du dépôt public
- [OK] Captures dans `journal/seance-02/captures/`
- [OK] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [OK] Tag `seance-02` créé et poussé
