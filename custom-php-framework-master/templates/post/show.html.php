<?php

/** @var \App\Model\Post $post */
/** @var \App\Service\Router $router */

$title = "{$post->getSubject()} ({$post->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= $post->getSubject() ?></h1>
    <article>
        <?= $post->getContent();?>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('post-index') ?>">Back to list</a></li>
        <li><a href="<?= $router->generatePath('post-edit', ['id'=> $post->getId()]) ?>">Edit</a></li>
    </ul>

    <hr>
    <h3>Komentarze:</h3>
<?php include __DIR__ . '/../comment/_list.html.php'; ?>

    <h3>Dodaj komentarz</h3>
    <form action="<?= $router->generatePath('comment-add') ?>" method="post" style="margin-top: 20px;">
        <input type="hidden" name="comment[post_id]" value="<?= $post->getId() ?>">

        <div style="margin-bottom: 10px;">
            <label for="author">Autor:</label><br>
            <input type="text" id="author" name="comment[author]" required style="width: 100%; padding: 5px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="content">Treść:</label><br>
            <textarea id="content" name="comment[content]" required style="width: 100%; height: 80px; padding: 5px;"></textarea>
        </div>

        <button type="submit" style="padding: 10px 20px; cursor: pointer;">Dodaj komentarz</button>
    </form>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
