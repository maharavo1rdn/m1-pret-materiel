# Journal de la séance 5 : Flight PHP

|                                           |                                                  |
| ----------------------------------------- | ------------------------------------------------ |
| **Numéro ETU**                            | ETU003193                                        |
| **Nom et prénom**                         | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                                  | 29 décembre 2026                                 |
| **Durée réelle**                          |                                                  |
| **Dépôt public**                          | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**                  | `journal/seance-05/journal-seance-05.md`         |
| **Dernier commit**                        |                                                  |
| **Système et version de Composer et PHP** | Ubuntu 24, Composer 2.9.2, PHP 8.3.6             |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                                         | 1   | 2   | 3   | 4   |
| ------------------------------------------------------------------ | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)          | ☐   | x   | ☐   | ☐   |
| Déclarer des routes avec contraintes                               | ☐   | x   | ☐   | ☐   |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐   | ☐   | x   | ☐   |
| Lire le code source d'une bibliothèque                             | ☐   | ☐   | x   | ☐   |
| Comparer code maison et framework                                  | ☐   | ☐   | x   | ☐   |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. Les requêtes CRUD
  2. autoload.php, chargement automatique des classes
  3. Routage par un outil au lieu d'utiliser la fonction répartir 

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                              | Difficulté rencontrée | Solution trouvée                             |
| ----- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------- | -------------------------------------------- |
| 9h    | 1      | Complétion du fichier composer.json et lancement du test                                                                                                                                                                                                                       |                       |                                              |
| 9h15  | 2      | Utilisation du routeur de Flight et affichage des erreurs dans `index.php`                                                                                                                                                                                                     | affichage les erreurs | demander à l'ia comment afficher les erreurs |
| 11h   | 3      | Implémentation des méthodes `afficher`en se basant sur `Flight::render` et `erreur`, gestion des pages not found et affichage des erreurs, adaptation des méthodes dans les contrôleurs pour utiliser `Flight::request()->data` et `Flight::request()->data`, des redirections |                       |                                              |
|       | 4      |                                                                                                                                                                                                                                                                                |                       |                                              |
|       | 5      |                                                                                                                                                                                                                                                                                |                       |                                              |
|       | 6      |                                                                                                                                                                                                                                                                                |                       |                                              |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient les dépendances que le projet à besoin pour fonctionner(comme les package-lock.json sur javascript ou encore pom.xml pour un projet spring-boot). `composer install` sert à installer les dépendances exactement comme dans le composer.locktandis que `composer update` recherche les dernières versions autorisées par `composer.json` et met à jour `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée le contrôleur en faisant `AccueilController::class` . 
On a une erreur 500: # 500 Internal Server Error App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-05/vendor/flightphp/core/flight/core/Dispatcher.php on line 344
**Flight passe toujours les paramètres capturés dans l'URL comme des `string`** — même quand la route contraint avec `@id:[0-9]+`. Le regex `[0-9]+` **valide** que ce sont des chiffres, mais la valeur transmise reste la **chaîne** `"3"`, pas l'entier `3`.


**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test                                                                 | Résultat observé                        | Conforme à l'attendu ? |
| -------------------------------------------------------------------- | --------------------------------------- | ---------------------- |
| `GET /`                                                              | page d'accueil                          | oui                    |
| `GET /equipements/2`                                                 | page détail de l'équipement avec l'id 2 | oui                    |
| `GET /equipements/abc`                                               | erreur 404 not found                    | oui                    |
| `GET /equipements/999`                                               |                                         |                        |
| `POST /prets/nouveau` avec des données invalides                     |                                         |                        |
| `POST /prets/nouveau` avec des données valides (code de redirection) |                                         |                        |
| `GET /prets/3/retour` (route déclarée en POST seulement)             |                                         |                        |
| `php tests/modeles.php`                                              |                                         |                        |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  minutes
- **Prompt envoyé** : différence entre Flight:app() et Flight::start()
- **Réponse retenue (résumé)** :`Flight::app()` permet de récupérer l’instance de l’application, tandis que `Flight::start()` lance le traitement de la requête HTTP.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test navigateur
- **Apprentissage (une phrase, avec vos mots)** :`Flight::app()` permet d’accéder à l’application, alors que `Flight::start()` permet de la démarrer

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 20 minutes
- **Prompt envoyé** : Comment afficher les erreurs dans le navigateur ?
- **Réponse retenue (résumé)** : Flight **intercepte** les erreurs/exceptions via son gestionnaire interne (`error`, `notFound`) → si `display_errors` est actif, PHP affiche le message pour les erreurs **hors Flight**, mais dès qu'une exception est levée **dans une route/contrôleur**, Flight l'attrape et renvoie une **réponse 500 générique** → page blanche. **Solution** : surcharger le gestionnaire avec **`Flight::map('error', fn(Throwable $e) => …)`** avant `Flight::start()` → on affiche **message, fichier, ligne, trace**
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test dans la navigateur
- **Apprentissage (une phrase, avec vos mots)** : Flight **capture** les exceptions levées dans les routes → `display_errors` ne suffit pas, il faut **surcharger `Flight::map('error', …)`** pour voir le vrai message

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                                                                                                                                          | Cause trouvée                                                               | Correction                                                                   | Comment l'éviter |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------- |
| App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-05/vendor/flightphp/core/flight/core/Dispatcher.php on line 344 | Flight passe toujours les paramètres capturés dans l'URL comme des `string` | enlever le type dans l'argument du contrôleur et cast en int dans la méthode |                  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
