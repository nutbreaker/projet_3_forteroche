<?php 
/**
 * Contrôleur de la partie admin.
 */
 
class AdminController {

    /**
     * Affiche la page d'administration.
     * @return void
     */
    public function showAdmin() : void
    {
        // On vérifie que l'utilisateur est connecté.
        $this->checkIfUserIsConnected();

        // On récupère les articles.
        $articleManager = new ArticleManager();
        $articles = $articleManager->getAllArticles();

        // On affiche la page d'administration.
        $view = new View("Administration");
        $view->render("admin", [
            'articles' => $articles
        ]);
    }

    /**
     * Affiche la page de moniroting.
     * @return void
     */
    public function showMonitoring(): void
    {
        // On vérifie que l'utilisateur est connecté.
        $this->checkIfUserIsConnected();

        // On récupère les articles et commentaires.
        $articleManager = new ArticleManager();
        $articles = $articleManager->getAllArticles();
        $commentManager = new CommentManager();
        $commentsCount = [];

        foreach ($articles as $article) {
            $commentsCount[$article->getId()] = count(
                $commentManager->getAllCommentsByArticleId($article->getId())
            );
        }

        usort($articles, function ($articleA, $articleB) use($commentsCount) {
            if(empty($_GET['column']) || empty($_GET['direction'])) return 0;

            // Order by vue
            if($_GET['column'] === 'vue') {
                return $_GET['direction']=== 'asc' ?
                    $articleA->getVue() <=> $articleB->getVue() :
                    $articleB->getVue() <=> $articleA->getVue();
            }

            // Order by date
            if($_GET['column'] === 'date') {
                return $_GET['direction']=== 'asc' ?
                    $articleA->getDateCreation() <=> $articleB->getDateCreation() :
                    $articleB->getDateCreation() <=> $articleA->getDateCreation();
            }

            // Order by comments
            if($_GET['column'] === 'comments') {
                return $_GET['direction']=== 'asc' ?
                    $commentsCount[$articleA->getId()] <=> $commentsCount[$articleB->getId()] :
                    $commentsCount[$articleB->getId()] <=> $commentsCount[$articleA->getId()];
            }

            return 0;
        });

        // On affiche la page d'administration.
        $view = new View("Administration");
        $view->render("monitoring", [
            'articles' => $articles,
            'commentsCount' => $commentsCount,
        ]);
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     * @return void
     */
    private function checkIfUserIsConnected() : void
    {
        // On vérifie que l'utilisateur est connecté.
        if (!isset($_SESSION['user'])) {
            Utils::redirect("connectionForm");
        }
    }

    /**
     * Affichage du formulaire de connexion.
     * @return void
     */
    public function displayConnectionForm() : void 
    {
        $view = new View("Connexion");
        $view->render("connectionForm");
    }

    /**
     * Connexion de l'utilisateur.
     * @return void
     */
    public function connectUser() : void 
    {
        // On récupère les données du formulaire.
        $login = Utils::request("login");
        $password = Utils::request("password");

        // On vérifie que les données sont valides.
        if (empty($login) || empty($password)) {
            throw new Exception("Tous les champs sont obligatoires. 1");
        }

        // On vérifie que l'utilisateur existe.
        $userManager = new UserManager();
        $user = $userManager->getUserByLogin($login);
        if (!$user) {
            throw new Exception("L'utilisateur demandé n'existe pas.");
        }

        // On vérifie que le mot de passe est correct.
        if (!password_verify($password, $user->getPassword())) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            throw new Exception("Le mot de passe est incorrect : $hash");
        }

        // On connecte l'utilisateur.
        $_SESSION['user'] = $user;
        $_SESSION['idUser'] = $user->getId();

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Déconnexion de l'utilisateur.
     * @return void
     */
    public function disconnectUser() : void 
    {
        // On déconnecte l'utilisateur.
        unset($_SESSION['user']);

        // On redirige vers la page d'accueil.
        Utils::redirect("home");
    }

    /**
     * Affichage du formulaire d'ajout d'un article.
     * @return void
     */
    public function showUpdateArticleForm() : void 
    {
        $this->checkIfUserIsConnected();

        $id = Utils::request("id", -1);
        $maxPerPage = 5;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
        $currentPage = ($page -1) * $maxPerPage;

        $articleManager = new ArticleManager();
        $article = $articleManager->getArticleById($id);

        if (!$article) {
            $article = new Article();
        }

        $commentManager = new CommentManager();
        $comments = $commentManager
            ->getPaginatedCommentsByArticleId(
                $article->getId(),
                $maxPerPage,
                $currentPage
        );
        $commentsCount = $commentManager->getCountComments($article->getId());

        $totalPages = ceil($commentsCount / $maxPerPage);

        $view = new View("Edition d'un article");
        $view->render("updateArticleForm", [
            'article' => $article,
            'comments' => $comments,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * Ajout et modification d'un article. 
     * On sait si un article est ajouté car l'id vaut -1.
     * @return void
     */
    public function updateArticle() : void 
    {
        $this->checkIfUserIsConnected();

        // On récupère les données du formulaire.
        $id = Utils::request("id", -1);
        $title = Utils::request("title");
        $content = Utils::request("content");

        // On vérifie que les données sont valides.
        if (empty($title) || empty($content)) {
            throw new Exception("Tous les champs sont obligatoires. 2");
        }

        // On crée l'objet Article.
        $article = new Article([
            'id' => $id, // Si l'id vaut -1, l'article sera ajouté. Sinon, il sera modifié.
            'title' => $title,
            'content' => $content,
            'id_user' => $_SESSION['idUser']
        ]);

        // On ajoute l'article.
        $articleManager = new ArticleManager();
        $articleManager->addOrUpdateArticle($article);

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }


    /**
     * Suppression d'un article.
     * @return void
     */
    public function deleteArticle() : void
    {
        $this->checkIfUserIsConnected();

        $id = Utils::request("id", -1);

        // On supprime l'article.
        $articleManager = new ArticleManager();
        $articleManager->deleteArticle($id);
       
        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Suppression d'un commentaire d'un article.
     *
     * @return void
     */
    public function deleteArticleComment() : void
    {
        $this->checkIfUserIsConnected();

        $id = Utils::request("id", -1);
        $commentId = Utils::request("commentId", -1);
        $page = Utils::request("page", 1);

        // On supprime le commentaire.
        $commentManager = new CommentManager();
        $commentManager->deleteComment(new Comment(["id" => $commentId]));

        // On redirige vers la page d'administration.
        Utils::redirect("showUpdateArticleForm", [
            "id" => $id ,
            "page" => $page
        ]);
    }
}