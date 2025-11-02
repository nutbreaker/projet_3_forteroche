---
marp: true
theme: default
---

# Projet 3

[![bg right:45%](./blog.png)](https://github.com/nutbreaker/projet_3_forteroche)

## Blog de l'autrice Emilie Forteroche

### _OpenClassrooms_

_Par André M._

---

## Résumé du Projet

Ce projet consiste à faire évoluer le blog de l'autrice Emilie Forteroche afin d'ajouter la fonctionnalité de suppression de commentaires ainsi qu'une page permettant monitorer son blog.

**Objectif :** Mettre en pratique du modèle MVC.

---

## Livrables

- Un blog avec une partie publique pour les lecteurs et une privée pour l'administrateur.
- Fonctionnalités implémentées :
  - ajout et modération de commentaires
  - page de monitoring pour suivre l'activité du blog avec possibilité de trier par vues, nombre de commentaires ou date de publication

---

## Architecture du Projet

- **`index.php`** : point d'entrée unique de l'application
- **`controllers/`** : logique de l'application
  - `ArticleController` : gère l'affichage des articles
  - `CommentController` : gère l'ajout de commentaires
  - `AdminController` : gère l'admin
- **`models/`** : gère l'interaction avec la base de données
  - `ArticleManager`, `CommentManager`, `UserManager`
  - `AbstractEntityManager` et `DBManager` pour la connexion à la base de données
- **`views/`** : contient les vues

---

## Étapes de Réalisation (1/2)

- [**Étape 1 : Initialisez le projet**](https://github.com/nutbreaker/projet_3_forteroche/commit/94b96d671baa0746b5220743fd4f91c90fb7ff01)
  - création du projet à partir de la source fournie par [OC](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche)
- [**Étape 2 : Stockez les informations manquantes**](https://github.com/nutbreaker/projet_3_forteroche/commit/359f242acd051058a285858946f08324d8772c1c)
  - ajout d'un champ `vue` permettant de stocker le nombre de vues pour un article
- [**Étape 3 : Créez la page de monitoring**](https://github.com/nutbreaker/projet_3_forteroche/commit/90a73f541c539ebaf438d097efe88aacc08cdab2)
  - ajout d'une page pour suivre le nombre de vues et de commentaires par article

---

## Étapes de Réalisation (2/2)

- [**Étape 4 : Mettez en place le tri**](https://github.com/nutbreaker/projet_3_forteroche/commit/d27bc4bcbfa80d55f26f5d8069970c9b03cffa99)
  - ajout de la possibilité de trier les articles sur la page de monitoring
- [**Étape 5 : Supprimez les commentaires**](https://github.com/nutbreaker/projet_3_forteroche/commit/7123f3026084cf8de3ede0bed625b47faa88fd29)
  - ajout de la fonctionnalité de suppression des commentaires

---

## Conclusion

- **Résumé du travail accompli :** Ajout de nouvelles fonctionnalités au blog de l'autrice Emilie Forteroche.

### Notes

- préférer l'injection de dépendances pour faciliter les unitaires [1](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/controllers/AdminController.php#L18), [2](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/controllers/AdminController.php#L66), [3](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/controllers/AdminController.php#L57-L58), [4](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/models/AbstractEntityManager.php#L16)
- préférer l'utilisation de [fetchObject](https://www.php.net/manual/en/pdostatement.fetchobject.php) et [PDO::FETCH_CLASS](https://www.php.net/manual/en/pdostatement.fetchall.php) pour supprimer [hydrate](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/models/AbstractEntity.php#L14-L36)
- préférer l'utilisation du [templating php](https://github.com/OpenClassrooms-Student-Center/PHP-blog-emilie-forteroche/blob/a417fbcbd6a11b961c8ed206804920cac5489ef8/views/templates/detailArticle.php#L23-L39)