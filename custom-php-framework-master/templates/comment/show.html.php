<?php
/** @var array $comment */
/** @var \App\Service\Router $router */

$title = "Podgląd komentarza #{$comment['id']}";
ob_start(); ?>

    <h1>Szczegóły komentarza</h1>

    <div style="background: #fdfdfd; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
        <p><strong>ID komentarza:</strong> <?= $comment['id'] ?></p>
        <p><strong>Autor:</strong> <?= htmlspecialchars($comment['author']) ?></p>
        <p><strong>Treść:</strong></p>
        <blockquote style="font-style: italic; color: #555;">
            <?= nl2br(htmlspecialchars($comment['content'])) ?>
        </blockquote>
        <p><strong>Przypisany do posta o ID:</strong> <?= $comment['post_id'] ?></p>
    </div>

    <ul class="action-list" style="margin-top: 20px;">
        <li>
            <a href="<?= $router->generatePath('post-show', ['id' => $comment['post_id']]) ?>">Powrót do posta</a>
        </li>
        <li>
            <a href="<?= $router->generatePath('comment-edit', ['id' => $comment['id']]) ?>">Edytuj ten komentarz</a>
        </li>
    </ul>

<?php $main = ob_get_clean(); ?>

<?php include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php'; ?>