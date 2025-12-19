<?php /** @var array $comments */ ?>
<div class="comments-container">
    <?php if (empty($comments)): ?>
        <p>Brak komentarzy pod tym postem.</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">
                <strong><?= htmlspecialchars($comment['author']) ?></strong> napisał:
                <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                <small>
                    <a href="<?= $router->generatePath('comment-edit', ['id' => $comment['id']]) ?>">Edytuj</a> |
                    <a href="<?= $router->generatePath('comment-delete', ['id' => $comment['id']]) ?>" onclick="return confirm('Usunąć?')">Usuń</a>
                </small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>