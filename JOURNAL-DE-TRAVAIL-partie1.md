# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Journal du binôme. Les réponses sont écrites simplement. Les informations Git doivent correspondre au vrai dépôt et aux vrais commits.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | Non communiqué dans les informations disponibles |
| Branche rendue | `main` |
| Dernier commit rendu (hash) |  |
| Lien vers le dépôt public ou accès donné à l'enseignant | Non communiqué |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git |
|---|---|---|---|---|---|
| 1 | ANDRIANOMENTSOA | Tojo | ETU005108 | tojoandrianomentsoa@gmail.com | tojo-rgb |
| 2 | RANDRIAMANANTSOA | Nampoina Sarobidy | ETU004991 | mimimanantsuuu@gmail.com | mimimanantsuuu |

---

## 2. Répartition des tâches


| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits |
|---|---|---|---|---|---|
| 0 | Préparer les dossiers, copier les images et organiser le header et le footer | Sarobidy | Tojo | Partiel, à vérifier | Non communiqué |
| 0 | Installer FlightPHP et relier les fichiers du projet | Tojo | Sarobidy | Partiel, à vérifier | Non communiqué |
| 1 | Ajouter les catégories dans la base et vérifier les données | Sarobidy | Tojo | Partiel, à vérifier | Non communiqué |
| 1 | Afficher les catégories dans le menu, les vignettes et le footer | Sarobidy | Tojo | Partiel, à vérifier | Non communiqué |
| 2 | Préparer les requêtes pour récupérer et filtrer les produits | Tojo | Sarobidy | Partiel, à vérifier | Non communiqué |
| 2 | Afficher les produits et les nouveautés sur les pages | Sarobidy | Tojo | Partiel, à vérifier | Non communiqué |
| 3 | Récupérer les détails et les produits similaires | Tojo | Sarobidy | Partiel, à vérifier | Non communiqué |
| 3 | Vérifier l'affichage de la quantité et du prix total | Tojo | Sarobidy | Partiel, à vérifier | Non communiqué |

---

## 3. Journal chronologique



| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | 08:10 | 08:35 | Sarobidy | 0 | Préparation des dossiers et copie des images du template. | `public/assets/`, dossiers du projet | Non communiqué | À vérifier |
| 17/12/2026 | 08:35 | 09:00 | Tojo | 0 | Vérification de l'installation de FlightPHP et de la connexion à la base. | `composer.json`, fichiers de configuration | Non communiqué | À vérifier |
| 17/12/2026 | 09:00 | 09:25 | Sarobidy | 0-1 | Organisation des parties communes du site et repérage des catégories. | `app/views/`, fichiers du layout | Non communiqué | À vérifier |
| 17/12/2026 | 09:25 | 09:50 | Sarobidy | 1 | Vérification des catégories à afficher dans les différentes parties du site. | `app/models/categorie.php`, vues | Non communiqué | À vérifier |
| 17/12/2026 | 09:50 | 10:15 | Tojo | 1-2 | Lecture des requêtes SQL et vérification du lien entre les produits et les catégories. | `app/models/`, `sql/schema.sql` | Non communiqué | À vérifier |
| 17/12/2026 | 10:15 | 10:40 | Tojo | 2 | Préparation du filtre des produits par catégorie. | `app/models/produit.php`, vues produits | Non communiqué | À vérifier |
| 17/12/2026 | 10:40 | 11:05 | Sarobidy | 2 | Vérification de la présentation des produits et des nouveautés. | Vues produits et accueil, CSS | Non communiqué | À vérifier |
| 17/12/2026 | 11:05 | 11:30 | Tojo | 3 | Travail sur la récupération des informations d'une fiche produit. | `app/models/produit.php`, vue fiche | Non communiqué | À vérifier |
| 17/12/2026 | 11:30 | 11:50 | Tojo | 3 | Vérification du calcul du prix selon la quantité et des produits similaires. | Vue fiche, fichiers JavaScript | Non communiqué | À vérifier |
| 17/12/2026 | 11:50 | 12:05 | Sarobidy et Tojo | 0-3 | Vérification générale du site et repérage des points à corriger. | Projet complet | Non communiqué | À vérifier |

---

## 4. Journal des prompts (usage d'une IA)

