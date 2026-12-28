# Journal de la séance 4 : MVC fait maison

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003126                                       |
| **Nom et prénom**             | RABENANAHARY Sandratra                          |
| **Date**                      | 28/12/2026                                      |
| **Durée réelle**              |                                                 |
| **Dépôt public**              | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-04/journal-seance-04.md`        |
| **Dernier commit**            |                                                 |
| **Système et version de PHP** | Linux (Ubuntu 26.04) et PHP 8.5.4               |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                                | 1   | 2   | 3   | 4   |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐   | ☒   | ☐   | ☐   |
| Utiliser les espaces de noms et le chargement automatique | ☒   | ☐   | ☐   | ☐   |
| Séparer modèle, vue et contrôleur                         | ☐   | ☐   | ☒   | ☐   |
| Écrire un test automatisé simple                          | ☒   | ☐   | ☐   | ☐   |
| Expliquer une règle de dépendance entre couches           | ☐   | ☒   | ☐   | ☐   |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
> Elle les traite tous

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                    | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 10:57 | 1      | Completer les trous de `Database.php` et `Equipement.php`                                                                                                                                                                                                            |                       |                  |
| 11:02 | 1      | Ecrire les méthodes `tous(string $recherche = '')`, `disponibles()`, `estDisponible(int $id)` et `decompte()` dans `Equipement.php`                                                                                                                                  |                       |                  |
| 13:41 | 2      | Regarder les documentations sur `spl_autoload_register`<br>Compléter les trous de `autoload.php` et `public/index.php`                                                                                                                                               |                       |                  |
| 13:50 | 2      | Ecrire `essai.php` qui va appeler `Equipement::tous()`<br>Tester si cela fonctionne avec `php init.php` et ensuite `php essai.php`<br>Suppresions de essai.php                                                                                                       |                       |                  |
| 14:01 | 3      | Ecriture de `Request.php` avec les methodes `methode()`, `chemin()`, `get($cle)` et `post($cle)`                                                                                                                                                                     |                       |                  |
| 14:17 | 3      | Ecriture de `Controller.php` avec les methodes `vue()`, `rediriger()` et `erreur()`.                                                                                                                                                                                 |                       |                  |
| 14:30 | 3      | Ecriture de `Router.php`                                                                                                                                                                                                                                             |                       |                  |
| 14:40 | 3      | Ecriture de `AccueilController.php` avec la methode `index()`<br>Tester si ca fonctionne                                                                                                                                                                             |                       |                  |
| 14:58 | 3      | Ecriture de `EquipementController.php` avec les methodes `liste()` et `detail($id)`<br>Modification de `Equipement.php` pour ajouter l'état dans la recherche.<br>Tester si la liste et le détail fonctionne                                                         |                       |                  |
| 15:21 | 3      | Ecriture de `Pret.php` avec la methode `deEquipement($id)`, `valider($valeurs)`, `enregistrer($valeurs)` et `rendre($id)`                                                                                                                                            |                       |                  |
| 15:40 | 3      | Ecriture de `PretController.php` avec les methodes `formulaire()`, `enregistrer()`, `retour($id)`                                                                                                                                                                    |                       |                  |
| 15:51 | 3      | Tester si toutes les pages fonctionnent bien comme dans la séance 3                                                                                                                                                                                                  |                       |                  |
| 18:54 | 4      | Ecrire le script de test dans `modeles.php`                                                                                                                                                                                                                          |                       |                  |
| 19:20 | 5      | Ajouter une fonction `diffDatesEnJours` dans `helpers.php`<br>Ajouter la condition dans `valider` pour la validation du formulaire.                                                                                                                                  |                       |                  |
| 19:30 | 5      | Vérifier les notes des `grep`                                                                                                                                                                                                                                        |                       |                  |
| 19:35 | 6      | Ajout de la classe `Validateur.php` avec les fonctions : `erreurs`, `estVide`, `ajouterErreur`, `obligatoire`, `email` et `date`<br>Instanciation de `Validateur` dans la fonction `valider` et modification des lignes de validations et de vérification de format. |                       |                  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une méthode signifie qu'on peut appeler la méthode sans instancier la classe.
> La connexion est conservée dans une propriété statique pour garder une seule connexion pendant l’exécution du script 
> `self::` désigne la classe elle-même mais `$this->` désigne l'instance courant (pour accéder aux propriétés ou au méthodes d'une instance)  

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur lorsqu'une classe n'a pas encore été chargéé.
> Si le nom du fichier ne correspond pas au nom de la classe, alors PHP lève une exception pour dire que la classe n'existe pas

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` du contrôleur de base est publique car dans toute l'application il affiche les erreurs 404 et 405, s'il est `protected` on ne pourrait pas l'appeler.
> La validation dans le modèle permet au contrôleur d’être plus léger et simple, mais aussi les règles de prêt reste au même endroit. 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : La partie où le contrôleur renvoi le formulaire avec les erreurs ne peut pas être testé parce qu'on ne peut pas voir même si on appelait la fonction `afficherFormulaire()` 
> Les parties HTML avec des erreurs d'affichage ne peut-être testé car ce n'est pas possible avec le script actuel 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : 2 fichiers : `helpers.php` et `Pret.php`. Par rapport à celui de la séance 2, il est plus facile de lire le code, et plus facile à maintenir si plus tard il y a des mises à jour de la règle de gestion.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test                                                        | Résultat observé                               | Conforme à l'attendu ? |     |     |
| ----------------------------------------------------------- | ---------------------------------------------- | ---------------------- | --- | --- |
| Nombre de vérifications écrites et nombre réussies          | 10 vérifications écrites et 10 nombre réussies | Oui                    |     |     |
| `grep -rn "Database" app/Controllers app/Views`             | Il n'y a rien du tout                          | Oui                    |     |     |
| `grep -rnE "echo\|<html\|<div" app/Models`                  | Il n'y a rien du tout                          | Oui                    |     |     |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views`          | Il n'y a rien du tout                          | Oui                    |     |     |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) |                                                |                        |     |     |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :
	- J'ai ajouté une fonction qui calcule la différence de jours entre deux date (j'ai mis cette fonction dans `helpers.php`.
	- J'ai ajouté une condition dans la fonction `valider()`
	- Fichiers modifiés : `Pret.php` et `helpers.php`
