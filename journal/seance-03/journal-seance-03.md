# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                  |
| :---------------------------- | :----------------------------------------------- |
| **Numéro ETU**                | ETU003193                                        |
| **Nom et prénom**             | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                      | 23-24 décembre                                   |
| **Durée réelle**              |                                                  |
| **Dépôt public**              | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`         |
| **Dernier commit**            | 035e1e6f3ebc0b0914a4df517d2f1998d03fc29d         |
| **Système et version de PHP** | Ubuntu 24, php 8.3.6                             |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1   | 2   | 3   | 4   |
| :---------------------------------------------------- | :-- | :-- | :-- | :-- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☐   | x   |
| Écrire une expression régulière simple                | ☐   | ☐   | x   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☐   | x   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x   | ☐   | ☐   | ☐   |
| Notions de sécurité d'un serveur web                  | x   | ☐   | ☐   | ☐   |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.  
- Logique dupliquée
- Mélange contrôleur/vue
- Les noms des fichiers sont les api du site, si on change le nom ou déplacer un fichier il faudra tout remplacer dans chaque fichier
'URI', 'Chemin' changent en fonction des pages que l'on visite, 'Requête' changent uniquement si l'on met des paramètres GET(q=test) dans l'url et méthode est toujours GET(ne change pas)
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Difficulté rencontrée | Solution trouvée |
| :---- | :----- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-------------------- | :--------------- |
| 9h    | 1      | Créé `src/config.php` avec les constantes `RACINE`, `DB_FILE`, `NOM_APPLICATION`, déplacé la connexion de `inc/db.php` vers `src/db.php` en implémentant `connecter()` avec `static $pdo` (singleton : une seule connexion par requête), mis à jour les `require` et remplacé `global $pdo` par `connecter()` dans les fonctions.                                                                                                                                                                                                                                                                                                                     |                       |                  |
| 9h30  | 2      | Créé/complété `src/routes.php` avec les motifs regex `(\d+)` pour capturer les IDs (et rejeter `/equipements/abc`), complété `src/router.php` avec `preg_match`, `array_map('intval', …)`, `405` (méthode non autorisée) et `404` (page introuvable), réécrit `public/index.php` en simple point d'entrée (require des fichiers `src/`, chargement de `$routes`, appel à `repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes)`), créé `src/actions.php` avec des actions provisoires affichant leur nom + le paramètre reçu, et testé `/`, `/equipements`, `/equipements/3`, `/equipements/abc`, `/prets/nouveau` et `POST /equipements`. |                       |                  |
| 10h00 | 3      | Créé `templates/layout.php` (mise en page commune avec `$contenu` et `$titre`), créé `templates/erreur.php` (page d'erreur avec icône Bootstrap et carte centrée), ajouté `vue($gabarit, $donnees, $titre)` dans `src/helpers.php` qui fait `extract($donnees, EXTR_SKIP)` → `ob_start()` → `require gabarit` → `$contenu = ob_get_clean()` → `require layout.php`, migré `liste.php` en `action_liste()` (logique) + `templates/liste.php` (HTML seul, aucun accès base), et remplacé tous les liens `.php` par `url()`.                                                                                                                             |                       |                  |
| 11h30 | 4      | Test des différents scénarios                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                       |                  |
| 13h   | 5      | Exposition des fichiers sensibles dans le dossiers public                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |                       |                  |
| 08h   | 6      | Complété `src/router.php` avec `construire_motif()` utilisant `preg_replace` (motif générique `\{[a-zA-Z_][a-zA-Z0-9_]*\}` → `(\d+)`) pour transformer `/equipements/{id}` en `#^/equipements/(\d+)$#`, réécrit `src/routes.php` avec des routes lisibles (`/equipements/{id}`, `/prets/{id}/retour`), intégré la construction du motif dans `repartir()` avant chaque `preg_match`, et ajouté l'en-tête `Allow` sur le 405 en collectant les méthodes valides.                                                                                                                                                                                       |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans rtrim, si un url se terminer par /, ce caractère n'est pas enlever tandis que rtrim uniformise la terminaison des url et enlever tous les / à la fin des url. C'est la seul partie exposé au web, alors on ne peut pas accéder aux autres pages depuis le navigateur. C'est pour une question de sécurisation

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : convertis les éléments du tableau en une liste d'arguments
> Ils n'ont pas la même signification : 404 signifie page non trouvée tandis que 405 le chemin signifie que le fichier existe mais pas pour la méthode http utilisée

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul, index.php.  Chaque ancienne page dupliquait le squelette complet — `require` de `function.php` et connexion PDO, DOCTYPE/`<head>`/CSS, navbar avec lien actif, footer et scripts, bloc 404 inline, gestion `REQUEST_METHOD`, `header('Location')`, `htmlspecialchars`, badges `if/elseif/else` et liens `.php` — désormais centralisés une seule fois dans `public/index.php`, `templates/layout.php`, `templates/erreur.php`, `src/router.php` et `src/helpers.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, mots de passe et bases de données ne doivent jamais être placés dans la racine web (`public/`) — ils restent dans `src/`, `inc/` ou `data/`, hors d'atteinte du navigateur, car seule la zone exposée (`public/`) peut être servie par le serveur ; toute fuite par URL (curl, erreur de config, `.sqlite` téléchargeable) exposerait immédiatement les secrets et les données.

---

## 3\. Tests du routeur (partie 4\)

| Test                                     | Résultat observé                                                                             | Conforme à l'attendu ? |
| :--------------------------------------- | :------------------------------------------------------------------------------------------- | :--------------------- |
| `GET /`                                  | erreur 404 car non défini dans routes                                                        | oui                    |
| `GET /equipements/`                      | code 200 : Listes des équipements                                                            | oui                    |
| `GET /equipements/3?q=x`                 | détail de l'équipement avec l'id 3. Le router récupère uniquement l'id 3 et ignore le reste  | oui                    |
| `GET /equipements/999`                   | erreur 404: équipement introuvable                                                           | oui                    |
| `GET /equipements/abc`                   | erreur 404: considéré comme une route car abc est une chaine de caractère mais pas un entier | oui                    |
| `POST /equipements`                      | erreur 405: page trouvé mais mauvaise méthode http utilisée(doit être GET)                   | oui                    |
| `GET /prets/3/retour`                    | code 200: formulaire du retour de l'équipement                                               | oui                    |
| `POST /prets/3/retour` (prêt déjà rendu) | erreur affichant prêt déjà rendu                                                             | oui                    |
| `GET /index.php`                         | erreur 404 car route introuvable                                                             | oui                    |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  http://localhost:8000/pret.sqlite, code 200 et le fichier pret.sqlite est téléchargé
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  erreur 404 page non trouvé
- **Explication du risque** :  si le .sqllite est exposé dans public/ alors on peut directement accéder à la base de donnée ce qui compromet la sensibilité des. données
- **Règle d'architecture retenue** : ne pas mettre les fichiers sensibles dans le dossier public mais toujours dans d'autres dossiers et ne pas versionner la base de donnée. Toujours penser sécurité avant de coder

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 minutes  
- **Prompt envoyé** :  Comment fonctionne rtrim et parse_url ?
- **Réponse retenue (résumé)** :  `parse_url($url, PHP_URL_PATH)` retourne le **chemin** seul (sans query string ni domaine). `rtrim($s, $chars)` supprime à la fin **chaque caractère** de l'ensemble `$chars`, un par un — pas une sous-chaîne
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** : test  
- **Apprentissage (une phrase, avec vos mots)** : rtrim retire à la fin tous les caractères du masque

### Échange n° 2

- **Partie / niveau** :  Partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  5 minutes 
- **Prompt envoyé** :  Comment faire pour que la connexion est seulement ouvert qu'une seule fois
- **Réponse retenue (résumé)** :  Utiliser `static $pdo = null;` dans `connecter()`. La variable `static` conserve sa valeur entre les appels pendant toute la requête.
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  documentation
- **Apprentissage (une phrase, avec vos mots)** :- `static` dans une fonction = variable qui **survit aux appels** → un `if ($pdo === null)` suffit pour ne créer la connexion qu'une seule fois.

### Échange n° 3

- **Partie / niveau** :  Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  5 minutes 
- **Prompt envoyé** :  Comment faire un regex pour valider un int?
- **Réponse retenue (résumé)** :  Utiliser `\d+` (un ou plusieurs chiffres) entre parenthèses pour le **capturer** : `#^/equipements/(\d+)$#`. Le `^` et le `$` **ancrent** le motif au début et à la fin
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  documentation
- **Apprentissage (une phrase, avec vos mots)** :`\d+` capture un entier positif, et les ancres `^…$` empêchent les matches partiels

