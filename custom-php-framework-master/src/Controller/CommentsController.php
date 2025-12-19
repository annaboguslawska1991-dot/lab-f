<?php
namespace App\Controller;

use App\Model\Comments;
use App\Service\Router;
use App\Service\Templating;

class CommentsController
{
    // wyswietla liste komanetarz
    public function indexAction(Templating $templating, Router $router): ?string {
        $config = new \App\Service\Config();
        $pdo = new \PDO($config->get('db_dsn'), $config->get('db_user'), $config->get('db_pass'));
        $comments = $pdo->query("SELECT * FROM comment")->fetchAll(\PDO::FETCH_ASSOC);

        return $templating->render('comment/index.html.php', [
            'comments' => $comments,
            'router' => $router,
        ]);
    }

    // dodawanie
    public function addAction(array $commentData, Router $router): void
    {
        $config = new \App\Service\Config();
        $pdo = new \PDO($config->get('db_dsn'), $config->get('db_user'), $config->get('db_pass'));

        $stmt = $pdo->prepare("INSERT INTO comment (post_id, author, content) VALUES (:post_id, :author, :content)");
        $stmt->execute([
            ':post_id' => $commentData['post_id'],
            ':author' => $commentData['author'],
            ':content' => $commentData['content']
        ]);

        // Po dodaniu wracamy do widoku posta
        $router->redirect("post-show&id=" . $commentData['post_id']);
    }

    public function showAction(int $id, Templating $templating, Router $router): ?string
    {
        // polaczeniez baza
        $config = new \App\Service\Config();
        $pdo = new \PDO($config->get('db_dsn'), $config->get('db_user'), $config->get('db_pass'));

        // pobranie konkretnego kom po id
        $stmt = $pdo->prepare("SELECT * FROM comment WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $comment = $stmt->fetch(\PDO::FETCH_ASSOC);

        // obsluga bledu jesi nie ustnieje
        if (!$comment) {
            throw new \App\Exception\NotFoundException("Komentarz o ID $id nie istnieje.");
        }

        //rend widoku
        return $templating->render('comment/show.html.php', [
            'comment' => $comment,
            'router' => $router,
        ]);
    }

    // edycja konkretnego koamnetarza
    public function editAction(int $id, ?array $commentData, Templating $templating, Router $router): ?string {
        $config = new \App\Service\Config();
        $pdo = new \PDO($config->get('db_dsn'), $config->get('db_user'), $config->get('db_pass'));

        if ($commentData) {
            $stmt = $pdo->prepare("UPDATE comment SET author = :author, content = :content WHERE id = :id");
            $stmt->execute([':author' => $commentData['author'], ':content' => $commentData['content'], ':id' => $id]);
            $router->redirect("post-index");
            return null;
        }

        $stmt = $pdo->prepare("SELECT * FROM comment WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $comment = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $templating->render('comment/edit.html.php', ['comment' => $comment, 'router' => $router]);
    }

    // usuwanie komentarza
    public function deleteAction(int $id, Router $router): void {
        $config = new \App\Service\Config();
        $pdo = new \PDO($config->get('db_dsn'), $config->get('db_user'), $config->get('db_pass'));
        $stmt = $pdo->prepare("DELETE FROM comment WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $router->redirect("post-index");
    }
}