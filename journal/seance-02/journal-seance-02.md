# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 002497 |
| **Nom et prénom** | RAKOTOARIVONY Tianasoa Cedric |
| **Date** | 23/12/2026 |
| **Durée réelle** |1H30 |
| **Dépôt public** | https://github.com/tianasoaCedric/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 10 Pro, PHP 8.3.38 (NTS, x64) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20min | 1 | `schema.sql`, `inc/db.php`, `init.php` : base SQLite créée, 4 équipements | | |
|30 min| 2 | `liste.php` : tableau lu dans la base, pastille selon l'état, message si la liste est vide | | |
|5 min | 3 | `formulaire.php` : validation côté serveur, transaction, redirection | | |
|5 min | 4 | `detail.php` : fiche, historique des prêts, erreur 404 | | |
|5 min | 5 | `inc/header.php` et `inc/footer.php` utilisés par toutes les pages | | |
|10 min | 6 | Injection SQL et XSS reproduites en local, puis corrigées | | |
|10 min| 7 | Défi A : `retour.php` | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : les deux exécutions affichent la même chose : « Base créée : 4 équipements ». Mais la deuxième fois, le script efface les tables et les recrée, donc tous les prêts ajoutés entre-temps disparaissent. `PDO::ERRMODE_EXCEPTION` sert à être prévenu quand une requête SQL échoue : PHP s'arrête avec un message clair au lieu de continuer comme si de rien n'était. On ne versionne pas le `.sqlite` parce qu'il change à chaque prêt, et qu'il suffit de lancer `php init.php` pour le refaire.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : aucune différence à l'écran, `<?= ... ?>` est juste un raccourci de `<?php echo ... ?>`, plus agréable à lire au milieu du HTML. Le `(int)` force l'id à être un nombre. Comme ça, on est sûr que rien d'autre ne se glisse dans le lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : F5 recharge simplement la page de l'équipement, et le prêt n'est pas enregistré une deuxième fois. Sans la redirection, le navigateur demanderait s'il faut renvoyer le formulaire. Dans cette application, le deuxième envoi serait quand même refusé, puisque l'équipement est déjà « Prêté ». Mais sans cette vérification, on aurait le même prêt en double.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 33 lignes étaient les mêmes dans les quatre pages : 24 en haut (en-tête et menu) et 9 en bas (pied de page). Si le fichier est introuvable, `require` arrête tout, alors que `include` affiche un avertissement et continue. Le point fragile, c'est que `header.php` compte sur `$titre` et `$actif`, mais rien n'oblige la page à les définir. Si on en oublie une ou qu'on se trompe de nom, on ne le voit qu'en ouvrant la page. On peut aussi écraser une variable sans le vouloir en réutilisant le même nom.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non. La requête préparée protège seulement la base : ce que tape l'utilisateur reste une valeur et ne devient jamais du SQL. Par contre, si quelqu'un met `<script>` dans son nom, il est enregistré normalement et le problème arrive au moment de l'afficher. C'est là que l'échappement sert. Il faut donc les deux, l'un ne remplace pas l'autre.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Les cinq erreurs s'affichent (nom, e-mail, les deux dates, équipement). Test envoyé en ligne de commande, car le navigateur bloque les champs vides à cause de `required` | Oui |
| E-mail invalide | Message « L'adresse e-mail n'est pas valide. », et ce qui était déjà rempli reste dans le formulaire | Oui |
| Retour antérieur à la sortie | Message « Le retour prévu ne peut pas précéder la sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est ajouté, l'équipement passe à « Prêté » et on arrive sur sa page | Oui |
| Actualisation (F5) après enregistrement | La page se recharge, le prêt n'apparaît qu'une seule fois | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Envoi forcé de l'équipement 2 : refusé avec « L'équipement choisi n'est pas disponible. », rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  ```php
  $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
  ```
- **Recherche normale** (valeur saisie et résultat) : `Ordinateur`, 1 équipement
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  ```sql
  SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference
  ```
  Les 4 équipements s'affichent. L'apostrophe ferme le texte trop tôt, et le reste de la saisie est lu comme du SQL. Le plus surprenant, c'est que `'1'='1'` n'y est pour rien : avec le `%` ajouté à la fin par le code, il devient `'1'='1%'`, qui est faux. Ce qui affiche tout, c'est `LIKE '%'`, qui accepte n'importe quel nom.
- **Correction appliquée** (copiez la ligne de code) :
  ```php
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
  $requete->execute(['q' => "%$q%"]);
  ```
- **Résultat après correction** : « Aucun équipement ». Le site cherche vraiment un équipement qui porterait ce nom, et il n'y en a pas

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : la balise `<script>` est envoyée telle quelle dans le HTML (à compléter : ce que vous voyez dans le navigateur)
- **Explication** : le navigateur ne peut pas savoir que ce texte vient d'un utilisateur. Il voit une balise `<script>`, donc il l'exécute, et cela arriverait à toutes les personnes qui ouvrent la page
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. Les chevrons sont transformés en `&lt;` et `&gt;`, donc le nom s'affiche comme du simple texte

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : le bouton « Enregistrer le retour » n'apparaît que si le prêt est en cours. `retour.php` n'accepte que POST, pour qu'un simple lien ne puisse pas valider un retour. Il note la date du jour et remet l'équipement à « Disponible », les deux dans une transaction : soit tout passe, soit rien ne change. Si on renvoie le même retour une deuxième fois, il est refusé.
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : il n'y a pas de connexion, donc n'importe qui peut enregistrer un retour à la place d'un autre

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
