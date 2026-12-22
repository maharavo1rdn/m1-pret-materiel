# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                  |
| :----------------------- | :----------------------------------------------- |
| **Numéro ETU**           | ETU003193                                        |
| **Nom et prénom**        | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                 | 21-22 décembre                                   |
| **Durée réelle**         | 3 heures                                         |
| **Dépôt public**         | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`         |
| **Dernier commit**       | # 2f18742                                        |
|                          |                                                  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                      | Difficulté rencontrée                                                                   | Solution trouvée                                                          |
| :---- | :----- | :--------------------------------------------------------------------- | :-------------------------------------------------------------------------------------- | :------------------------------------------------------------------------ |
| 21h00 | 1      | Remplissage des vides et génération des données de test                |                                                                                         |                                                                           |
| 21h20 | 2      | Remplissage des vides avec les sections manquantes                     |                                                                                         |                                                                           |
| 22h   | 3      | Embellir avec boostrap en incluant les liens                           | - Navigation mal organisé<br>- Organisation du layout des label et champs du formulaire | - Consultation de la documentation de bootstrap<br>- Consultation de l'ia |
| 5h40  | 4      | Consultation les différents propriétés des classes lg, md, sm, xm, ... |                                                                                         |                                                                           |
| 09h10 | 5      | Consultation de la documentation de boostrap                           |                                                                                         |                                                                           |
| 09h50 | 6      | Consultation de la documentation de bootstrap + ia                     |                                                                                         |                                                                           |
|       |        |                                                                        |                                                                                         |                                                                           |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Cela sert à adapter automatiquement la taille de la page selon le device utilisé(téléphone ou PC). thead sert pour l'entête du tableau alors que le tbody le corps. Elles servent donc à distinguer les différentes parties du tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id est l'identifiant unique qui identifie un élement HTML alors que le name sert à identifier le nom d'une donnée que l'on va envoyer au serveur lors de la soumission d'un formulaire. PHP utilisera donc name 


**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La nagivation se replie à la largeur < 992px, c'est la classe navbar navbar-expand-lg bg-body-tertiary (lg => 992 px) qui commande ce comportement.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 3 niveau 2
- **Essai seul avant le prompt** (durée, résultat) :  15 minutes, navbar qui se superpose au contenu de la page, champs dans les forms qui ne veulent pas se centrer et aussi qui ne veux pas se mettre côte à côte
- **Prompt envoyé** :  Comment fonctionne le nav bar dans boostrap? À quoi servent les attributs mb et md sur bootstrap et comment fonctionne les row ainsi que les grid. Illustre à partir d'exemple
- **Réponse retenue** (résumé) :  Utilisation de la classe Bootstrap form-label associée aux balises HTML <label>. Ce choix permet d'uniformiser l'espacement vertical entre l'intitulé et son champ de saisie
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  test côté navigateur
- **Apprentissage** (une phrase, avec vos mots) : mb-3: margin botton pour espacer le haut de chaque champ du formulaire ainsi que de md(medium) pour la responsivité

### Échange n° 2

- **Partie / niveau** :  Partie 6: Niveau trois
- **Essai seul avant le prompt** :  Consultation de la documentation do boostrap
- **Prompt envoyé** :  Comment fonctionne le mode sombre dans bootstrap en utilisant data-bs-theme="dark"
- **Réponse retenue** :   on gère mode sombre via l'attribut `data-bs-theme="dark" et un script js pour changer ce thème
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  test en navigateur
- **Apprentissage** :  le mode sombre Bootstrap s'active en posant data-bs-theme="dark" et un  script localStorage suffit pour basculer entre clair et sombre.


---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  Consultation du documentation de bootstrap ensuite l'ia pour corriger et valider ce que l'on a fait
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** : à chaque page, on doit inclure le script pour basculer en mode sombre. Seul les couleurs blancs virent au noirs mais les autres couleurs ne s'adaptent pas en fonction du mode

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                   | Bootstrap | Tailwind |
| :---------------------------------------- | :-------- | :------- |
| Nombre de classes sur la page liste       |           |          |
| Lisibilité du HTML                        |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation               |           |          |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
- <header> En-tête de page pour titre ou nav bar
- <nav> Regroupe les liens de navigation
- <main> Corps de la page
- <footer>Pied de page pour les informations concernant le société par exemple

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
Créer un lien entre le label et l'input concernant, c'est pour cela que l'on a besoin de id

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
à 500 px la colonne occupe toute la ligne tandis que seulement 50 % est occupé pour 900 px

**4\. Différence entre `container` et `container-fluid`**
Container centre le contenu tandis que container-fluid occupe 100 % de la place disponible

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
Le dernier fichier css inclus dans la balise est priorité, <link href='bootstrap'/> puis <link href='style'> alors style est priorité

**6\. Intérêt et coût d'un framework CSS**
évite de réécrire un long fichier css, gain de temps
Pour bootstrap, les classes ne sont pas personnalisables mais sont figés et demande d'écrire un fichier style .css pour modifier le style

---

## 7\. Bilan

- **Une notion maintenant claire** :  propriété les classes bootstrap: md, mb, lg, xs, ....
- **Une notion encore floue** :  les grilles sur bootstrap 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  <nav class="navbar navbar-expand-lg bg-body-tertiary">
- **Part du travail assistée par l'IA** (estimation en %) :  50 %
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | x | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé