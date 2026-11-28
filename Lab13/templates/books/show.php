<?php
use App\Support\Csrf;
$e = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="card">
    <h1><?= $e($book['title']) ?></h1>

    <div class="detail-row">
        <span class="detail-label">Автор</span>
        <span><strong><?= $e($book['author']) ?></strong></span>
    </div>
    <div class="detail-row">
        <span class="detail-label">ISBN</span>
        <span><?= $e($book['isbn']) ?></span>
    </div>
    <div class="detail-row">
        <span class="detail-label">В наличии</span>
        <span><span class="badge"><?= (int)$book['copies'] ?> экз.</span></span>
    </div>

    <div class="actions">
        <a href="/books/<?= (int)$book['id'] ?>/edit" class="btn btn-primary">Редактировать</a>
        <a href="/books" class="btn btn-outline">Назад к списку</a>

        <form method="POST" action="/books/<?= (int)$book['id'] ?>/delete" style="margin-left: auto;">
            <input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить эту книгу?')">Удалить</button>
        </form>
    </div>
</div>
