# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003126                                       |
| **Nom et prénom**             | RABENANAHARY Sandratra                          |
| **Date**                      | 27/12/2026                                      |
| **Durée réelle**              |                                                 |
| **Dépôt public**              | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`        |
| **Dernier commit**            |                                                 |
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

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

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

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