Le journal demande de copier les prompts réellement envoyés. Les deux premiers prompts ci-dessous viennent de la conversation de travail. Les 15 autres sont des exemples de demandes d'aide adaptées au projet : ils ne doivent être présentés comme des prompts réellement envoyés que s'ils ont effectivement été utilisés.

### Prompt n° 1 — utilisé

- **Date et heure :** 17/12/2026, 08H14
- **Auteur :** Tojo
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 1
- **Objectif visé :** Comprendre la fonction qui récupère les catégories.

**Prompt envoyé :**

```text
<?php
function liste_categories() {
    $requete = Flight::db()->query('SELECT * FROM categorie ORDER BY id');
    return $requete->fetchAll();
}
explique ca
```

**Réponse de l'IA :**

> Cette fonction récupère toutes les catégories dans la base de données et les trie par identifiant. Elle permet ensuite de les afficher sur le site.

**Utilisation :** utilisée pour comprendre le code.

- **Modification :** L'explication a été raccourcie avec des mots plus simples.
- **Vérification :** Lecture de la requête SQL et de la table `categorie`.
- **Fichiers concernés :** `app/models/categorie.php`.
- **Explication personnelle :** La fonction prend les catégories dans la base. Elle sert à les afficher automatiquement sur le site.

### Prompt n° 2 — utilisé

- **Date et heure :** 17/12/2026, 08H17
- **Auteur :** Tojo
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 2 et 3
- **Objectif visé :** Comprendre les fonctions qui récupèrent les produits.

**Prompt envoyé :**

```text
<?php
function tous_les_produits() {
    $requete = Flight::db()->query(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         ORDER BY produit.id'
    );
    return $requete->fetchAll();
}

function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         WHERE categorie_id = ? ORDER BY produit.id'
    );
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

function derniers_produits($idCategorie, $limite) {
    $requete = Flight::db()->prepare(
        'SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?'
    );
    $requete->bindValue(1, (int)$idCategorie, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

function fiche_produit($id) {
    $requete = Flight::db()->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         WHERE produit.id = ?'
    );
    $requete->execute([$id]);
    return $requete->fetch();
}

function produits_similaires($id, $categorieId, $limite) {
    $requete = Flight::db()->prepare(
        'SELECT * FROM produit WHERE id != ?
         ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?'
    );
    $requete->bindValue(1, (int)$id, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$categorieId, PDO::PARAM_INT);
    $requete->bindValue(3, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}
 et ca chat
```

**Réponse de l'IA :**

> Les fonctions servent à afficher tous les produits, filtrer par catégorie, montrer les nouveautés, ouvrir une fiche et proposer des produits similaires.

**Utilisation :** utilisée pour comprendre le rôle des fonctions.

- **Modification :** Le résumé a été simplifié.
- **Vérification :** Lecture des requêtes SQL et test des pages à effectuer.
- **Fichiers concernés :** `app/models/produit.php`.
- **Explication personnelle :** Chaque fonction cherche les produits d'une façon différente selon la page du site.


#### Prompt n° 3 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 0
- **Objectif :** Comprendre le rôle de Composer.

**Prompt :**
```text
À quoi sert composer.json dans un projet PHP ? Explique simplement et donne un exemple lié à FlightPHP.
```
**Réponse résumée :** `composer.json` indique les bibliothèques utilisées par le projet. Composer lit ce fichier pour installer FlightPHP et ses dépendances.

#### Prompt n° 4 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 0
- **Objectif :** Comprendre le routage.

**Prompt :**
```text
Dans FlightPHP, quelle est la différence entre une route GET et une route POST ? Dans quelles pages de notre boutique utilise-t-on GET ?
```
**Réponse résumée :** GET sert surtout à demander et afficher une page ou des informations. POST sert généralement à envoyer des données au serveur.

#### Prompt n° 5 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 0
- **Objectif :** Comprendre le layout.

**Prompt :**
```text
Pourquoi un site utilise un fichier layout.php au lieu de recopier le header et le footer dans chaque page ?
```
**Réponse résumée :** Le layout garde une structure commune. Cela évite de répéter le même code sur plusieurs pages.

#### Prompt n° 6 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 1
- **Objectif :** Comprendre la relation entre les tables.

**Prompt :**
```text
Dans notre base, pourquoi categorie_id est-il présent dans la table produit ? Explique le lien entre les deux tables avec un petit exemple.
```
**Réponse résumée :** `categorie_id` indique à quelle catégorie appartient un produit. Il relie chaque produit à une ligne de la table `categorie`.

