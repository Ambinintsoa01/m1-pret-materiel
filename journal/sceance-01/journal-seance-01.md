# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003303|
| **Nom et prénom** | RAKOTOARISEDY Ambinintsoa Mickael|
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Ambinintsoa01/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Rendu journal|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 00:30 | 1 | Squelette liste.html complété (10 trous), 3 équipements saisis, validateur W3C passé | Aucune | - |
| 00:45 | 2 | Squelette formulaire.html complété (5 trous), tester la validation native passé, focus sur chaque label passé | Aucun | - |
| 00:55 | 3 | Utilisation de bootstrap afin d'ajouter la responsivité de la page et de donner un design | Trouver les classes adaptées à chaque spécificitées (ex: toggle menu, lignes rayées, ...) | Documentation et teste avec différentes classes proposées par l'IA |
| 01:47 | 4 | Capture d'écran (mobile, tablette, pc) | Débordement du tableau dans la liste, navbar qui diminue | Ajout de la classe `table-responsive` pour éviter le debordement du tableau |
| 02:03 | 5 | Squelette detail.html, en respectant le format demander et en utilisant bootstrap | Séparation des deux container (article & historique) | Utilisation de la balise `<article>` et `<section>`|
| 02:20 | 6 | Redéfinir la couleur primaire de Bootstrap dans style.css (bleu 222E76, vert 76B729) via les variables CSS | Ajout des classes CSS dans les balises| Documentation avec l'IA, et utilisation de --bs  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport`  indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. On sépare `thead` et `tbody` pour améliorer la sémanique et séparer l'en-tête du tableau à son corps.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` c'est l'identifiant unique de la variable dans la balise, tandis que `name` c'est le nom de la variable dans la balise lors de la soumission. C'est le champ `name` qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie quand la largeur de l'écran est inferieur a 768 px. C'est la classe `navbar-expand-md` qui commande le seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt** : 10 min. J'avais essayé de garder ma navigation simple, mais je ne savais pas comment faire apparaître un bouton de menu uniquement sur mobile .
- **Prompt envoyé** : « Propose moi une manière de créer un toggle menu pour afficher les liens en format mobile »
- **Réponse retenue** : Bootstrap propose `navbar-toggler` et `collapse` pour replier les liens sur mobile; `navbar-expand-md` les affiche à partir du format moyen. Le lien de la page courante reçoit `active`.
- **Réponse rejetée ou modifiée** : Aucun
- **Vérification effectuée** : test dans les outils de développement à 400 px et 841 px pour vérifier le repli et l'affichage des liens.
- **Apprentissage** : Les classes `navbar-expand-md` et `collapse` permettent d'adapter le menu à la largeur de l'écran sans écrire moi-même le comportement responsive.

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt** : 8 min. J'avais essayé d'ajouter des couleurs directement au texte des états, mais les lignes du tableau restaient toutes identiques.
- **Prompt envoyé** : « Propose moi une manière d'avoir des lignes rayées et un hover a chaque survol de ligne d'un tableau »
- **Réponse retenue** : `table-striped` crée des bandes alternées et `table-hover` colore une ligne au survol. 
- **Réponse rejetée ou modifiée** : Je peux aussi vous ajouter une surcouche de css en ajoutant des class dans `style.css`.
- **Vérification effectuée** : survol des lignes et vérification visuelle des pastilles dans le navigateur.
- **Apprentissage** : `table-striped` permet d'avoir des bandes alternées dans un tableau, et `table-hover` d'ajouter le hover lors du survol de la ligne.

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt** : 5 min. J'avais laissé « Voir » comme lien normal; je ne trouvais pas comment le rendre un contour bleu, j'ai essayé avec `btn btn-primary`.
- **Prompt envoyé** : « Propose moi un style pour avoir un bouton avec des contours bleu »
- **Réponse retenue** : Il faut utiliser `btn btn-outline-primary btn-sm` pour obtenir un petit bouton à contour bleu.
- **Réponse rejetée ou modifiée** : Aucun
- **Vérification effectuée** : clic sur les liens pour confirmer qu'ils ouvrent toujours `detail.html`, puis vérification de leur apparence dans le navigateur.
- **Apprentissage** : Ajouter `outline` dans un bouton `btn-primary` permet de peindre que les contours.

### Échange n° 4

- **Partie / niveau** : Partie 6, niveau 3.
- **Essai seul avant le prompt** : 5 min. J'avais laissé « Voir » comme lien normal; je ne trouvais pas comment le rendre un contour bleu, j'ai essayé avec `btn btn-primary`.
- **Prompt envoyé** : « Comment lier mon style.css avec les classes ? »
- **Réponse retenue** : Pour lier `style.css` avec les classes bootstrap, utiliser des variables CSS commençant par `--`; le préfixe `--bs-` indique qu'elles appartiennent à Bootstrap. Utiliser `:root` pour les définir globalement et `var(--bs-primary)` pour réutiliser la couleur primaire. `--bs-primary-rgb` contient les composantes rouge, vert et bleu utilisées par certains styles Bootstrap, notamment avec l'opacité.
- **Vérification effectuée** : Verification des couleurs de tous les boutons et des pastilles.
- **Apprentissage** : Pour lier bootstrap et css, on peut utiliser des variables CSS `--bs-` en attribuant chaque couleurs dans le `:root` en utilisant `var(nom_de_route)`.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Débordement du tableau dan la liste en format mobile; navbar qui retraissie à moins de 400px | Tableau qui déborde | Rendre le tableau responsive | Ajout de la classe `table-responsive` pour le tableau |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : 
    - charger `style.css` après bootstrap dans le `<head>`
    - Definir les routes dans style.css
    - relier les boutons aux variables
    - vérifier le resultat si ça change
- **Résultat** (captures dans `journal/seance-01/captures/`) : 
    - liste_ITU.png
    - formulaire_ITU.png
    - detail_ITU.png
- **Limites constatées** : 
    - Le changement de couleur est global
    - Les variables doivent rester identiques
    - Nécessite un rechargement de la page

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `<header>` contient l’en-tête de la page; 
`<nav>` regroupe les liens de navigation; 
`<main>` contient le contenu principal unique de la page;
`<footer>` présente les informations de pied de page;

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On associe for et id pour relier l’étiquette (le label) au champ, si `for` et `id` correspondent. 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Avec `col-md-6` à 500px, la colonne prend 100% de la largeur. A 900px, elle prend 50% de la largeur.

**4. Différence entre `container` et `container-fluid`**

> `container` centre le contenu et limite la largeur max selon la taille de l'ecran. `container-fluid` occupe toute la largeur disponible. 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est `style.css` qui a la priorité car il est chargé apres Bootstrap et le chevauche.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS comme Bootstrap accélère la création d’interfaces grâce à ses composants et à ses classes responsive déjà prêtes.

---

## 7. Bilan

- **Une notion maintenant claire** : Liaison de CSS et Bootstrap
- **Une notion encore floue** : Les différentes classes de Bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">`
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [OK] Pages validées sans erreur
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-01/` du dépôt public
- [OK] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [OK] Sources placées dans `seance-01/`, commits poussés
- [OK] Tag `seance-01` créé et poussé
