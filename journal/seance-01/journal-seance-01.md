# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                 |
| ------------------------ | ----------------------------------------------- |
| **Numéro ETU**           | ETU003126                                       |
| **Nom et prénom**        | RABENANAHARY Sandratra                          |
| **Date**                 | 21/12/2026                                      |
| **Durée réelle**         |                                                 |
| **Dépôt public**         | https://github.com/Sandratra05/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`        |
| **Dernier commit**       |                                                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | ☒   |
| Formulaire HTML                   | ☐   | ☐   | ☒   | ☐   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☒   | ☐   |
| Grille Bootstrap                  | ☐   | ☒   | ☐   | ☐   |
| Tests responsive                  | ☐   | ☐   | ☒   | ☐   |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Difficulté rencontrée                                                      | Solution trouvée                                 |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------- | ------------------------------------------------ |
| 19:42 | 1      | Squelette `liste.html` complété, 3 équipements saisis.                                                                                                                                                                                                                                                                                                                                                                                                                     | La page validator.w3.org ne fonctionne pas : 503 service unavailable       | Rechercher des alternatives de validateur HTML   |
| 19:59 | 2      | Squelette `formulaire.html` complété avec ajout de l'en-tête, navigation et pied de page de `liste.html`. Test de validation native réussi.                                                                                                                                                                                                                                                                                                                                |                                                                            |                                                  |
| 20:30 | 3      | Ajout de navbar responsive avec 2 liens, un bouton de repli sur mobile et lien de la page courante visible.<br><br>Centralisation du contenu dans un conteneur avec des marges verticales cohérentes<br><br>Ligne rayée, survol et état affiché en pastille de couleur<br><br>Ajout de bouton voir avec contour bleu<br><br>Champs pleine largeur et les deux dates côte à côte<br><br>Bouton "Enregistrer le prêt"<br><br>Footer discret, centré et séparé du contenu<br> | Le toggle menu du navbar ne fonctionnait lorsque c'était en version mobile | Il fallait ajouter le script bundle de Bootstrap |
| 22:50 | 4      | Tester la resposive des deux pages. <br><br>Correction du débordement du tableau sur mobile<br>                                                                                                                                                                                                                                                                                                                                                                            |                                                                            |                                                  |
|       | 5      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                            |                                                  |
|       | 6      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                            |                                                  |
|       |        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                            |                                                  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. 
> Il faut séparer `thead` et `tbody` pour avoir une structure logique des balises.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : l'`id` est utilisé pour les sélécteurs CSS tandis que `name` est utilise pour les requetes GET et POST des formulaires
> Le `name` sera utilisé par PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie strictement en dessous de 992px
> C'est la classe container qui commande ce seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 11 min, j'ai écrit le lien sur le navigateur mais il y a eu une erreur 503 Service Unavalaible
- **Prompt envoyé** : Donne moi des alternatives de validateur html
- **Réponse retenue** (résumé) : Les meilleures alternatives aux validateurs HTML classiques (comme ==le service W3C ou CSS/CSE HTML Validator==)
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : j'ai tapé CSS/CSE HTML Validator et j'ai cliqué sur le lien https://www.cssportal.com/html-validator/ pour valider mon `liste.html`
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 15 min, J'ai vérifier la version du bootstrap et de la documentation, j'ai laissé intact le code recopié depuis bootstrap
- **Prompt envoyé** : quelles sont les raisons pour lesquelles un toggle de menu ne fonctionnerait pas avec un bootstrap v 5.3.3 ?
- **Réponse retenue** : Bootstrap JavaScript n'est pas chargé
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : J'ai oublié de mettre le script Javascript avant le body, et quand j'ai ajouté, ça a marché
- **Apprentissage** : Il ne faut jamais oublier le script de bootstrap quand on utilise bootstrap

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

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
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
