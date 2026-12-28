# Journal de la séance 4 : MVC fait maison

|                          |                                                  |
| :----------------------- | :----------------------------------------------- |
| **Numéro ETU**           | ETU003193                                        |
| **Nom et prénom**        | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                 | 28 décembre                                      |
| **Durée réelle**         | 4h                                               |
| **Dépôt public**         | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md`         |
| **Dernier commit**       | 7c60cbac745a43d5a973ffb9f30f81c21e600b88         |
|                          |                                                  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                                | 1   | 2   | 3   | 4   |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐   | ☐   | x   | ☐   |
| Utiliser les espaces de noms et le chargement automatique | ☐   | x   | ☐   | ☐   |
| Séparer modèle, vue et contrôleur                         | ☐   | ☐   | ☐   | x   |
| Écrire un test automatisé simple                          | x   | ☐   | ☐   | ☐   |
| Expliquer une règle de dépendance entre couches           | ☐   | x   | ☐   | ☐   |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
La limite à traiter c'est le fourre tout c'est à dire que l'on met tout les fichiers dans une seul dossier mais on n'a pas une architecture séparée selon la logiq

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 9h    | 1      | Initialisation du dossier séance 4 et écriture des fonctions tous, trouver, disponible, ...                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |                       |                  |
| 11h   | 2      | Chargement au tout début des classes avec autoload, test avec essai                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                       |                  |
| 14 h  | 3      | Création `Request` (méthode, chemin, `get()`, `post()`), `Controller` abstrait (`$request` protégé, `vue()`, `rediriger()`, `erreur()` statique), `Router` (motif regex auto, dispatch vers `new $classe($request)` + `$controller->$methode(...$args)`, 404/405). Écriture les contrôleurs `AccueilController`, `EquipementController`, `PretController`, refactorisé `Pret` avec `valider()`, `validerRetour()`, `enregistrer()`, `rendre()`, `deEquipement()`, mis à jour `routes.php`, déplacé les vues dans `app/Views/` et supprimé `src/` + `templates/`. |                       |                  |
| 16h   | 4      | Écriture `tests/modeles.php`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                       |                  |
| 16h30 | 5      | Ajout de la règle des prêts qui ne peut pas dépasser les 14 jours                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                       |                  |
| 21h   | 6      | Écriture de la fonction Pret::enRetard, ajout de la vue et du contrôleur associée à la route                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                       |                  |
|       |        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                       |                  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : Static devant une méthode veut dire que la méthode appartient à la classe mais pas à un objet lorsqu'on appelle cette méthode. La connexion est conservée dans dans une propriété statique pour éviter d'ouvrir une connexion à chaque appel.  self:: est utiliser pour invoquer des attributs ou méthodes statiques à la classe tandis que $this-> des attributs propres à une instance 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur quand il rencontre une classe `App\*` qui n'est pas encore définie pendant l'exécution.
> On a cette erreur `PHP Fatal error:  Uncaught Error: Class "App\Models\Equipement" not found in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-04/essai.php:7 Stack trace:#0 {main}thrown in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-04/essai.php on line 7`. Donc il faut que le nom du fichier soit exactement comme la classe 

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?** 

> Réponse :`erreur()` est publique (et statique) parce qu'elle est appelée par le Router, qui n'est pas un contrôleur et n'a aucune instance à disposition au moment où il détecte un 404/405. Regrouper la validation dans le modèle centralise les règles métier en un seul endroit testable et réutilisable, tout en allégeant le contrôleur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les contrôleurs: il faut une requête HTTP réelle pour tester les variables (GET et POST ), cela (possible si curl mais dans le test actuel non), 
>Les vues: on utilise des pages .php qui sont rediriger par le router donc pas visible dans les test.    

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :Un seul fichier : `Pret.php`en ajoutant une condition `$d->diff($ds)->days > 14`
Par rapport au séance 2 qui mettait directement la logique dans la vue .php, ici tous est structuré et facile à faire évoluer car la logique est dans la classe concernée 
---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test                                                        | Résultat observé                                                                                                      | Conforme à l'attendu ? |     |     |
| ----------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | ---------------------- | --- | --- |
| Nombre de vérifications écrites et nombre réussies          | une vérification faite `$errors = Pret::validerRetour('2027-01-15', ['date_sortie' => '2026-12-01']);` et teste passe | Oui                    |     |     |
| `grep -rn "Database" app/Controllers app/Views`             | pas des résultats                                                                                                     | oui                    |     |     |
| `grep -rnE "echo                                            | pas de résultats                                                                                                      | oui                    |     |     |
| `grep -rnE "\$_GET                                          | pas de résultats                                                                                                      | oui                    |     |     |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | affichage d'erreur si la route n'existe pas                                                                           | oui                    |     |     |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : facile à modifier car on sait que l'on va toucher au fichier Pret.php
- **Même modification dans la séance 2 : fichiers concernés** : retour.php (la vue) où l'on écrit la validation dans le même fichier
- **Conclusion sur la séparation des responsabilités** : les règles métier comme la durée maximale de 14 jours doivent être placées dans la couche métier

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : À quoi sert l'autoload.php et la fonction spl_autoload_register ?
- **Réponse retenue (résumé)** : **`spl_autoload_register($callback)`** enregistre une fonction que PHP appelle **automatiquement** chaque fois qu'il rencontre une classe non chargée — évitant d'écrire un `require` par classe.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test avec essai.php
- **Apprentissage (une phrase, avec vos mots)** : au lieu de charger manuellement par des require ou include en utilise `spl_autoload_register`