- **Même modification dans la séance 2 : fichiers concernés** :
	- j'aurai ajouté la même fonction et même condition mais cette fois-ci tous dans `formulaire.php`
- **Conclusion sur la séparation des responsabilités** :
> Le fait de séparer les responsabilités permet de mieux gérer la règle de gestion, si plus tard il y aura des changements, on peut facilement l'ajouter.
---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.
> Aucun usage

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                                                                                                                                                                                                                                                                                                                     | Cause trouvée                                                        | Correction                                                                                                                                                 | Comment l'éviter                        |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------- |
| PHP Fatal error:  Uncaught Error: Class "App\Core\Database" not found in /home/zark/Bureau/ITU/Master-1/S7/Remise-a-niveau/m1-pret-materiel/seance-04/init.php:9<br>Stack trace:<br>#0 {main}<br>  thrown in /home/zark/Bureau/ITU/Master-1/S7/Remise-a-niveau/m1-pret-materiel/seance-04/init.php on line 9                                                                                               | J'ai oublié de décalrer l'`autoloader.php` qui charge le fichire     | J'ai ajouté `require_once __DIR__ . '/app/autoload.php';` dans `init.php`                                                                                  | Il ne faut pas oublier l'`autoload.php` |
| 127.0.0.1:59042 [500]: GET /installHook.js.map - Uncaught Error: Failed opening required '//app/autoload.php' (include_path='.:/usr/share/php') in /home/zark/Bureau/ITU/Master-1/S7/Remise-a-niveau/m1-pret-materiel/seance-04/public/index.php:3<br>Stack trace:<br>#0 {main}<br>  thrown in /home/zark/Bureau/ITU/Master-1/S7/Remise-a-niveau/m1-pret-materiel/seance-04/public/index.php on line 3<br> | Le racine du projet est déjà `/` alors c'est devenu `//autoload.php` | J'ai changé `RACINE . '../app/autoload.php'` par `require __DIR__ . '/../app/autoload.php';`<br><br>J'ai aussi utilisé `__DIR__` pour les autres `require` |                                         |
|                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                      |                                                                                                                                                            |                                         |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : 
	- Creation un par un des fonctions de validations dans `Validateur.php`
	- Appel de ces fonctions dans `Pret.php`
	- Tester un par un si les fonctions fonctionnent très bien
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modèle : Assure la logique métier et s'occupe de faire les appels ou insertion dans la base de données
> Vue : Assure l'interface utilisateur
> Contrôleur : Assure l'échange des données depuis le modèle vers la vue et vice versa 

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur est dépendant du modèle pour récupérer et gérer les données dans la base
> La vue est dépendant du contrôleur pour recevoir les données à afficher

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique permet de charger une classe qui n'a pas encore été chargé pourtant doit être utiliser.
> Il transforme le chemin de la classe (App\..\... devient app/.../...)

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Parce qu'on peut voir directement si la logique métier des fonctions déclarer fonctionnent très bien et retourne ce qu'on attend d'eux. 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Pour la méthode `static`, on peut appeler la fonction statique depuis n'importe quel fichier
> Ex : la méthode `connexion()` de `Database.php` est statique 
> Pour la méthode d'instance, elle est surtout utilisé pour garder la logique des classes dans l'application
> Ex : la méthode `estVide()` de `Validateur.php`

**6. Deux limites de ce MVC fait maison**

> 

---

## 9. Bilan

- **Une notion maintenant claire** : Séparation des 3 couches 
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. La fonction `vue()` 
  2. La classe `Router.php`
  3. `autoload.php`
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence                                                | 1   | 2   | 3   | 4   |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐   | ☐   | ☒   | ☐   |
| Utiliser les espaces de noms et le chargement automatique | ☐   | ☒   | ☐   | ☐   |
| Séparer modèle, vue et contrôleur                         | ☐   | ☐   | ☐   | ☒   |
| Écrire un test automatisé simple                          | ☐   | ☒   | ☐   | ☐   |
| Expliquer une règle de dépendance entre couches           | ☐   | ☒   | ☐   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