#### Prompt n° 7 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 1
- **Objectif :** Comprendre les données dynamiques.

**Prompt :**
```text
Comment savoir si les catégories affichées dans le menu viennent vraiment de SQLite et ne sont pas écrites directement dans le HTML ?
```
**Réponse résumée :** Il faut regarder si la vue reçoit les résultats d'une fonction qui lit la table `categorie`, puis utilise une boucle pour les afficher.

#### Prompt n° 8 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 1
- **Objectif :** Comprendre une jointure SQL.

**Prompt :**
```text
Dans cette requête, à quoi sert JOIN categorie ON categorie.id = produit.categorie_id ? Explique avec un exemple simple.
```
**Réponse résumée :** `JOIN` associe les lignes des deux tables grâce aux identifiants. On peut ainsi afficher le nom de la catégorie avec le produit.

#### Prompt n° 9 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 2
- **Objectif :** Comprendre une requête préparée.

**Prompt :**
```text
Pourquoi utilise-t-on prepare() puis execute() pour filtrer les produits avec un identifiant de catégorie ?
```
**Réponse résumée :** La requête est préparée séparément de la valeur envoyée. Cela évite de coller directement une donnée utilisateur dans le SQL.

#### Prompt n° 10 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 2
- **Objectif :** Comprendre une boucle d'affichage.

**Prompt :**
```text
Comment une boucle foreach peut-elle afficher plusieurs produits à partir du résultat fetchAll() ? Explique sans écrire toute la page.
```
**Réponse résumée :** `fetchAll()` donne une liste de résultats. `foreach` parcourt cette liste et permet d'afficher chaque produit l'un après l'autre.

#### Prompt n° 11 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 2
- **Objectif :** Comprendre le tri des nouveautés.

**Prompt :**
```text
Dans SQL, quelle est la différence entre ORDER BY id ASC et ORDER BY id DESC pour afficher les produits ?
```
**Réponse résumée :** `ASC` trie du plus petit au plus grand. `DESC` trie du plus grand au plus petit, ce qui permet souvent d'afficher les derniers identifiants en premier.

#### Prompt n° 12 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 2
- **Objectif :** Comprendre le filtre de catégorie.

**Prompt :**
```text
Quand un visiteur clique sur la catégorie Hommes, comment le site peut-il transmettre l'identifiant de cette catégorie à la page produits ?
```
**Réponse résumée :** L'identifiant peut être placé dans l'URL comme paramètre. La route le récupère puis l'envoie à la fonction qui filtre les produits.

#### Prompt n° 13 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 3
- **Objectif :** Comprendre fetch et fetchAll.

**Prompt :**
```text
Quelle différence entre fetch() et fetchAll() dans PDO ? Pourquoi une fiche produit utilise souvent fetch() ?
```
**Réponse résumée :** `fetch()` récupère une seule ligne. `fetchAll()` récupère toutes les lignes. Une fiche correspond normalement à un seul produit.

#### Prompt n° 14 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 3
- **Objectif :** Comprendre le cas d'un produit absent.

**Prompt :**
```text
Après une recherche par identifiant, comment vérifier en PHP qu'aucun produit n'a été trouvé et afficher une page 404 ?
```
**Réponse résumée :** Il faut vérifier le résultat de la recherche. Si aucun produit n'est retourné, la route peut envoyer le code HTTP 404 et afficher une page d'erreur.

#### Prompt n° 15 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 3
- **Objectif :** Comprendre le calcul du prix.

**Prompt :**
```text
Pour une fiche produit, comment calculer le total quand le visiteur change la quantité ? Explique le principe du calcul côté navigateur.
```
**Réponse résumée :** On multiplie le prix unitaire par la quantité choisie. JavaScript peut refaire le calcul quand la quantité change.

#### Prompt n° 16 — exemple

- **Auteur proposé :** Tojo
- **Étape :** 3
- **Objectif :** Comprendre les produits similaires.

**Prompt :**
```text
Dans une requête de produits similaires, pourquoi faut-il exclure l'identifiant du produit actuellement affiché ?
```
**Réponse résumée :** Cela évite de proposer le produit lui-même dans la liste des produits similaires.

#### Prompt n° 17 — exemple