### Échange n° 2

- **Partie / niveau** : Partie 3 niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Comment mettre une classe comme argument et l'instancier? Comment avoir l'attribut d'une classe mère ?
- **Réponse retenue (résumé)** : `ClassName::class` renvoie le **FQCN sous forme de string** (résolu à la compilation, refactoring IDE safe, pas d'échappement des `\`) → utilisé dans `routes.php` (`EquipementController::class`) puis `new $classe($request)` + `$controller->$methode(...$args)`. Pour un **attribut d'instance hérité** (`protected Request $request`), c'est `$this->request` — `parent::` ne sert qu'aux **membres statiques** ou au **constructeur** (`parent::__construct()`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code et test dans la navigateur
- **Apprentissage (une phrase, avec vos mots)** : `ClassName::class` = nom de classe en string sans risque ; `parent::` = statiques/constructeur seulement, `$this->` = membres d'instance hérités
### Échange n° 3

- **Partie / niveau** : Partie 4 niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes
- **Prompt envoyé** : Comment créer un fichier temporaire de façon fiable, et à quoi sert `register_shutdown_function` ?
- **Réponse retenue (résumé)** : **`sys_get_temp_dir()`** retourne le dossier temporaire du système (`/tmp` sur Linux, `C:\Users\…\AppData\Local\Temp` sur Windows) → **hors du projet**, aucune pollution des dossiers versionnés, et **jamais accessible par le serveur web** (puisque hors `public/`). **`register_shutdown_function($callback)`** enregistre une fonction exécutée **automatiquement à la fin du script** — que ce soit par `exit`, par une **exception non attrapée**, par un **fatal error**, ou par la **fin normale**. C'est **la garantie** que le fichier temporaire sera supprimé **quoi qu'il arrive** — contrairement à un `unlink()` en fin de script qui ne s'exécuterait **pas** si une exception est levée avant.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code et test dans `modeles.php`
- **Apprentissage (une phrase, avec vos mots)** : `sys_get_temp_dir() + uniqid()` = fichier temporaire **unique et hors projet**, et **`register_shutdown_function`** garantit le `unlink` **quoi qu'il arrive** (fin normale, exception, fatal) — c'est la seule façon fiable de ne pas laisser de fichiers orphelins en cas de plantage.


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                                                                                                                                                                           | Cause trouvée                  | Correction                                     | Comment l'éviter                        |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------ | ---------------------------------------------- | --------------------------------------- |
| PHP Fatal error:  Uncaught Error: Class "App\Models\Equipement" not found in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-04/essai.php:7<br>Stack trace:<br>#0 {main}<br>  thrown in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-04/essai.php on line 7 | nom de fichier != de la classe | renommer le fichier exactement comme la classe | cohérence des fichiers avec les classes |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajouté la méthode statique `Pret::enRetard()`, appel de cette fonction dans le `PretController`, création de la route associé et affichage de la liste des prets qui sont en retard dans la vue `retard.php`
- **Résultat** (captures dans `journal/seance-04/captures/`) : retard.png
- **Limites constatées** : pas de filtres, et `:now`varie selon le fuseau horaire

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modèle sert à récupérer les données dans la base de données et valider les valeurs à insérer, la vue est l'interface qui affiche les données et le contrôleur c'est le point de liaison entre modèle et vue c'est à dire utilise les méthodes du modèle, traite les requêtes http et les redirige vers les vues

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La vue dépend des variables reçues du contrôleur. Le contrôleur dépend des méthodes du modèles et aussi à besoin des vues pour envoyer ces données

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique (`spl_autoload_register`) évite d'écrire un `require` par classe

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Tester un modèle sans navigateur isole la logique métier (SQL, validation, transactions) de l'environnement web

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode statique est une méthode qui appartient à une classe(utilisée pour les méthodes utilitaires) tandis que une méthode d'instance s’exécute selon les attributs qui l'appelle(utilisée quand le comportement dépend de l'état de l'objet)
> Ex: Méthode **statique** — `Pret::valider()`, Méthode d'**instance** — `$this->vue()` sur le Controller

**6. Deux limites de ce MVC fait maison**

> Pas de ORM(à chaque classe est mappée une table) et tous les routes sont définis dans un seul fichiers

---

## 9. Bilan

- **Une notion maintenant claire** : Fonctionnement en arrière du design pattern MVC
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 35 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Les requêtes CRUD
  2. autoload.php, chargement automatique des classes
  3. Routage par un outil au lieu d'utiliser la fonction répartir 
- **Question à poser en début de séance 5** : comment fonctionne les ORM ?

### Niveau perçu après la séance

| Compétence                                                | 1   | 2   | 3   | 4   |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐   | ☐   | ☐   | x   |
| Utiliser les espaces de noms et le chargement automatique | ☐   | ☐   | ☐   | x   |
| Séparer modèle, vue et contrôleur                         | ☐   | ☐   | ☐   | x   |
| Écrire un test automatisé simple                          | ☐   | ☐   | x   | ☐   |
| Expliquer une règle de dépendance entre couches           | ☐   | ☐   | x   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
