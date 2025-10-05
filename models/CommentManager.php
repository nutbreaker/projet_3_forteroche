<?php

/**
 * Cette classe sert à gérer les commentaires. 
 */
class CommentManager extends AbstractEntityManager
{
    /**
     * Récupère tous les commentaires d'un article.
     * @param int $idArticle : l'id de l'article.
     * @return array : un tableau d'objets Comment.
     */
    public function getAllCommentsByArticleId(int $idArticle) : array
    {
        $sql = "SELECT * FROM comment WHERE id_article = :idArticle";
        $result = $this->db->query($sql, ['idArticle' => $idArticle]);
        $comments = [];

        while ($comment = $result->fetch()) {
            $comments[] = new Comment($comment);
        }
        return $comments;
    }

    /**
     * Récupère un commentaire par son id.
     * @param int $id : l'id du commentaire.
     * @return Comment|null : un objet Comment ou null si le commentaire n'existe pas.
     */
    public function getCommentById(int $id) : ?Comment
    {
        $sql = "SELECT * FROM comment WHERE id = :id";
        $result = $this->db->query($sql, ['id' => $id]);
        $comment = $result->fetch();
        if ($comment) {
            return new Comment($comment);
        }
        return null;
    }

    /**
     * Ajoute un commentaire.
     * @param Comment $comment : l'objet Comment à ajouter.
     * @return bool : true si l'ajout a réussi, false sinon.
     */
    public function addComment(Comment $comment) : bool
    {
        $sql = "INSERT INTO comment (pseudo, content, id_article, date_creation) VALUES (:pseudo, :content, :idArticle, CURRENT_TIMESTAMP)";
        $result = $this->db->query($sql, [
            'pseudo' => $comment->getPseudo(),
            'content' => $comment->getContent(),
            'idArticle' => $comment->getIdArticle()
        ]);
        return $result->rowCount() > 0;
    }

    /**
     * Supprime un commentaire.
     * @param Comment $comment : l'objet Comment à supprimer.
     * @return bool : true si la suppression a réussi, false sinon.
     */
    public function deleteComment(Comment $comment) : bool
    {
        $sql = "DELETE FROM comment WHERE id = :id";
        $result = $this->db->query($sql, ['id' => $comment->getId()]);
        return $result->rowCount() > 0;
    }

    /**
     * Récupère une liste paginée des commentaires pour un article donné.
     *
     * @param int $idArticle identifiant de l'article
     * @param int $limitPerPage limite de commentaire par page
     * @param int $page la page à afficher
     *
     * @return array la liste des commentaires paginées
     */
    public function getPaginatedCommentsByArticleId(int $idArticle, int $limitPerPage, int $page) : array
    {
        if ($limitPerPage === -1) {
            return $this-> getAllCommentsByArticleId($idArticle);
        }

        $sql = "SELECT * FROM comment WHERE id_article = :idArticle LIMIT :limitPerPage OFFSET :page ";

        $result = $this->db->getPDO()->prepare($sql);
        $result->bindValue(':idArticle', $idArticle, PDO::PARAM_INT);
        $result->bindValue(':limitPerPage', $limitPerPage, PDO::PARAM_INT);
        $result->bindValue(':page', $page, PDO::PARAM_INT);
        $result->execute();

        return $result->fetchAll(PDO::FETCH_CLASS, "Comment");
    }

    /**
     * Récupère le nombre de commentaires pour un article donné.
     *
     * @param int $idArticle identifiant de l'article
     *
     * @return int le nombre de commentaire
     */
    public function getCountComments(int $idArticle) : int
    {
        $sql = "SELECT COUNT(1) FROM comment WHERE id_article = :idArticle";
        $result = $this->db->query($sql, ['idArticle' => $idArticle]);

        return $result->fetchColumn();
    }

}
