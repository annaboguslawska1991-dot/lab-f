<?php
/** @var \App\Service\Router $router */
/** @var array $comments */

$title = 'All Comments';
ob_start(); ?>

    <h1>Lista wszystkich komentarzy</h1>
    <a href="<?= $router->generatePath('post-index') ?>">Powrót do postów</a>

    <ul class="index-list">
        <?php foreach ($comments as $comment): ?>
            <li>
                <strong><?= htmlspecialchars($comment['author']) ?></strong>:
                <?= htmlspecialchars(substr($comment['content'], 0, 50)) ?>...
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('comment-edit', ['id' => $comment['id']]) ?>">Edytuj</a></li>
                    <li>
                        <form action="<?= $router->generatePath('comment-delete') ?>" method="post">
                            <input type="hidden" name="id" value="<?= $comment['id'] ?>">
                            <input type="submit" value="Usuń" onclick="return confirm('Na pewno?')">
                        </form>
                    </li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean(); ?>
<?php include __DIR__ . '/../base.html.php'; ?>