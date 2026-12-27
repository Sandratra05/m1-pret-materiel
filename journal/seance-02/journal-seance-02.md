# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003126                                       |
| **Nom et prénom**             | RABENANAHARY Sandratra                          |
| **Date**                      | 23/12/2026                                      |
| **Durée réelle**              | 9h                                              |
| **Dépôt public**              | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`        |
| **Dernier commit**            | Séance 2 : Tag créé et poussé                   |
| **Système et version de PHP** | Linux Ubuntu 26.04 et PHP 8.5.4                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☒   | ☐   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☒   | ☐   |
| Requêtes préparées                     | ☐   | ☒   | ☐   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☒   | ☐   |
| Échappement et failles XSS             | ☐   | ☒   | ☐   | ☐   |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                 | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 17:30 | 1      | Compléter les trous des trois fichier.<br>Execution de php init.php et le message affiche bien 4 équipements.<br>Verification que data/pret.sqlite n'est pas versionné.<br>Taper `php init.php` une deuxieme fois |                       |                  |
| 18:05 | 2      | Compléter les trous du fichier `liste.html`.<br>Intégration de la pastille en ajoutant une condition.                                                                                                             |                       |                  |
| 18:30 | 3      | Ajout de la requête et dynamisation des équipements                                                                                                                                                               |                       |                  |
| 19:20 | 3      | Présélection d'un équipement mis dans l'URL                                                                                                                                                                       |                       |                  |
| 19:40 | 3      | Ajout de la validation du formulaire et renvoi des erreurs                                                                                                                                                        |                       |                  |
| 21:00 | 3      | Ajouter une transaction pour que l'insertion et la mise à jour dans la base soit transactionnelle<br>Redirection vers la page liste<br>Petite modification de la page liste                                       |                       |                  |
| 21:40 | 4      | Envoi de l'ID de l'équipement pour voir les détails de l'équipement                                                                                                                                               |                       |                  |
| 21:45 | 4      | Ajout de la requête pour prendre l'historique des prêts d'un équipement et affichage de ce dernier                                                                                                                |                       |                  |
| 22:00 | 4      | Affichage d'erreur 404 si l'id n'existe pas<br>Ajout d'une condition où le bouton "Emprunter" s'affiche que lorsque l'équipement est disponible<br>Requête préparée et affichage échappée                         |                       |                  |
| 22:15 | 5      | Création de `header.php` et `footer.php` pour mettre la navigation et le footer<br>Include de ces derniers dans les fichiers pour les utiliser<br>Garder les pages actives                                        |                       |                  |
| 10:15 | 6      | Ajouter un champ de recherche et modifier la requête SQL<br>Tester la requête avec la concaténation puis tester avec une requête préparée                                                                         |                       |                  |
| 10:35 | 6      | Suppression de l'échappement dans le nom de l'emprunteur dans `detail.php`<br>Enregistrement d'un prêt au nom de `<script>alert('XSS')</script>`<br>Re-ajout de l'échappement et vérification des pages           |                       |                  |
| 16:45 | 7      | Modification de la requête de recherche<br>Ajout du select pour les états des équipements<br>Tester la recherche complète<br>Compléter le journal et les captures                                                 |                       |                  |
|       |        |                                                                                                                                                                                                                   |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Il n'y a aucune différence de comportement entre php init.php lancé une 1ere fois et une 2nde fois
> `PDO::ERRMODE_EXCEPTION` envoie une exceptions dès qu'il y a une erreur pendant l'utilisation du PDO
> Le fichier `.sqlite` n'est pas versionné parce que j'ai ajouté `data/*.sqlite` dans le fichier .gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a pas de différence entre  `<?= ... ?>` et `<?php echo ... ?>`,  `<?= ... ?>` est juste une écriture différente de `<?php echo ... ?>`
> On mets `(int)` devant `$eq['id']` pour assurer que la valeur de id soit un entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Il ne se passe rien si on actualise après un enregistrement parce que les données sont sauvegardées dans la base. Le résultat serait toujours le même sans redirection car c'est transactionnel, et en plus la redirection se passe après le commit

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :
> En-tête : 7 lignes
> Navigation : 24 lignes
> Pied de page : 5 lignes
> 
> La différence entre `include` et `require` c'est que require est vraiment un besoin de la page, si le fichier dans `require` a des erreurs alors toute la page ne fonctionnera pas. Mais si `include` plante, ca n'affecte pas totalement la page. (ca ne bloque pas la page)
> 
> Si le projet grandit, il devient difficile de savoir d'ou proviennent les variables, et ou vont les variables, leurs utilites dans le code etc... donc ce sera difficile de debugger à un certain moment




**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requête préparée sert à proteger l'application contre les injections SQL seulement, et l'échappement HTML sert a proteger l'application contre les attaques XSS donc ils ne sont pas interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                             | Résultat observé                                                                                                                                                                                                                                        | Conforme au cahier des charges ? |
| -------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                  | Le navigateur me dit de compléter le champ du Nom de l'emprunteur (plus exactement : Veuillez compléter ce champ)                                                                                                                                       | Oui                              |
| E-mail invalide                                                                  | Le navigateur me dit : "Veuillez saisir une adresse e-mail valide"                                                                                                                                                                                      | Oui                              |
| Retour antérieur à la sortie                                                     | L'exception que j'ai écrit est levée : "La date de retour ne peut pas être antérieure à la date de sortie."                                                                                                                                             | Oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      | Cela marche très bien, sans aucune erreur                                                                                                                                                                                                               | Oui                              |
| Actualisation (F5) après enregistrement                                          | Il n'y a aucun changement, le résultat reste le même                                                                                                                                                                                                    | Oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Je ne vois que les équipements disponible alors je ne peux pas choisir un équipement déjà prêté, mais lorsque je change la valeur du champ dans les outils de développement, mon exception est levée : "L'équipement sélectionné n'est pas disponible." | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : Cam -> Affiche l'équipement caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'=1%' ORDER BY reference`, toutes les équipements sont affichés, 
- **Correction appliquée** (copiez la ligne de code) : 
```php
$sql = "SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference";
  
$stmt = $pdo->prepare($sql);
$stmt->execute(['q'=> '%'. $q .'%']);
```
- **Résultat après correction** : Rien ne s'affiche dans la liste. Il est donc écrit "Aucun équipement" dans le tableau

### Expérience B : faille XSS

- **Ligne de code sans échappement** : 
```php
<li><?= $histo['emprunteur'] ?> · <?= e($histo['date_sortie']) ?> → <?= ($histo['date_retour_effective'] != NULL) ? e($histo['date_retour_effective']) : 'Non retourné' ?></li>
```
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Dès que j'arrive sur la page de détail, il y a une alerte XSS qui s'affiche.
- **Explication** : PHP lit le code petit à petit, et quand il voit le nom et que c'est une balise <script></script>, il exécute directement ce dernier.
- **Correction appliquée et résultat** : j'ai ajouté l'échappement et mtn, le nom de l'emprunteur devient : <script>alert('XSS')</script>

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10min, Je n'ai pas su comment faire pour garder les pages actives de la navigation.
- **Prompt envoyé** : j'ai effacer les codes redondants et je les ai mis dans un fichier php pour ensuite faire include
mais pourtant, par exemple pour la navigation, il y a les pages actives etc. comment je fais our que ca reste dynamique ?
- **Réponse retenue** (résumé) : je peux utiliser une variable qui est `$_SERVER['PHP_SELF]` qui va retourner le nom du fichier qui exécute le script
- **Réponse rejetée ou modifiée**, avec la raison : elle m'a envoyé avec un code redondant (plusieurs conditions if)
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : j'ai directement testé dans le navigateur et ca fonctionne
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
| ---------------------- | ------------- | ---------- | ---------------- |
|                        |               |            |                  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : 
	- J'ai d'abord modifié la requête SQL
		```sql
		SELECT * FROM equipements WHERE designation LIKE :q AND etat LIKE :etat ORDER BY reference
		```
	- J'ai ensuite modifié le execute :
		```php
		$stmt->execute(['q'=> '%'. $q .'%', 'etat' => '%'. $etat .'%']);
		```
	- J'ai ensuite ajouté le select des états
	- J'ai testé ensuite si la recherche fonctionne
- **Résultat** (captures dans `journal/seance-02/captures/`) :
	La recherche fonctionne très bien.
- **Limites constatées** : J'ai encore écrit les états en dur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET est utilisé pour récuperer des données dans la base de données ou depuis une page vers un autre page. Par exemple dans `liste.php`, l'input recherche va envoyer des données vers elle-même, et elle peut accéder à ces données depuis `$_GET`
> POST est utilisé pour insérer ou modifier des données dans la base de données. Par exemple dans `formulaire.php`, on insère les données du prêt dans la base.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée est plus sure en ce qui concerne les injections SQL (on ne peut pas envoyer des requêtes qui peuvent dysfonctionner la base de données.) 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` permet à des balises html d'être de vraies string. Par exemple, `<h1>Hello !</h1>` le navigateur ne mets pas Hello ! en h1 mais mets vraiment les caractères comme elles sont.

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> `include` ne bloque pas la page s'il n'est pas chargé ou s'il y a des erreurs dans son contenu.
> `require` bloque la page car la page a vraiment besoin de lui pour fonctionner.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Les requêtes sont tous dans les pages, en dur. Et il pourrait donc y avoir plusieurs requêtes SQL dans une seule page et ce n'est pas scalable.
> `formulaire.php` a un défaut car il envoi les données du formulaire à lui-même. 

---

## 9. Bilan

- **Une notion maintenant claire** : Les requêtes prépares 
- **Une notion encore floue** : Les syntaxes pour la connexion avec PDO.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : db.php, ligne 7
	db.php, ligne 9
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Les requêtes SQL directement dans la page
  2. Les pages qui traitent eux-mêmes les traitements d'un formulaire. 
  3. La connexion PDO reste toujours ouvert.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☒   | ☐   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☒   | ☐   |
| Requêtes préparées                     | ☐   | ☐   | ☒   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☐   | ☒   |
| Échappement et failles XSS             | ☐   | ☒   | ☐   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
