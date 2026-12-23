# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                  |
| :---------------------------- | :----------------------------------------------- |
| **Numéro ETU**                | ETU003193                                        |
| **Nom et prénom**             | RANDRIANOROSON Mitanasoa Maharavo                |
| **Date**                      | 23 décembre                                      |
| **Durée réelle**              |                                                  |
| **Dépôt public**              | https://github.com/maharavo1rdn/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`         |
| **Dernier commit**            |                                                  |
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

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                 | Difficulté rencontrée | Solution trouvée |
| :---- | :----- | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-------------------- | :--------------- |
| 9h    | 1      | Créé `src/config.php` avec les constantes `RACINE`, `DB_FILE`, `NOM_APPLICATION`, déplacé la connexion de `inc/db.php` vers `src/db.php` en implémentant `connecter()` avec `static $pdo` (singleton : une seule connexion par requête), mis à jour les `require` et remplacé `global $pdo` par `connecter()` dans les fonctions. |                       |                  |
|       | 2      |                                                                                                                                                                                                                                                                                                                                   |                       |                  |
|       | 3      |                                                                                                                                                                                                                                                                                                                                   |                       |                  |
|       | 4      |                                                                                                                                                                                                                                                                                                                                   |                       |                  |
|       | 5      |                                                                                                                                                                                                                                                                                                                                   |                       |                  |
|       | 6      |                                                                                                                                                                                                                                                                                                                                   |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans rtrim, si un url se terminer par /, ce caractère n'est pas enlever tandis que rtrim uniformise la terminaison des url et enlever tous les / à la fin des url. C'est la seul partie exposé au web, alors on ne peut pas accéder aux autres pages depuis le navigateur. C'est pour une question de sécurisation

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` |  |  |
| `GET /equipements/` |  |  |
| `GET /equipements/3?q=x` |  |  |
| `GET /equipements/999` |  |  |
| `GET /equipements/abc` |  |  |
| `POST /equipements` |  |  |
| `GET /prets/3/retour` |  |  |
| `POST /prets/3/retour` (prêt déjà rendu) |  |  |
| `GET /index.php` |  |  |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  
- **Explication du risque** :  
- **Règle d'architecture retenue** :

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

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé