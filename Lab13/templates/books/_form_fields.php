<?php
use App\Support\Csrf;
$e = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">

<div class="form-group">
    <label>ISBN</label>
    <input type="text" name="isbn" value="<?= $e((string)($book['isbn'] ?? '')) ?>" placeholder="Например: 978-5-04-116640-3">
    <?php if (isset($errors['isbn'])): ?><div class="error"><?= $e($errors['isbn']) ?></div><?php endif; ?>
</div>

<div class="form-group">
    <label>Название книги</label>
    <input type="text" name="title" value="<?= $e((string)($book['title'] ?? '')) ?>" placeholder="Например: Цветы для Элджернона">
    <?php if (isset($errors['title'])): ?><div class="error"><?= $e($errors['title']) ?></div><?php endif; ?>
</div>

<div class="form-group">
    <label>Автор</label>
    <input type="text" name="author" value="<?= $e((string)($book['author'] ?? '')) ?>" placeholder="Например: Дэниел Киз">
    <?php if (isset($errors['author'])): ?><div class="error"><?= $e($errors['author']) ?></div><?php endif; ?>
</div>

<div class="form-group">
    <label>Количество экземпляров</label>
    <input type="number" name="copies" value="<?= (int)($book['copies'] ?? 1) ?>" min="0">
    <?php if (isset($errors['copies'])): ?><div class="error"><?= $e($errors['copies']) ?></div><?php endif; ?>
</div>
