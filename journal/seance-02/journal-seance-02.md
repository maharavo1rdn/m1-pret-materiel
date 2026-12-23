# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                                  |
| :---------------------------- | :----------------------------------------------- |
| **Numéro ETU**                | ETU003193                                        |
| **Nom et prénom**             | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                      | 22 décembre                                      |
| **Durée réelle**              |                                                  |
| **Dépôt public**              | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`         |
| **Dernier commit**            | 1c7f90dd772da3f3126c24b808c34450f1168a57         |
| **Système et version de PHP** | Ubuntu 24, php 8.3.6                             |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1   | 2   | 3   | 4   |
| :------------------------------------- | :-- | :-- | :-- | :-- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☐   | x   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | x   | ☐   |
| Requêtes préparées                     | ☐   | x   | ☐   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | x   | ☐   |
| Échappement et failles XSS             | ☐   | x   | ☐   | ☐   |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                           | Difficulté rencontrée                                                                                                                    | Solution trouvée                                                                 |
| :---- | :----- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------- | :------------------------------------------------------------------------------- |
| 10h48 | 1      | Fonctionnement du PDO sur php                                                                                                                                                                                                                                                                               |                                                                                                                                          |                                                                                  |
| 11h00 | 2      | Afficher la liste des matériels, test un tableau vide([ ]), utiliser la condition pour afficher la couleur des badges                                                                                                                                                                                       |                                                                                                                                          |                                                                                  |
| 13h00 | 3      | - écrire un fichier pour mettre tous les fonctions: liste tous les équipements disponibles, get un équipement par id, ajouter un prêt et updat le statut du prêt dans une seule transaction<br>- écrire les différents contrôles<br>- traitement du formulaire et affichage des messages d'erreur ou succès | - une seule page qui traite à la fois formulaire et les insertions<br>- erreur à chaque fois que l'on entre dans la page des formulaires | - ajouter le contrôle des méthodes<br>- ajouter SERVER['REQUEST_METHOD'] == POST |
| 14h   | 4      | - fonction pour avoir tous les prets associés à un équipement<br>- gestion de la page 404 en cas d'identifiant invalide ou équipement inexistant                                                                                                                                                            |                                                                                                                                          |                                                                                  |
| 14h15 | 5      | Extrait header et footer en fichiers séparés, défini $titre et $pageActive avant le require, adapté le header avec ?? pour les défauts                                                                                                                                                                      |                                                                                                                                          |                                                                                  |
| 16h15 | 6      | Test avec les injections sql et les failles XSS                                                                                                                                                                                                                                                             |                                                                                                                                          |                                                                                  |
| 21h40 | 7      | Retour équipement (date effective + remise `Disponible`)                                                                                                                                                                                                                                                    |                                                                                                                                          |                                                                                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : `php init.php` lancé une première fois crée le fichier `pret.sqlite` tandis que lancé un deuxième fois la base existe pas le fichier n'est plus créé. Par contre à chaque exécution il supprime les tables et les recrée. `PDO::ERRMODE_EXCEPTION` dit au code de renvoyer une exception en cas d'erreur .sql pour les requêtes en base de donnée. Le fichier .sqlite n'est pas versionné pour ne pas divulguer la base de données au grand public mais que cela reste en privé

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Ce sont les mêmes choses, c'est pour raccourcir le code. (int) sert à caster la valeur en un entier afin d'éviter d'envoyer un caractère au serveur car id dans notre base de donnée est un integer

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Sans redirection, la demande de prêt sera retraité avec les mêmes valeurs saisies lors de la demande tandis que si on utilise une redirection le message de succès s'affiche toujours mais il n'y a pas de double traitement si on actualisait la page

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :100 lignes étaient identiques. `require`: si le fichier n'est pas trouvable alors le script s'arrête et on a une erreur qui s'affiche tandis que `include` affiche seulement un warning

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : La requête préparée suffit quand la donnée n'est jamais affichée côté affichage tandis que l'échappement html est toujours nécessaire pour protéger l'affichage.
> Non, elles ne sont pas interchangeables: la requête préparée protège contre l' injection SQL, l'échappement HTML protège contre le XSS.

---

## 3\. Tests du formulaire (partie 3\)

| Test                                                                             | Résultat observé                                                                           | Conforme au cahier des charges ? |
| :------------------------------------------------------------------------------- | :----------------------------------------------------------------------------------------- | :------------------------------- |
| Formulaire vide                                                                  | Tous les erreurs s'affichent dans le contrôle du cahier des charges s'affichent            | oui                              |
| E-mail invalide                                                                  | Erreur email invalide affichée                                                             | oui                              |
| Retour antérieur à la sortie                                                     | Si la date de retour est antérieure à la date de sortie alors une erreur est affichée      | oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      | Dans la liste, l'état de l'équipement est modifié en Prêté                                 | oui                              |
| Actualisation (F5) après enregistrement                                          | Avec une redirection, le message s'affiche toujours mais il n'y a pas de double traitement | oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Dans la liste déroulante des équipements, le matériel emprunté n'apparait plus             | oui                              |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  $stmt = $pdo->query(

        "SELECT * FROM equipements

            WHERE designation LIKE '%" . $q . "%'

        ORDER BY reference"

    );
- **Recherche normale** (valeur saisie et résultat) :  Cam et on a l'équipement Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
	- Requête : SELECT * FROM equipements
			WHERE designation LIKE '%' OR '1'='1%'
			ORDER BY reference
	- Résultat affiché : toute la liste des équipements
	- Le code concatène `$q` directement dans le SQL, sans requête préparée
- **Correction appliquée** (copiez la ligne de code) :    $stmt = $pdo->prepare(

        "SELECT * FROM equipements

            WHERE designation LIKE :q

        ORDER BY reference"

    );

    $stmt->execute(['q' => '%' . $q . '%']);
- **Résultat après correction** : Aucun équipement ne correspond à la recherche ' OR '1'='1

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
	- `<li class="mb-1">• <?= $pret['emprunteur'] ?> · <?= htmlspecialchars($pret['date_sortie'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($pret['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?> <?php if ($pret['date_retour_effective']) { ?> (retour effectif : <?= htmlspecialchars($pret['date_retour_effective'], ENT_QUOTES, 'UTF-8') ?>) <?php } ?></li>`
- **Valeur enregistrée** :  <script>alert('XSS')</script>
- **Comportement observé dans la page** :  on a un pop up javascript qui affiche XSS
- **Explication** : le navigateur interprète la balise <script>alert('XSS')</script> comme du code et exécute le `alert()` , alors qu'avec `htmlspecialchars()` le script s'afficherait littéralement comme texte sans s'exécuter.
- **Correction appliquée et résultat** : `<li class="mb-1">• <?= htmlspecialchars($pret['emprunteur'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($pret['date_sortie'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($pret['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?> <?php if ($pret['date_retour_effective']) { ?> (retour effectif : <?= htmlspecialchars($pret['date_retour_effective'], ENT_QUOTES, 'UTF-8') ?>) <?php } ?></li>` affichage normale, pas de pop up mais un texte html  <script>alert('XSS')</script>.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1, guidé
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  Comment fonctionne la connection avec base de données sqlite sur php en utilisant PDO
- **Réponse retenue** (résumé) :  PDO(datasourcename) ici sqlite:/../data/pret.sqlite
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  documentation php
- **Apprentissage** (une phrase, avec vos mots) : lors d'une execption pour une requête sql, on a une exception pour `ERRMODE_EXCEPTION`(à faire dans un try/catch), PDO::FETCH_ASSOC est un attribut qui permet de dire que lors d'un requete on retourne un tableau associatif

### Échange n° 2

- **Partie / niveau** :  Partie 2, guidé
- **Essai seul avant le prompt** :  5 minutes
- **Prompt envoyé** :  à quoi sert htmlspecialchars sur php et pourquoi on l'utilise ?
- **Réponse retenue** :  `htmlspecialchars()` **convertit les caractères spéciaux HTML en entités** afin qu'ils soient **affichés littéralement** au lieu d'être **interprétés comme du HTML** par le navigateur. C'est **la protection de référence contre les attaques XSS** (_Cross-Site Scripting_) quand on affiche une donnée dans une page HTML.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : côté navigateur
- **Apprentissage** : '<?php Bonjour <script>alert('piraté')</script> ?>'  est interprété comme un script au lieu d'un html pure 

### Échange n° 3

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt** :  20 minutes
- **Prompt envoyé** :  Comment on fonctionne les requêtes préparées ? 
- **Réponse retenue** :  utilisateur de execute['name'=> $name] et mettre '`:`' sur la valeur des prepared statement
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : côté navigateur
- **Apprentissage** : utilisé les prepared statement pour éviter des injections .sql

### Échange n° 4

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt** :  10 minutes
- **Prompt envoyé** :  Pourquoi dès que l'on entre dans la page ils y a directement des erreurs
- **Réponse retenue** :  à chaque fois que l'on entre dans une page c'est une requête get donc les variables POST sont toujours null
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : côté navigateur
- **Apprentissage** : utilisé SERVER['REQUEST_METHOD'] pour filtrer le type de méthode de la requête concernée 

### Échange n° 5

- **Partie / niveau** :  Partie 5, niveau 2
- **Essai seul avant le prompt** :  10 minutes
- **Prompt envoyé** :  Comment faire varier le titre de la page et le lien actif de la navigation selon la page, sans dupliquer le fichier header.php ?
- **Réponse retenue** :  Définir deux variables dans chaque page avant le require header.php :

    $titre = '…'; → lue par <title> dans le header

    $pageActive = 'liste'; → lue par la navbar pour ajouter la classe active sur le bon lien
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : côté navigateur
- **Apprentissage** : require / include partagent le scope avec le fichier appelant 
---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :--------------------- | :------------ | :--------- | :--------------- |
|                        |               |            |                  |
|                        |               |            |                  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  Pour le retour : ajout de la colonne `date_retour_effective` dans `prets`, puis création de `retournerPret()` qui, dans une transaction, met à jour la date effective (condition `IS NULL` pour éviter le double retour) et repasse l'équipement à `Disponible`, avec rollback si `rowCount() === 0`. La page `retour.php` charge le prêt (404 si invalide), affiche un récap et un champ date pré-rempli à aujourd'hui, valide le format et la cohérence avec `date_sortie`, bloque si déjà clôturé, puis redirige vers `detail.php` après succès. Enfin, un lien « Retourner l'équipement » est ajouté dans `detail.php`, visible seulement si le prêt n'est pas encore rendu.
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** : logique dupliquée, mélange contrôleur/vue

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
GET est utilisé pour la liste et pour les détails tandis que POST pour les formulaires. Lors du GET, on voit les attributs sur l'url mais pas pour les POST. GET est utilisé dans la page de détails et POST utilisé pour les formulaires

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
Pour éviter les injections .sql (ex: '1'='1)

**3\. Rôle de `htmlspecialchars`, et faille évitée**
htmlspecialchars sert à éviter les failles XSS c'est à dire que le navigateur interprète les caractères dans htmlspecialchars comme des textes brutes mais pas comme du code

**4\. Pourquoi rediriger après un POST réussi ?**
Pour éviter un double traitement si on actualise la page

**5\. Différence entre `include` et `require`**
include rend un warning quand le fichier n'est pas trouvé tandis si on utilise require alors le script s'arrête et on a une exception

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
- Mélange de code: logique, vue et controlleur se fait dans une seule page
- Duplication de la logique du code: la validation des dates par exemple se fait dans deux fichiers alors que c'est le même principe
---

## 9\. Bilan

- **Une notion maintenant claire** :  différence entre include et require, requête préparé et htmlspecialchar, pdo
- **Une notion encore floue** :  aucun
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  40% 
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** : PHP reste-t-il un choix pertinent aujourd'hui compte tenu de ses vulnérabilités historiques ? 

### Niveau perçu après la séance

| Compétence                             | 1   | 2   | 3   | 4   |
| :------------------------------------- | :-- | :-- | :-- | :-- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☐   | x   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☐   | x   |
| Requêtes préparées                     | ☐   | ☐   | ☐   | x   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☐   | x   |
| Échappement et failles XSS             | ☐   | ☐   | x   | ☐   |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé