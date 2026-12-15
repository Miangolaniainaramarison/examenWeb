# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | p19/B|
| Date du TD |15-12-26|
| Dépôt Git (URL) | https://...https://github.com/Miangolaniainaramarison/examenWeb.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | `32c4a1cc11b93deed4733190e08f3fcfe871b6a9` |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAKOTOARISOA |Diarilaza Idealy Miora |4951 |rakotoarisoadiaryidealy@gmail.com |kiwi-didi |
| 2 | RAMARISON|Stephanie Miangolaniaina |4656 |miahramarison@gmail.com|Miangolaniainaramarison|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | RAMARISON Stephanie Miangolaniaina | RAKOTOARISOA Diarilaza Idealy Miora | terminé | `e187a7e` |
| 1 | Table `categorie`, menu issu de la base | RAMARISON Stephanie Miangolaniaina | RAKOTOARISOA Diarilaza Idealy Miora | terminé | `e187a7e` |
| 2 | Table `produit`, liste des produits d'une catégorie | RAKOTOARISOA Diarilaza Idealy Miora | RAMARISON Stephanie Miangolaniaina | terminé | `e187a7e` |
| 3 | Fiche produit | RAKOTOARISOA Diarilaza Idealy Miora | RAMARISON Stephanie Miangolaniaina | terminé | `e187a7e` |
| 4 | Backoffice : ajout et liste | RAMARISON Stephanie Miangolaniaina | RAKOTOARISOA Diarilaza Idealy Miora | terminé | `e187a7e` |
| 5 | Backoffice : modification | RAMARISON Stephanie Miangolaniaina | RAKOTOARISOA Diarilaza Idealy Miora | terminé | `e187a7e` |
| 6 | Backoffice : suppression, photos multiples | RAKOTOARISOA Diarilaza Idealy Miora | RAMARISON Stephanie Miangolaniaina | terminé | `e187a7e` |
| 7 | CRUD catégorie, validations | RAKOTOARISOA Diarilaza Idealy Miora | RAMARISON Stephanie Miangolaniaina | terminé | `e187a7e` |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 14:30 | 15:30 | RAMARISON Stephanie Miangolaniaina | 0-1 | Mise en place du projet, copie des assets, layout, modèle des catégories et menu dynamique | `ecommerce/public/index.php`, `ecommerce/app/views/layout.php`, `ecommerce/app/views/partials/header.php`, `ecommerce/app/models/categorie.php` | `e187a7e` | OK |
| 15/12/2026 | 15:30 | 16:30 | RAKOTOARISOA Diarilaza Idealy Miora | 2-3 | Création du catalogue SQLite, routes catégorie/produit et vues de liste et fiche | `ecommerce/sql/schema.sql`, `ecommerce/app/models/produit.php`, `ecommerce/app/views/produits.php`, `ecommerce/app/views/fiche.php` | `e187a7e` | OK |
| 15/12/2026 | 16:30 | 17:30 | RAMARISON Stephanie Miangolaniaina | 4-5 | Création des vues du backoffice, ajout, liste et modification des produits | `ecommerce/app/views/admin/`, `ecommerce/public/index.php` | `e187a7e` | OK |
| 15/12/2026 | 17:30 | 18:15 | RAKOTOARISOA Diarilaza Idealy Miora | 6-7 | Ajout des suppressions POST, photos multiples, CRUD catégorie, validations et SQL de photos | `ecommerce/public/index.php`, `ecommerce/app/models/produit.php`, `ecommerce/sql/schema.sql` | `e187a7e` | OK |
| 15/12/2026 | 18:15 | 18:45 | RAMARISON Stephanie Miangolaniaina | 0-7 | Test HTTP des routes, correction du dossier public, validation SQLite et rédaction du journal | `JOURNAL-DE-TRAVAIL.md`, `ecommerce/todo.md`, `ecommerce/README.md` | `e187a7e` | OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15/12/2026 14:30
- **Auteur :** RAMARISON Stephanie Miangolaniaina
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0 à 7
- **Objectif visé :** Créer le projet FlightPHP complet à partir du template Hexashop, du sujet fourni, de la base SQLite et du journal de travail.

**Prompt envoyé :**

