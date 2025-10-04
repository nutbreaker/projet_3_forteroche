<?php

/** 
 * Affichage de la partie monitoring : liste des articles content le titre, le nombre de vues ainsi que le nombre de commentaires. 
 * Et un formulaire pour ajouter un article. 
 */
?>

<h2>Monitoring des articles</h2>

<table class="monitoringArticle">
    <tr>
        <th>Titre</th>
        <th>N° vues</th>
        <th>N° commentaires</th>
        <th>Date de publication</th>
    </tr>

    <?php foreach ($articles as $article) { ?>
        <tr>
            <td><?= $article->getTitle() ?></td>
            <td><?= $article->getVue() ?></td>
            <td><?= $commentsCount[$article->getId()] ?></td>
            <td><?= Utils::convertDateToFrenchFormat($article->getDateCreation()) ?></td>
        </tr>
    <?php } ?>
</table>

<a class="submit" href="index.php?action=admin">Edition des articles</a>