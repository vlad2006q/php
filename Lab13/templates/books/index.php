<?php
$e = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Каталог книг</h1>

<form method="GET" action="/books" class="search-bar">
    <input type="text" name="author" value="<?= $e((string)$authorFilter) ?>" placeholder="Поиск по фамилии автора...">
    <button type="submit" class="btn btn-primary">Найти</button>
    <?php if ($authorFilter !== ''): ?>
        <a href="/books" class="btn btn-outline">Сбросить</a>
    <?php endif; ?>
</form>

<?php if ($books === []): ?>
    <div class="card empty-state">
        <p>Книг по вашему запросу не найдено.</p>
    </div>
<?php else: ?>
    <div class="book-list">
        <?php foreach ($books as $book): ?>
            <article class="book-item">
                <div>
                    <a href="/books/<?= (int)$book['id'] ?>" class="book-title">
                        <?= $e($book['title']) ?>
                    </a>
                    <div class="book-meta">
                        Автор: <strong><?= $e($book['author']) ?></strong> &bull; ISBN: <?= $e($book['isbn']) ?>
                    </div>
                </div>
                <span class="badge"><?= (int)$book['copies'] ?> экз.</span>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
