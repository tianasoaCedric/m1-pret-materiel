# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 002497|
| **Nom et prénom** |RAKOTOARIVONY Tianasoa Cedric |
| **Date** | 22/12/2026 |
| **Durée réelle** | 55 min|
| **Dépôt public** | https://github.com/tianasoaCedric/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|10 min | 1 | `liste.html` : page sémantique, tableau de quatre équipements | | |
|10 min | 2 | `formulaire.html` : formulaire de prêt, un `label` par champ | | |
|15 min | 3 | Bootstrap 5.3.3 sur `index.html`, `liste.html` et `formulaire.html` : navigation, tableau, pastilles d'état, champs | | |
|5 min | 4 | Neuf captures (liste, formulaire, détail) à 360, 768 et 1280 px | À 360 px, le tableau dépasse son conteneur de 41 px | `table-responsive` : le tableau défile dans son cadre, sans élargir la page |
|10 min | 5 | `detail.html` : page détail d'après la maquette | | |
| 5 min| 6 | Défi B : charte ITU dans `css/style.css` | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` fait correspondre la largeur de la page à celle de l'écran. Sans elle, un mobile affiche la page comme sur un grand écran, puis la réduit. `thead` et `tbody` séparent les en-têtes des données. Bootstrap s'en sert aussi : les rayures ne concernent que `tbody`.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` est unique dans la page et relie le `label` au champ. `name` est la clé envoyée au serveur : c'est elle que PHP lira, par exemple `$_POST['email']`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : le menu est replié sous 768 px. La classe `navbar-expand-md` commande ce seuil.

---

## 3. Journal IA

Aucun usage


## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU
- **Démarche suivie** : la partie 3 n'utilise que Bootstrap ; `style.css`, chargé après lui, porte la charte.
  - `--bs-primary` et `--bs-primary-rgb` portent le bleu ITU (`#222e76`).
  - Les boutons ont leurs propres variables (`--bs-btn-*`), redéfinies séparément.
  - `--bs-warning-rgb` devient orange, car le `warning` de Bootstrap est jaune.
  - Le vert ITU (`#76b729`) reste un accent, en bordure de la navigation : du texte blanc dessus serait peu lisible.
- **Résultat** (captures dans `journal/seance-01/captures/`) : `liste-*.png`, `formulaire-*.png` et `detail-*.png`, à 360, 768 et 1280 px
- **Limites constatées** :

Comparaison Bootstrap / Tailwind : sans objet, le défi C n'a pas été choisi.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> Les balises sémantiques structurent la page selon le sens de chaque zone. 'header' contient l'en-tête, avec le logo, le titre et souvent le menu. 'nav' regroupe les liens de navigation. 'main' contient le contenu principal, propre à chaque page. 'footer' forme le pied de page, avec les contacts, les mentions et le copyright.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Quand le for du label correspond à l'id du champ, les deux sont reliés. Un clic sur le texte du label place alors le curseur dans le champ. Les lecteurs d'écran annoncent aussi le label avec le champ, ce qui rend le formulaire plus accessible.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> La classe col-md-6 ne s'applique qu'à partir du seuil md, soit 768 px. À 500 px, on est en dessous, donc la colonne prend toute la largeur. À 900 px, on est au-dessus, donc la colonne occupe la moitié de la ligne.

**4. Différence entre `container` et `container-fluid`**

> container a une largeur maximale qui change selon la taille de l'écran. Il est centré avec des marges sur les côtés. container-fluid occupe toujours 100 % de la largeur de la fenêtre, quelle que soit la taille de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Quand deux règles ont la même spécificité, c'est la dernière chargée qui s'applique. Il faut donc inclure style.css après Bootstrap pour que ses règles l'emportent.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS fait gagner du temps : il fournit une grille responsive, des composants prêts à l'emploi et un rendu cohérent sur tous les navigateurs. En contrepartie, il alourdit la page avec du CSS souvent inutilisé et donne des sites qui se ressemblent. Il faut aussi apprendre ses classes et parfois surcharger ses styles pour personnaliser le design

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
