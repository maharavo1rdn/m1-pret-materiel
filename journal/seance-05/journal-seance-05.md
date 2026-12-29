# Journal de la séance 5 : Flight PHP

|                                           |                                                  |
| ----------------------------------------- | ------------------------------------------------ |
| **Numéro ETU**                            | ETU003193                                        |
| **Nom et prénom**                         | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                                  | 29 décembre 2026                                 |
| **Durée réelle**                          | 3 heures                                         |
| **Dépôt public**                          | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**                  | `journal/seance-05/journal-seance-05.md`         |
| **Dernier commit**                        | 87bebdf604c0120726d062fb0d425c62c653fdd7         |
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
| 12h   | 4      | Complétion du tableau comparatif                                                                                                                                                                                                                                               |                       |                                              |
| 12h30 | 5      | Testes avec curl                                                                                                                                                                                                                                                               |                       |                                              |
| 15h20 | 6      | Implémentation des méthodes liste_api et detail_api dans les contrôleurs et ajout des routes associées                                                                                                                                                                         |                       |                                              |
Tableau comparatif

| Fonction                               | Séance 4 (code écrit par vous)                                                                                                    | Séance 5 (Flight)                                                                     | Lignes supprimées (estimation) |
| -------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------ |
| **Lecture de la méthode et du chemin** | `Request::__construct()` + `methode()` + `chemin()` + `chemin_courant()` (helpers)                                                | `Flight::request()->method`, `Flight::request()->url`                                 | 30 lignes                      |
| **Correspondance des routes**          | `Router::repartir()` + `construire_motif()` + `preg_replace`/`preg_match` (~30 lignes) + `config/routes.php` (tableau 4 colonnes) | `Flight::route('GET /equipements/@id', […])` (1 ligne par route)                      | 35 lignes                      |
| **Paramètres d'URL**                   | `array_shift($trouve)` + `array_map('intval', $trouve)` + `$controller->$methode(...$args)`                                       | `@id:[0-9]+` + argument reçu directement dans la méthode                              | 15 lignes                      |
| **Lecture de GET et POST**             | `Request::get($cle)` + `Request::post($cle)` (avec `trim`)                                                                        | `Flight::request()->query->q` / `->data->…` (à adapter pour `trim`)                   | 10 lignes                      |
| **Rendu des vues**                     | `Controller::vue()` (`extract` + `ob_start` + `ob_get_clean`) + `afficher()` (`ob_start`/`Flight::render`)                        | `Flight::render('liste', […])` + `afficher()` pour layout                             | 20 lignes                      |
| **Réponses 404 et 405**                | `Router::repartir()` gère 404/405 avec `$path_connu` + `$methodes_permises` `                                                     | `Flight::map('notFound', …)` + `Flight::map('error', …)` — Flight gère 405 nativement | 20 lignes                      |
| **Redirection**                        | `Controller::rediriger()` (`header('Location: …')` + `exit`)                                                                      | `Flight::redirect(url('…'))`                                                          | 8 lignes                       |
| **Chargement des classes**             | `app/autoload.php` (`spl_autoload_register` + PSR-4 fait main, ~15 lignes)                                                        | `require 'vendor/autoload.php'` + `composer.json` (2 lignes JSON)                     | 15 lignes                      |
|                                        |                                                                                                                                   |                                                                                       |                                |
Conclusion: utiliser des fonctions qui existent déjà pour accélérer le travail et faciliter le développement au lieu de tout écrire à la main
### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient les dépendances que le projet à besoin pour fonctionner(comme les package-lock.json sur javascript ou encore pom.xml pour un projet spring-boot). `composer install` sert à installer les dépendances exactement comme dans le composer.locktandis que `composer update` recherche les dernières versions autorisées par `composer.json` et met à jour `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée le contrôleur en faisant `AccueilController::class` . 
On a une erreur 500: # 500 Internal Server Error App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /opt/lampp/htdocs/ITU/M1/m1-pret-materiel/seance-05/vendor/flightphp/core/flight/core/Dispatcher.php on line 344
**Flight passe toujours les paramètres capturés dans l'URL comme des `string`** — même quand la route contraint avec `@id:[0-9]+`. Le regex `[0-9]+` **valide** que ce sont des chiffres, mais la valeur transmise reste la **chaîne** `"3"`, pas l'entier `3`.


**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Se documenter avant de coder et voir si des fonctions qui existent déjà fournit par un framework ne serait pas plus facile à utiliser au lieu de tout coder à la main

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : le Router de Flight regroupe les routes par méthode (`routesByMethod`) pour un lookup rapide, ajoute automatiquement `HEAD`/`OPTIONS`, gère les **groupes** et **middlewares**, capture la route « URL match mais méthode KO » dans `executedRoute` pour distinguer **404 vs 405**, et supporte les **alias d'URL** — là où le nôtre faisait un simple `preg_match` linéaire sans ces subtilités. **Apport du code source** : il révèle les **décisions réelles** que la doc survole (comment `@id:[0-9]+` devient `(?P<id>[0-9]+)`, où le 404 est **vraiment** décidé — dans l'Engine, pas le Router, la gestion de `HEAD`/`OPTIONS`, la distinction 404/405 via `executedRoute`)

---

## 3. Vérifications des routes avec Flight

