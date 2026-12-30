# Journal de la séance 6 : Docker

|                                  |                                                 |
| -------------------------------- | ----------------------------------------------- |
| **Numéro ETU**                   | ETU003126                                       |
| **Nom et prénom**                | RABENANAHARY Sandratra                          |
| **Date**                         | 30/12/2026                                      |
| **Durée réelle**                 |                                                 |
| **Dépôt public**                 | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal**         | `journal/seance-05/journal-seance-05.md`        |
| **Dernier commit**               |                                                 |
| **Système et version de Docker** | Linux (Ubuntu 26.04) et Docker 29.8.2           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                               | 1   | 2   | 3   | 4   |
| -------------------------------------------------------- | --- | --- | --- | --- |
| Lancer et arrêter un conteneur                           | ☐   | ☐   | ☐   | ☒   |
| Lire un `Dockerfile`                                     | ☐   | ☐   | ☒   | ☐   |
| Écrire un fichier Docker Compose                         | ☐   | ☒   | ☐   | ☐   |
| Utiliser un volume pour conserver des données            | ☐   | ☒   | ☐   | ☐   |
| Configurer une application par variables d'environnement | ☐   | ☒   | ☐   | ☐   |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

1. docker --version
Docker version 29.8.2, build 7fc2dff
2. docker run hello-world`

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

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                           | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 18:15 | 1      | Executer les commandes docker dans le terminale<br>Regarder la documentation pour savoir ce que ca veut dire --rm                                                                                                                           |                       |                  |
| 18:20 | 1      | Lancer les commande pour installer `composer` dans le conteneur et lancer `tests/modeles.php`                                                                                                                                               |                       |                  |
| 18:30 | 2      | Creation et ecriture dans `apache.conf` et `entrypoint.sh`                                                                                                                                                                                  |                       |                  |
| 18:35 | 2      | Regarder la documentation de docker pour voir un exemple de Dockerfile<br>Completer les trous du `Dockerfile`                                                                                                                               |                       |                  |
| 18:40 | 2      | Creation de `.dockerignore` et ecriture du fichier<br>Construction de l'image et lancement du conteneur.<br>Tester http://localhost:8080                                                                                                    |                       |                  |
| 18:53 | 3      | Regarder la documentation sur `docker-compose`<br>Rediger la 1ere partie du squelette du `docker-compose.yml` avec un service web, un port, un environnement et un volume<br>Adaptation de `config/config.php`                              |                       |                  |
| 19:34 | 3      | Lancer le build et faire un prêt et vérifier que le prêt est toujours la après un `docker compose down` => Le prêt est toujours présent.<br>Lancer le projet en local avec `php -S localhost:8000 -t public/` et tester si ça marche encore |                       |                  |
|       |        |                                                                                                                                                                                                                                             |                       |                  |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : `--rm` signifie supprimer un conteneur qui est pareil à ce qu'on télécharge.
> L'option `-v` c'est pour que PHP affiche la version du PHP installé
> Parce que la version du PHP du conteneur est propre au conteneur, donc c'est vraiment deux environnements différents. 

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : On copie les deux en premier parce qu'on doit installer les dépendances du projet en premier, en plus juste après la copie il y a un `composer install`
> S'il n'y a aucun modification, la 2e construction se fait très vite. 
> Apache sert `public/` car le projet a un point d'entrée unique qui est `index.php` qui est dans le dossier `public/`

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l'environnement car on est dans un conteneur, et il serait mieux de le faire dans l'environnement pour que ca soit propre au conteneur
> `docker compose down` supprime juste le conteneur et le réseau (network) mais `docker compose down -v` supprime aussi les volumes déclaré dans le `docker-compose.yml`

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | | |
| Logs du premier démarrage : création de la base | | |
| Logs d'un second démarrage : pas de recréation | | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | | |
| `docker compose down -v` puis `docker compose up` : état de la base | | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | | |
| `php tests/modeles.php` sur la machine hôte | | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
- **Expérience B : durée de la 2e construction sans modification** :
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
- **Expérience B : taille de l'image et couche la plus lourde** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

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
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> 

**2. Rôle d'un volume et exemple de donnée à y placer**

> 

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> 

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> 

**5. À quoi sert un fichier `.dockerignore` ?**

> 

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.
  2.
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
