# Journal de la séance 5 : Flight PHP

|                                           |                                                     |
| ----------------------------------------- | --------------------------------------------------- |
| **Numéro ETU**                            | ETU003126                                           |
| **Nom et prénom**                         | RABENANAHARY Sandratra                              |
| **Date**                                  | 29/12/2026                                          |
| **Durée réelle**                          | 6h                                                  |
| **Dépôt public**                          | https://github.com/Sandratra05/m1-pret-materiel     |
| **Chemin de ce journal**                  | `journal/seance-05/journal-seance-05.md`            |
| **Dernier commit**                        | Séance 5 : Terminé                                  |
| **Système et version de Composer et PHP** | Linux (Ubuntu 26.04) et Composer 2.9.5 et PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                                         | 1   | 2   | 3   | 4   |
| ------------------------------------------------------------------ | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)          | ☐   | ☒   | ☐   | ☐   |
| Déclarer des routes avec contraintes                               | ☐   | ☒   | ☐   | ☐   |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐   | ☒   | ☐   | ☐   |
| Lire le code source d'une bibliothèque                             | ☒   | ☐   | ☐   | ☐   |
| Comparer code maison et framework                                  | ☐   | ☒   | ☐   | ☐   |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
1. La fonction `vue()` 
2. La classe `Router.php`
3. `autoload.php`

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                            | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 09:54 | 1      | Regarder la documentation de Flight PHP.<br>Completer les trous dans `composer.json`.<br>Regénération du chargeur avec `composer dump-autoload`                                                                                              |                       |                  |
| 09:58 | 1      | Suppression de `app/autoload.php` et remplacement des `require`<br>Lancer `php tests/modeles.php`                                                                                                                                            |                       |                  |
| 10:14 | 2      | Compléter les trous en regardant la documentation de Flight PHP                                                                                                                                                                              |                       |                  |
| 10:20 | 2      | Transformation des contrôleurs en une classe sans héritage                                                                                                                                                                                   |                       |                  |
| 10:35 | 2      | Suppression des fichiers `Router.php`, `Request.php` et  `Controller`<br>Tester les endpoints du TP                                                                                                                                          |                       |                  |
| 19:48 | 3      | Rajouter les autres routes dans `routes.php`<br>Ajouter les fonctions d'aide `afficher()`, `erreur()` et `redirect()`<br>Modification de `AccueilController` en enlevant l'extends et utiliser la fonction `afficher`<br>Tester si ça marche |                       |                  |
| 19:55 | 3      | Modifier `EquipementController` en modifiant les `vue()` par `afficher`<br>Tester si `/equipements` et `/equipements/1` fonctionne                                                                                                           |                       |                  |
| 20:10 | 3      | Modifier `PretController` en modifiant `vue()` par `afficher` et utiliser les `Flight::request()` pour accéder aux données.<br>Tester si l'enregistrement et le retour fonctionnent                                                          |                       |                  |
| 20:27 | 4      | Ecriture du tableau de comparaison                                                                                                                                                                                                           |                       |                  |
| 16:49 | 5      | Ouverture et recherche où Flight transforme `@id:[0-9]+` en expression régulière<br>Tester  `GET /prets/3/retour` et regarder le code source pour savoir quelle partie du code décide de cela.                                               |                       |                  |
| 17:09 | 5      | Regarder le code source `Route.php` et `Engine.php`                                                                                                                                                                                          |                       |                  |
| 17:14 | 6      | Grouper les routes avec `Flight::groupe`<br>Tester si les routes fonctionnent encore                                                                                                                                                         |                       |                  |
| 17:25 | 6      | Création du filtre et tester si ça écrit bien dans `access.log`                                                                                                                                                                              |                       |                  |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient les dépendances du projet Flight. On le versionne pour pouvoir mettre à jour les dépendances en local et sur GitHub
> `composer install` installe les dépendances et les mets dans `vendor/`
> `composer update` installe les dernières versions des dépendances et mettre à jour `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur.
> Il y a une erreur interne du serveur (erreur 500)
> `500 Internal Server Error` - C'est parce que Flight transmet les paramètres de route en string. 

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend déjà en charge plusieurs partie du projet et donc moins de ligne de code. Même si le framework a déjà `Flight::route` je dois toujours écrire les codes.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight ajoute les en-têtes par rapport à mon routeur de la séance 4. La lecture de code source permet de voir comment fonctionne les rêquetes bloc par bloc. 

---

| Fonction                           | Séance 4 (code écrit par vous)                               | Séance 5 (Flight)                                                          | Lignes de code supprimées (estimation) |
| ---------------------------------- | ------------------------------------------------------------ | -------------------------------------------------------------------------- | -------------------------------------- |
| Lecture de la méthode et du chemin | `methode()` et `chemin()` dans `Request.php`                 | `Flight::route`                                                            | environ 9                              |
| Correspondance des routes          | `preg_match` dans `Router.php`                               | `Flight::route`                                                            | environ 15                             |
| Paramètres d'URL                   | regex dans `routes.php`                                      | `@id` dans `routes.php`                                                    | environ 1                              |
| Lecture de GET et POST             | `Request::get()` et `Request::post()`                        | `Flight::request()->query` pour GET et `Flight::request()->data` pour POST | envrion 10                             |
| Rendu des vues                     | Utilisation de `extract()`, `ob_start()` et `ob_get_clean()` | `Flight::render()` dans le helper `afficher()` de `helpers.php`            | environ 12                             |
| Réponses 404 et 405                | utilisation de `erreur`                                      | `Flight::map('notFound',`                                                  | envrion 9                              |
| Redirection                        | `header('Location: ...')`                                    | `Flight::redirect()`                                                       | environ 2                              |
| Chargement des classes             | `autoload.php`                                               | `vendor/autoload.php `                                                     | environ 8                              |
|                                    |                                                              |                                                                            |                                        |

## 3. Vérifications des routes avec Flight

| Test                                                                 | Résultat observé                                                                    | Conforme à l'attendu ? |
| -------------------------------------------------------------------- | ----------------------------------------------------------------------------------- | ---------------------- |
| `GET /`                                                              | Affichage de la page d'accueil                                                      | Oui                    |
| `GET /equipements/2`                                                 | Affichage de l'equipement Ordinateur portable                                       | Oui                    |
| `GET /equipements/abc`                                               | Affichage de <br>"Erreur 404<br><br>Page introuvable"                               | Oui                    |
| `GET /equipements/999`                                               | Affichage de<br>"Erreur 404<br><br>L'équipement n'existe pas."                      | Oui                    |
| `POST /prets/nouveau` avec des données invalides                     | Affichage des erreurs en dessous du titre                                           | Oui                    |
| `POST /prets/nouveau` avec des données valides (code de redirection) | Affichage de la page detail de l'equipement avec un message  "Pret enregistre"      | Oui                    |
| `GET /prets/3/retour` (route déclarée en POST seulement)             | Affichage du message " Erreur 405<br><br>Méthode non autorisée pour cette adresse." | Oui                    |
| `php tests/modeles.php`                                              | Toutes les tests est OK                                                             | Oui                    |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
`Route.php` et ligne 151 (utilisation de la fonction `preg_replace_callback`)
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 Method Not Allowed pour `GET /prets/3/retour`. c'est `Router.php` qui fait le matching mais c'est `Engine.php` qui décide vraiment pour le code.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Le code de redirection de Fligth est 303.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10min, meme apres avoir regardé la documentation de Fligt, je n'ai pas trouvé quelle partie du code décide des erreurs 404 ou 405
- **Prompt envoyé** : Dans quelle classe du code source de Flight PHP decide les erreurs par rapport à une methode. 

Ex : on fait un GET /save alors que ca doit etre un POST /save, alors ca va retourner un erreur 405
- **Réponse retenue (résumé)** : `Router.php` est celui qui fais le matching des URL, ensuite renvoie vers `Engine.php`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai regardé le code source pour vérifier si c'est bien vrai 
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 6, niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 15min, Je n'ai pas vu dans la documentation comment est-ce qu'on peut ecrire un fichier.
- **Prompt envoyé** : comment est-ce que je pourrais  ajouter un filtre qui journalise chaque requête dans un fichier sur Flight ?
- **Réponse retenue (résumé)** : Je peux ajouter un filtre `before` et un filtre `after` pour journaliser mes requêtes HTTP 
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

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
- **Démarche suivie** : 
	- J'ai regarder mes anciens projets PHP pour voir comment on groupe les requêtes avec `Flight::groupe`
	- J'ai ecrit le code 
	- J'ai testé si le routage fonctionne
	- J'ai regardé la documentation pour savoir comment écrire dans un fichier avec Flight PHP
	- Je n'ai pas trouvé et j'ai demandé à l'IA
	- L'IA m'a donné qlq bout de code pour voir comment est-ce que je pourrais faire
	- J'ai pris chaque petit bout de code et j'ai écris à la main pour bien comprendre son fonctionnement
- **Résultat** (captures dans `journal/seance-05/captures/`) : 
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer comporte déjà plusieurs fonctions et librairies qu'on pourrait directement utiliser, alors ce serait un plus dans un projet PHP 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Parce que composer.lock comporte les dépendances du projet, si on veu t installer les dependances dans un autre PC, on ne fait que `composer install` et `vendor/` est créé

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> En utilisant `Flight::route`, Flight peut associer une route à une méthode de contrôleur.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight ajoute les en-têtes par rapport à mon routeur de la séance 4.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> La validation des données avec `Validateur.php`'
> L'accès aux données.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Un micro-framework permet d'avoir une structure qu'on peut directement adopter.
> On peut s'en passer si on veut créer notre propre framework ou si notre projet est assez grand et a besoin d'un plus grand framework. 

---

## 9. Bilan

- **Une notion maintenant claire** : Routage
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. docker --version
Docker version 29.8.2, build 7fc2dff
  2. docker run hello-world

Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/

- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence                                                         | 1   | 2   | 3   | 4   |
| ------------------------------------------------------------------ | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)          | ☐   | ☐   | ☒   | ☐   |
| Déclarer des routes avec contraintes                               | ☐   | ☐   | ☒   | ☐   |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐   | ☐   | ☒   | ☐   |
| Lire le code source d'une bibliothèque                             | ☐   | ☒   | ☐   | ☐   |
| Comparer code maison et framework                                  | ☐   | ☒   | ☐   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