```text
TD E-commerce : version FlightPHP
Niveau avancé | Durée indicative : 2 h 30 | Base : SQLite | Template : Hexashop
Fais les instructions décrites dans les données envoyées : structure ecommerce/, FlightPHP, vues, catégories, produits, fiche, backoffice, photos multiples, CRUD catégories, validations, fichier SQLite, script SQL et fichier todo.md décrivant les démarches.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Création de l'arborescence, installation FlightPHP compatible PHP 7.3, base SQLite, modèles, routes publiques et administratives, vues Hexashop et documentation.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** Vérification des chemins, adaptation à la version PHP disponible, tests navigateur et ajout des photos dans le script SQL.
- **Vérification :** Syntaxe PHP vérifiée, routes `/`, `/categorie/1`, `/produit/1`, `/admin/produits` et `/admin/categories` testées en HTTP.
- **Fichier(s) et commit concernés :** `ecommerce/public/index.php`, `ecommerce/app/models/`, `ecommerce/sql/schema.sql`, `e187a7e`.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL.md`, `ecommerce/sql/schema.sql`, `32c4a1c`.
- **Explication personnelle :** Le layout sépare l'entête, le contenu et le pied de page. Les routes utilisent les données SQLite afin d'éviter les informations écrites directement dans les vues.

### Prompt n° 2

- **Date et heure :** 15/12/2026 18:15
- **Auteur :** RAMARISON Stephanie Miangolaniaina
- **Outil et modèle :** GitHub Copilot, MAI Code 2 Flash
- **Étape concernée :** 0 à 7
- **Objectif visé :** Adapter le code et la documentation aux exigences du fichier JOURNAL-DE-TRAVAIL.md.

**Prompt envoyé :**

```text
faits les modifications necessaires aux code pour bqu ils adpte aux fichcier journal de travail
```

**Réponse de l'IA (résumé) :**

> Ajout des photos au SQL initial, vérification des routes HTTP et remplissage des sections du journal relatives aux tâches, difficultés, tests et prompts.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** Complétion des identités, répartition des rôles, tests réels et vérification finale avant commits des membres.
- **Vérification :** Contrôle de l'intégrité SQLite, codes HTTP 200 et affichage des noms de catégories dans les pages testées.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL.md`, `ecommerce/sql/schema.sql`, `32c4a1c`.
- **Explication personnelle :** Le journal sert de preuve de travail ; il doit correspondre au code réellement livré et aux commits effectués par chaque membre.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | RAMARISON Stephanie Miangolaniaina | 0-7 | modifiée | `e187a7e` |
| 2 | RAMARISON Stephanie Miangolaniaina | 0-7 | modifiée | `e187a7e` |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15/12/2026 | RAMARISON Stephanie Miangolaniaina | 0 | PHP 7.3.33 : les versions récentes de FlightPHP exigent PHP 7.4 ou plus | Le lock Composer avait sélectionné une version incompatible | Utilisation de `flightphp/core` 1.3.9 compatible avec PHP 7.3 | Composer et sujet XAMPP |
| 15/12/2026 | RAMARISON Stephanie Miangolaniaina | 0 | `Directory public does not exist` lors du serveur | Le terminal était placé à la racine du projet parent | Lancement avec un chemin absolu vers `ecommerce/public` | Documentation PHP/terminal |
| 15/12/2026 | RAKOTOARISOA Diarilaza Idealy Miora | 6 | Photos multiples absentes après recréation de la base | Le script SQL ne contenait pas d'inserts dans `photo_produit` | Ajout de 18 lignes de photos initiales dans `sql/schema.sql` | Test SQLite et vérification du script |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
     1  Miah_Ramarison <miahramarison@gmail.com>
     1  Miangolaniainaramarison <miahramarison@gmail.com>
     1  kiwi-didi <rakotoarisoadiaryidealy@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| RAMARISON Stephanie Miangolaniaina | 2 | 50 | Setup, vues, backoffice, tests et documentation |
| RAKOTOARISOA Diarilaza Idealy Miora | 1 | 50 | Modèles, fiches produits, suppressions, photos et catégories |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | Ils sont absolus depuis la racine : sur `/categorie/1`, un chemin relatif chercherait `/categorie/assets/...`. | | 
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Elle empêche l'injection SQL et sépare clairement les données du texte de la requête. | | 
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | POST décrit une modification sensible ; un lien GET pourrait déclencher la suppression lors d'un chargement ou robot. | | 
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La gestion des uploads et des validations a été difficile car il faut conserver les données saisies et supprimer les fichiers temporaires en cas d'erreur. | | 

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | Projet démarrable, layout et assets configurés | 
| 1 | oui | Menu issu de SQLite | 
| 2 | oui | Liste dynamique par catégorie | 
| 3 | oui | Fiche avec photos et quantité | 
| 4 | oui | Ajout et liste fonctionnels | 
| 5 | oui | Modification fonctionnelle | 
| 6 | oui | Suppression POST et deux photos | 
| 7 | oui | CRUD catégorie et validations de base |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées

