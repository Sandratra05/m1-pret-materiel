# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003126                                       |
| **Nom et prénom**             | RABENANAHARY Sandratra                          |
| **Date**                      | 27/12/2026                                      |
| **Durée réelle**              | 7h                                              |
| **Dépôt public**              | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`        |
| **Dernier commit**            | Séance 3 : Tag créé et poussé                   |
| **Système et version de PHP** | Linux (Ubuntu 26.04) et PHP 8.5.4               |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☒   | ☐   |
| Écrire une expression régulière simple                | ☐   | ☒   | ☐   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☒   | ☐   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒   | ☐   | ☐   | ☐   |
| Notions de sécurité d'un serveur web                  | ☒   | ☐   | ☐   | ☐   |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Les requêtes SQL directement dans la page
2. Les pages qui traitent eux-mêmes les traitements d'un formulaire. 
3. La connexion PDO reste toujours ouvert.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                       | Difficulté rencontrée                                                              | Solution trouvée                                                                                                           |
| ----- | ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| 18:00 | 1      | Mettre les lignes de codes dans `public/index.php`<br>Tester et vérifier les requêtes.                                                                                                                                                                                  |                                                                                    |                                                                                                                            |
| 18:06 | 1      | Compléter les trous de la fonctions `chemin_courant()`<br>Mettre `chemin_courant()` dans `public/index.php` pour tester si ça fonctionne comme il faut.                                                                                                                 |                                                                                    |                                                                                                                            |
| 18:10 | 1      | Déclaration des constantes dans `src/config.php`<br>Déplacement de `inc/db.php` vers `src/db.php`<br>Tester si la fonction connecter() fonctionne encore<br>Regarder la documentation de PDO pour que la connexion ne s'ouvre pas à chaque requête                      |                                                                                    |                                                                                                                            |
| 18:30 | 2      | Compléter les trous de `routes.php` et `router.php`<br>Modifier `index.php` pour rendre utiliser les fichiers dans `src/` et la fonction `repartir()`<br>                                                                                                               | J'ai eu du mal à compléter les trous car je ne savais pas les syntaxes à compléter | J'ai demandé à l'IA de m'expliquer ce que fait les lignes de codes, et de m'éclaircir sur les points que je dois compléter |
| 18:45 | 2      | Création des actions provisoires dans `actions.php` pour qu'ils retournent seulement les noms des fonctions et les valeurs des paramètres.<br>Création de la fonction `erreur()` dans `templates/` pour afficher correctement les erreurs dans la fonction `repartir()` |                                                                                    |                                                                                                                            |
| 19:07 | 2      | Tester `/`, `/equipements`, `/equipements/3`, `/equipements/abc`, `/prets/nouveau`, et un POST vers `/equipements`                                                                                                                                                      |                                                                                    |                                                                                                                            |
| 19:10 | 3      | Recherche sur `extract`, `ob_start` et `ob_get_clean`.<br>Mettre les fonctions dans `src/helpers`                                                                                                                                                                       |                                                                                    |                                                                                                                            |
| 22:30 | 3      | Reprendre les requêtes dans les pages et mettre dans `actions.php`<br>Mettre `header.php` et `footer.php` dans `templates/layout.php`                                                                                                                                   |                                                                                    |                                                                                                                            |
| 22:45 | 3      | Création de la fonction `vue()`<br>                                                                                                                                                                                                                                     | Je ne savais pas vraiment utiliser extract, ob_start et ob_get_clean               | J'ai fait des recherches avec l'aide de l'IA pour m'expliquer les fonctionnements des ces trois points                     |
| 23:12 | 3      | Création du gabarit `liste.php` (copier le contenu de `liste.php` de la séance 2 et adapter selon le cahier de charge). <br>Tester si la liste fonctionne bien.                                                                                                         |                                                                                    |                                                                                                                            |
| 23:30 | 3      | Création du gabarit `detail.php`. <br>Tester si le retour fonctionne bien.                                                                                                                                                                                              |                                                                                    |                                                                                                                            |
| 23:40 | 3      | Création du gabarit `erreur.php`                                                                                                                                                                                                                                        |                                                                                    |                                                                                                                            |
| 23:50 | 3      | Création du gabarit `formulaire.php`. Tester si ça les erreurs levées fonctionnent.<br>Tester si l'insertion fonctionne bien.                                                                                                                                           |                                                                                    |                                                                                                                            |
| 00:00 | 3      | Suppressions des pages                                                                                                                                                                                                                                                  |                                                                                    |                                                                                                                            |
| 09:21 | 4      | Test du routeur (9 routes testé)                                                                                                                                                                                                                                        |                                                                                    |                                                                                                                            |
| 09:35 | 5      | Faire l'expérience d'exposition de la base de données au navigateur                                                                                                                                                                                                     |                                                                                    |                                                                                                                            |
| 09:50 | 6      | Utilisation de `session_start()` pour garder les sessions.<br>Ajouter le message dans un `$_SESSION['message']`<br>Afficher `$_SESSION['message']` s'il existe dans `layout.php`                                                                                        |                                                                                    |                                                                                                                            |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant : le chemin de `/equipements` et `/equipements/` sont différents
> Après : le chemin de `/equipements` et `/equipements/` devient tous `/equipements`
> 
> Parce qu'on veut un seul point d'entrée unique pour l'application, qui est `index.php`, donc on renseigne public au serveur pour qu'il lance le serveur depuis le dossier `public/`

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'operateur `...` permet de transmettre chaque élément du tableau comme un argument distinct.
> Il faut distinguer 404 et 405 car ils disent deux choses differentes : 404 pour dire que la page est introuvable, tandis que 405 pour dire qu'on ne peut pas faire cette action (GET ou POST)

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier est accessible directement depuis le navigateur (`index.php`).
> L'en-tête et le pied de page étaient réécrits dans toutes les pages, maintenant ils sont réécrits qu'une seule fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Il ne faut surtout pas envoyer la base de données, les mots de passe et les fichiers de configurations au navigateur. Il faut garder ces fichiers dans les sources.

---

## 3. Tests du routeur (partie 4)

| Test                                     | Résultat observé                                                                    | Conforme à l'attendu ? |
| ---------------------------------------- | ----------------------------------------------------------------------------------- | ---------------------- |
| `GET /`                                  | Affichage de la page d'accueil                                                      | Oui                    |
| `GET /equipements/`                      | Affichage de la liste des équipements                                               | Oui                    |
| `GET /equipements/3?q=x`                 | Affichage du détail de l'équipement 3                                               | Oui                    |
| `GET /equipements/999`                   | Affichage du message " Erreur 404<br><br>L'équipement n'existe pas"                 | Oui                    |
| `GET /equipements/abc`                   | Affichage du message " Erreur 404<br><br>Page introuvable"                          | Oui                    |
| `POST /equipements`                      | Affichage du message " Erreur 405<br><br>Méthode non autorisée pour cette adresse." | Oui                    |
| `GET /prets/3/retour`                    | Affichage du message " Erreur 405<br><br>Méthode non autorisée pour cette adresse." | Oui                    |
| `POST /prets/3/retour` (prêt déjà rendu) | Affichage du message " Erreur 404<br><br>Prêt introuvable ou déjà retourné."        | Oui                    |
| `GET /index.php`                         | Affichage du message " Erreur 404<br><br>Page introuvable."                         | Oui                    |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : j'ai testé `http://localhost:8000/pret.sqlite` et le navigateur a téléchargé un fichier pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : Code 404 : les pages sont introuvables.
- **Explication du risque** : si on expose la base de données dans `public/`, n'importe qui pourrait la télécharger 
- **Règle d'architecture retenue** : Il ne faut surtout pas envoyer la base de données, les mots de passe et les fichiers de configurations au navigateur. 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 12 min, j'ai fait des recherches sur la documentation de PHP mais je n'arrive pas à compléter correctement les trous.
- **Prompt envoyé** : est-ce que tu pourrais me completer les ___ et m'expliquer pourquoi il faut remplir avec ca et comment ca fonctionne ? 
- **Réponse retenue (résumé)** : (\d+) pour capturer des identifiant numérique dans l'URL,
`preg_match` permet de savoir si l'URL correspond à une expression régulière.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : Je sais maintenant l'utilité et l'utilisation de `preg_match` 

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 18 min, Je ne savais pas du tout comment utiliser `extract()`, `ob_start()` et `ob_get_clean()`, malgré plusieurs minutes de recherche.
- **Prompt envoyé** : c'est quoi extract(), ob_start() et ob_get_clean() ?? et comment les utiliser dans une fonction PHP ?
- **Réponse retenue (résumé)** : `extract` transforme les clés d'un tableau associatifs en variables PHP, `ob_start` mets tout cela en mémoire et `ob_get_clean` récupère le contenu de ce mémoire et la vide
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : A 3, ils peuvent créer un système MVC avec PHP.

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
	- Mettre `session_start()` au début de l'`index.php`
	- Mettre les messages après un prêt enregistrer ou un retour dans `$_SESSION['message']`
	- Si un `$_SESSION['message']` existe alors on affiche le message
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** : 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique c'est le fait d'exposer un seul fichier au navigateur, et c'est ce fichier qui va rediriger les requêtes. Dans la seance 2, tous les fichiers sont envoyés au navigateurs, mais maintenant, seul `index.php` est envoyé au navigateur.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Car le fichier qui va être exposé est `index.php`, et il est dans le dossier `public`

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'url complet écrit dans le navigateur. On isole le chemin on utilisant `parse_url`

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Erreur 404 : la page ou la ressource demandé n'existe pas
> Erreur 405 : on ne peut pas effectuer la requête parce que la methode ne correspond pas au methode demandée 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` permet de capturer le HTML et le mets en mémoire
> `ob_get_clean()` récupère le HTML en mémoire et ferme la mémoire. 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Il y a des requêtes qui reviennent souvent et peuvent-être simplifiée.
> `src/` contient les connexion bases, le config, les actions, les routes, le router... des choses qu'on peut bien séparer pour que ça soit scalable.

---

## 9. Bilan

- **Une notion maintenant claire** : Le point d'entrée unique
- **Une notion encore floue** : `ob_start` et `ob_get_clean`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les requêtes dans actions sont presque redondants. 
  2. Accès base, routes, router,... tous dans `src/`
  3. Les fichiers dans `templates` n'est pas catégorisé 
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☒   | ☐   |
| Écrire une expression régulière simple                | ☐   | ☐   | ☒   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☐   | ☒   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐   | ☒   | ☐   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | ☒   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