### Échange n° 4

- **Partie / niveau** :  Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  15 minutes 
- **Prompt envoyé** :  Comment fonctionnent preg_match, array_shift et array_map dans le dispatcher de routes ?
- **Réponse retenue (résumé)** : preg_match($motif, $sujet, $trouve) retourne 1 si le motif matche, 0 sinon, et remplit $trouve avec le match complet en $trouve[0] puis les captures dans $trouve[1], $trouve[2]… array_shift($trouve) retire le premier élément (le match complet $trouve[0]) et réindexe le tableau → il ne reste que les captures. array_map('intval', $trouve) applique intval à chaque élément → convertit les captures texte en entiers. Puis $action(...$trouve) décompacte le tableau en arguments → action_detail(3)
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : preg_match remplit $trouve avec [match complet, captures…], array_shift retire le match complet pour ne garder que les captures, array_map('intval') les cast en entiers, et ... les passe en arguments à l'action — la chaîne complète du dispatcher

### Échange n° 5

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** :  20 minutes 
- **Prompt envoyé** :  Comment dispatch les données
- **Réponse retenue (résumé)** : **`vue()` — dispatch des données vers un gabarit :**

`extract($donnees, EXTR_SKIP)` crée des **variables locales** dans le scope de `vue()` à partir des clés du tableau (`['equipements' => …]` → `$equipements`), sans écraser les variables existantes (`EXTR_SKIP` évite que `$donnees['titre']` n'écrase le `$titre` passé en paramètre).

**`ob_start()`** démarre la **capture de sortie** : tout `echo` / HTML émis par le gabarit est **mis en tampon** au lieu d'être envoyé directement au navigateur. C'est **indispensable** — sans ça, le HTML du gabarit sortirait **avant** le layout (avant `<!DOCTYPE>`, avant `<head>`), ce qui donnerait une page cassée.

`require $fichier` **exécute le gabarit** → son HTML part dans le **tampon** (pas vers le navigateur).

**`$contenu = ob_get_clean()`** fait **deux choses en une** : il **récupère** le contenu du tampon dans `$contenu` **et l'efface** (arrête la capture). C'est le couple `ob_start` / `ob_get_clean` qui permet d'**encapsuler** le rendu d'un gabarit dans une variable.

Enfin `require layout.php` inclut la mise en page, qui **affiche `$contenu`** (et `$titre`) → le gabarit est **inséré** dans le layout au bon endroit.
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : `extract` + `ob_start` + `require gabarit` + `ob_get_clean` + `require layout` = **capturer** le HTML d'un gabarit dans une variable `$contenu`, puis l'**insérer** dans la mise en page commune — le couple `ob_start` / `ob_get_clean` est **le cœur** du mécanisme, il transforme le rendu d'un fichier PHP en **chaîne** manipulable.

### Échange n° 6

- **Partie / niveau** :  Partie 6, défi
- **Essai seul avant le prompt (durée, résultat)** :  10 minutes 
- **Prompt envoyé** :  Comment remplacer une suite de caractères dans une chaîne, et pourquoi ne pas utiliser str_replace ?
- **Réponse retenue (résumé)** : Pour transformer /equipements/{id} en #^/equipements/(\d+)$#, on utilise preg_replace avec un motif générique qui capture n'importe quel {nom} : '#\{[a-zA-Z_][a-zA-Z0-9_]*\}#' → remplacé par '(\d+)'. Cela fonctionne pour {id}, {pret_id}, {slug}, etc., sans avoir à connaître les noms à l'avance. preg_replace est préféré à str_replace parce que les noms de paramètres sont variables : avec str_replace('{id}', '(\d+)', $route), on ne remplacerait que {id} — il faudrait un appel par nom possible (ingérable). preg_replace traite tous les placeholders en une seule passe grâce au pattern générique
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : preg_replace traite n'importe quel {nom} en une passe grâce à un motif générique (\{…\}), là où str_replace exige un appel par chaîne littérale — c'est la généricité qui impose la regex, pas la performance.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  Les routes ont été centralisées dans `src/routes.php` sous forme lisible (`/equipements/{id}`), puis `construire_motif()` dans `src/router.php` transforme automatiquement chaque `{nom}` en `(\d+)` via `preg_replace` et ancre le motif (`#^…$#`). `repartir()` dispatche ensuite en parcourant les routes, appliquant `preg_match`, retirant le match complet avec `array_shift`, castant les captures avec `array_map('intval')`, puis invoquant l'action par `$action(...$trouve)`. Les cas d'erreur sont distingués par un booléen `$chemin_connu` et une liste de méthodes permises : 405 (`Allow`) si le chemin existe mais pas la méthode, 404 sinon. Enfin, chaque cas a été testé (`/equipements/3`, `/equipements/abc`, `/prets/5/retour`, `POST /equipements`).
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** : Tous les paramètres sont castés en `int`

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
Index.php est le point d'entrée unique de l'application et cela résout le problème de tout faire exposer dans la navigateur

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
Pour éviter que le public arrive à accéder à d'autres dossiers comme la base de donnée. C'est donc une question de sécurité

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
Il contient l'URL demandée telle qu'envoyée par le client : chemin + query string + fragment éventuel, sans le domaine

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404 sert à dire que la page n'existe pas, mais 405 la page existe mais la méthode HTTP utilisé n'est pas adéquat 

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
`ob_start()` sert à mettre le contenu que l'on veut afficher dans un tampon(en mémoire) au lieu d'afficher dans le navigateur. `ob_get_clean` sert à récupérer le contenu du tampon, arrête la capture et vide la mémoire

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
- Pas d'encapsulation(couche métier, accès au données et controller)
- Tous la logique métier se fait dans un seul fichier(fourre tout)

---

## 9\. Bilan

- **Une notion maintenant claire** :  Utilisation des fonctions en tant que paramètre d'une fonction et appel d'un fonction à partir de son nom en string
- **Une notion encore floue** :  fonctionnement des regex
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :   $motif = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '(\d+)', $route);
- **Part du travail assistée par l'IA** (estimation en %) :  70 %
- **Trois limites de mon code actuel (pour la séance 4\)** : 
	- 1\.Tous les paramètres sont castés en `int` 
	- 2\. Pas de validation : equipement/{id donne une erreur 404 alors que l'erreur devrait dire  {} manquant
	- 3\.  Tout se fait dans une seule fichier, pas de design patter séparée(modèle, vue, contrôleur)
- **Question à poser en début de séance 4** : 

### Niveau perçu après la séance

| Compétence                                            | 1   | 2   | 3   | 4   |
| :---------------------------------------------------- | :-- | :-- | :-- | :-- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☐   | x   |
| Écrire une expression régulière simple                | ☐   | ☐   | x   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☐   | x   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐   | ☐   | x   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | x   | ☐   |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé