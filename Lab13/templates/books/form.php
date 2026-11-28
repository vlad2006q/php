<?php
$isEdit = ($mode === 'edit');
$action = $isEdit ? '/books/' . (int)$book['id'] . '/edit' : '/books';
?>
<div class="card">
    <h1><?= $isEdit ? 'Редактирование книги' : 'Добавление новой книги' ?></h1>

    <form method="POST" action="<?= $action ?>">
        <?php require __DIR__ . '/_form_fields.php'; ?>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="/books" class="btn btn-outline">Отмена</a>
        </div>
    </form>
</div>