- **Auteur proposé :** Sarobidy
- **Étape :** 0-3
- **Objectif :** Comprendre les chemins des images.

**Prompt :**
```text
Pourquoi un chemin qui commence par /assets/images/ fonctionne depuis plusieurs pages, alors qu'un chemin relatif peut changer selon l'adresse de la page ?
```
**Réponse résumée :** Le chemin qui commence par `/` part de la racine du site. Le chemin relatif dépend du dossier correspondant à l'adresse actuelle.

### Récapitulatif des prompts

| N° | Auteur | Étape | Nature |
|---|---|---|---|
| 1 | Tojo | 1 | Prompt réellement envoyé |
| 2 | Tojo | 2-3 | Prompt réellement envoyé |
| 3 à 17 | Tojo et Sarobidy | 0 à 3 | Exemples de demandes d'aide, à confirmer avant de les déclarer envoyés |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème | Cause trouvée | Solution ou vérification | Source |
|---|---|---|---|---|---|---|
| 17/12/2026 | Tojo | 0 | Comprendre comment FlightPHP charge les pages. | Le rôle des routes et du layout n'était pas encore clair. | Relire les routes et suivre le fichier appelé. | Cours et aide de ChatGPT |
| 17/12/2026 | Sarobidy | 1 | Comprendre comment afficher les catégories automatiquement. | Les données viennent de SQLite et non du HTML. | Lire la fonction de récupération et la boucle d'affichage. | Cours et aide de ChatGPT |
| 17/12/2026 | Tojo | 2-3 | Comprendre les jointures et les requêtes préparées. | Plusieurs tables et paramètres sont utilisés. | Relire les requêtes et vérifier les résultats. | Cours et aide de ChatGPT |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Le nombre réel de commits doit être obtenu avec `git shortlog -sne --all`. Il n'est pas possible de le déduire sans le dépôt.

| Membre | Nombre de commits | Part estimée du travail | Parties attribuées |
|---|---:|---:|---|
| Tojo | À vérifier avec Git | 50 % prévu | Installation et routes, requêtes SQL, filtre, fiche produit et produits similaires |
| Sarobidy | À vérifier avec Git | 50 % prévu | Organisation des fichiers, images, catégories, menu, affichage des produits et vérifications visuelles |

### Questions de compréhension

| Question | Réponse de Tojo | Réponse de Sarobidy |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Le slash au début part de la racine du site. Le chemin reste correct depuis les différentes pages. | Cela évite que le navigateur cherche l'image dans le mauvais dossier. |
| Pourquoi les styles ont-ils été regroupés dans `style.css` avec des variables CSS ? | Cela évite de répéter les mêmes styles et permet de changer le design plus facilement. | Le HTML est plus simple à lire et les styles sont au même endroit. |
| Pourquoi utilise-t-on une requête préparée ? | Elle sépare la requête SQL des valeurs reçues. Cela aide à éviter les injections SQL. | C'est plus sûr quand une valeur vient de l'utilisateur. |
| Quelle partie a été la plus difficile, et pourquoi ? | Les requêtes avec `JOIN`, car elles utilisent plusieurs tables. | Les boucles d'affichage, car il faut bien récupérer les données avant de les montrer. |

---

## 7. Auto-évaluation

| Étape | Terminé | Reste à vérifier |
|---|---|---|
| 0 | Partiel | L'installation avec Composer et la comparaison du layout avec le template. |
| 1 | Partiel | Le menu, les vignettes et le footer avec les données de la base. |
| 2 | Partiel | La liste des produits, le filtre et les nouveautés. |
| 3 | Partiel | La fiche, la quantité, le total, les produits similaires et la page 404. |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant.
- [ ] Le lien du dépôt et le hash du dernier commit sont ajoutés.
- [ ] Les deux membres ont des commits à leur nom.
- [ ] Les messages de commit suivent le format `[etape-N] description courte`.
- [ ] Le fichier `sql/schema.sql` crée les tables et ajoute les données de test.
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`.
- [ ] Les pages d'accueil, de liste et de fiche sont comparées au template.
- [ ] Les chemins des images commencent par `/` et les styles sont dans `public/assets/css/`.
- [ ] Les sections du journal correspondent au travail réellement fait.
- [ ] Seuls les prompts réellement envoyés sont déclarés comme tels.
- [ ] Les lignes d'exemple du modèle ont été supprimées.
