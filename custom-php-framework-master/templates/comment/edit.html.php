<?php
/** @var \App\Service\Router $router */
/** @var array $comment */

$title = "Edytuj komentarz od {$comment['author']}";
ob_start(); ?>

    <h1>Edytuj komentarz</h1>

    <form action="<?= $router->generatePath('comment-edit', ['id' => $comment['id']]) ?>" method="post">
        <div class="form-group">
            <label for="author">Autor:</label>
            <input type="text" id="author" name="comment[author]" value="<?= htmlspecialchars($comment['author']) ?>">
        </div>

        <div class="form-group">
            <label for="content">Treść:</label>
            <textarea id="content" name="comment[content]"><?= htmlspecialchars($comment['content']) ?></textarea>
        </div>

        <div class="form-group">
            <input type="submit" value="Zapisz zmiany">
        </div>
    </form>

    <a href="<?= $router->generatePath('post-index') ?>">Anuluj</a>

<?php $main = ob_get_clean(); ?>
<?php include __DIR__ . '/../base.html.php'; ?>