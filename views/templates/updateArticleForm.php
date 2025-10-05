<?php 
    /** 
     * Template du formulaire d'update/creation d'un article. 
     */
?>

<div class="content-header">
    <?php require_once 'adminMenu.php'; ?>
</div>

<form action="index.php" method="post" class="foldedCorner">
    <h2><?= $article->getId() == -1 ? "Création d'un article" : "Modification de l'article "?></h2>
    <div class="formGrid">
        <label for="title">Titre</label>
        <input type="text" name="title" id="title" value="<?= $article->getTitle() ?>" required>
        <label for="content">Contenu</label>
        <textarea name="content" id="content" cols="30" rows="10" required><?= $article->getContent() ?></textarea>
        <input type="hidden" name="action" value="updateArticle">
        <input type="hidden" name="id" value="<?= $article->getId() ?>">
        <button class="submit"><?= $article->getId() == -1 ? "Ajouter" : "Modifier" ?></button>
    </div>
</form>

<?php if (!empty($comments)): ?>
        <h2>Gérer les commentaires</h2>

        <table class="admin-comments">
            <tr>
                <th>Utilisateur</th>
                <th>Commentaire</a></th>
                <th></th>
            </tr>

            <?php foreach ($comments as $comment) { ?>
                <tr>
                    <td><?= $comment->getPseudo() ?></td>
                    <td><?= $comment->getContent() ?></td>
                    <td><a class="submit" href="index.php?action=deleteArticleComment&id=<?= $article->getId() ?>&commentId=<?= $comment->getId() ?>&page=<?= $page ?>" <?= Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer ce commentaire ?") ?> >Supprimer</a></td>
                </tr>
            <?php } ?>
        </table>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a class="submit" href="index.php?action=showUpdateArticleForm&id=<?= $article->getId() ?>&page=<?= $page - 1 ?>">Précédent</a>
            <?php endif; ?>

            <?php if ($page < $totalPages): ?>
                <a class="submit" href="index.php?action=showUpdateArticleForm&id=<?= $article->getId() ?>&page=<?= ($page + 1) ?>">Suivant</a>
            <?php endif; ?>

            <?php if ($totalPages > 1): ?>
                <span>Page <?= $page ?> sur <?= $totalPages ?></span>
            <?php endif; ?>
        </div>
<?php endif; ?>

<script>

    
    

</script>