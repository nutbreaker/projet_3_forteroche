<?php

/** 
 * Affichage de la partie monitoring : liste des articles content le titre, le nombre de vues ainsi que le nombre de commentaires. 
 * Et un formulaire pour ajouter un article. 
 */
?>

<div class="content-header">
    <h2>Monitoring des articles</h2>

    <?php require_once 'adminMenu.php'; ?>
</div>

<table class="monitoringArticle">
    <tr>
        <th>Titre</th>
        <th class="<?= Utils::selected('vue') ?>">
            <a href="<?= Utils::orderBy('monitoring', 'vue'); ?>">N° vues</a>
            <span><?= Utils::orderDirectionSign('vue') ?></span>
        </th>
        <th class="<?= Utils::selected('comments') ?>">
            <a href="<?= Utils::orderBy('monitoring', 'comments'); ?>">N° commentaires</a>
            <span><?= Utils::orderDirectionSign('comments') ?></span></th>
        <th class="<?= Utils::selected('date') ?>">
            <a href="<?= Utils::orderBy('monitoring', 'date'); ?>">Date de publication</a>
            <span><?= Utils::orderDirectionSign('date') ?></span></th>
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