| Test                                                                 | Résultat observé                                       | Conforme à l'attendu ? |
| -------------------------------------------------------------------- | ------------------------------------------------------ | ---------------------- |
| `GET /`                                                              | page d'accueil                                         | oui                    |
| `GET /equipements/2`                                                 | page détail de l'équipement avec l'id 2                | oui                    |
| `GET /equipements/abc`                                               | erreur 404 not found                                   | oui                    |
| `GET /equipements/999`                                               | erreur 404 not found car cette équipement n'existe pas | oui                    |
| `POST /prets/nouveau` avec des données invalides                     | rediriger vers le formulaire avec les erreurs          | oui                    |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303                                                    | oui                    |
| `GET /prets/3/retour` (route déclarée en POST seulement)             | erreur 405 car la méthode HTTP n'est pas autorisée     | oui                    |
| `php tests/modeles.php`                                              | tous les testes passent                                | oui                    |


---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : 
```php
$regex = preg_replace_callback(
    '#@([\w]+)(:([^/\(\)]*))?#',
    static function ($matches) use (&$ids) {
        $ids[$matches[1]] = null;

        if (isset($matches[3])) {
            return '(?P<' . $matches[1] . '>' . $matches[3] . ')';
        }

        return '(?P<' . $matches[1] . '>[^/\?]+)';
    },
    $regex
);
```
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `404`  
  ```php

public function route(Request $request)
{
    $requestMethod = $request->method;
    $requestUrl = $request->url;

    foreach ($this->routes as $route) {
        if ($route->matchUrl($requestUrl, $this->caseSensitive) && !$route->matchMethod($requestMethod)) {
			$this->executedRoute = $route; // Capture for 405 error in Engine

			// Don't return false yet, continue checking for other potential matches
        }
    }

    return false; //ici
}
  ```
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 
  Séance 4 : `header('Location: …'); exit;` envoie un **302 Found** implicite sans vérifier `headers_sent()`, avec `url()` pour normaliser le chemin. Flight : `Flight::redirect()` envoie un **303 See Other** par défaut
  Dans `Engine.php` 

  ```php
  public function _redirect(string $url, int $code = 303): void

{

$base = $this->get('flight.base_url');

  

if ($base === null) {

$base = $this->request()->base;

}

  

// Append base url to redirect url

if ($base !== '/' && strpos($url, '://') === false) {

$url = $base . preg_replace('#/+#', '/', '/' . $url);

}

  

$this->triggerEvent('flight.redirect', $url, $code);

  

$this->response()

->clearBody()

->status($code)

->header('Location', $url)

->send();

}
  ```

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

- **Défi choisi** (A, B, C ou D) : A, API JSON
- **Démarche suivie** : Réutilisation des fonctions liste et detail dans `EquipementController` mais retourne un json par `Flight::json([data], httpcode)`. 
- **Résultat** (captures dans `journal/seance-05/captures/`) :404.png,liste_equipements.png, equipement_detail.png
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Facilite la gestion des dépendances: déclaration, téléchargement et mise à jour

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock sert à dire aux prochains dev que voici les dépendances que le projet à besoin pour fonctionner(liste de tous les dépendances) donc il faut le versionner tandis que vendor est le dossier qui contient ces fichiers, donc il est regénerable  via `composer install`. Ça alourdit le dépôt .git  de plus il peut contenir des fichiers sensibles 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight stocke le callback `[Classe::class, 'méthode']` comme dans  `Flight::route('GET /equipement/@id', [EquipementController::class, 'detail'])`, puis l'Engine l'invoque par réflexion (`ReflectionMethod::invokeArgs`)

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Les paramètres d'URL arrivent en `string` sur Flight** : le Router laisse `matchUrl()` capturer `@id:[0-9]+` dans `(?P<id>[0-9]+)` et transmet la valeur sans jamais la caster ce qui entraîne des erreurs

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les requêtes CRUD qui devraient normalement gérer par les ORM mais que l'on écrit encore en requête .sql
> Le rendu en deux temps (layout + gabarit `Flight::render()` n'affiche qu'un seul fichier , c'est à nous d'écrire `afficher()` avec `ob_start()` + `ob_get_clean()` pour capturer le gabarit puis l'insérer dans `layout.php` avec `$contenu` et `$titre`.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> + Utilisation des méthodes qui existent déjà
> -  Il impose ses propres normes et syntaxes et nécessitent de gérer les dépendances selon l'environnement

---

## 9. Bilan

- **Une notion maintenant claire** : fonctionnement claire du routage de Flight et des méthodes callback
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
maharavo@EliteBook755:~$ docker --version
Docker version 29.4.1, build 055a478
``
  2. 
maharavo@EliteBook755:~$ docker run hello-world
Hello from Docker!
This message shows that your installation appears to be working correctly.

  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence                                                         | 1   | 2   | 3   | 4   |
| ------------------------------------------------------------------ | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`)          | ☐   | ☐   | ☐   | x   |
| Déclarer des routes avec contraintes                               | ☐   | ☐   | x   | ☐   |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐   | ☐   | x   | ☐   |
| Lire le code source d'une bibliothèque                             | ☐   | ☐   | x   | ☐   |
| Comparer code maison et framework                                  | ☐   | ☐   | x   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
