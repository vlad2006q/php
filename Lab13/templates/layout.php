<?php
use App\Support\Flash;
$messages = Flash::consume();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека — Каталог книг</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --radius: 10px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
            margin-bottom: 32px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links { display: flex; gap: 12px; align-items: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-outline { background: var(--surface); border-color: var(--border); color: var(--text); }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: var(--danger-hover); }

        .flash {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-weight: 500;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        h1 { font-size: 1.65rem; margin-bottom: 20px; color: #0f172a; }
        
        /* Поиск */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .search-bar input {
            flex: 1;
            min-width: 220px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .search-bar input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

        /* Список книг */
        .book-list { display: flex; flex-direction: column; gap: 12px; }
        .book-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            transition: transform 0.1s ease, box-shadow 0.15s ease;
        }
        .book-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: #cbd5e1;
        }
        .book-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            display: block;
            margin-bottom: 4px;
        }
        .book-title:hover { text-decoration: underline; }
        .book-meta { font-size: 0.9rem; color: var(--muted); }
        .badge {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Формы */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 6px; font-size: 0.95rem; }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .form-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .error { color: var(--danger); font-size: 0.85rem; margin-top: 5px; }
        .actions { display: flex; gap: 10px; margin-top: 24px; align-items: center; }

        /* Карточка книги */
        .detail-row { padding: 12px 0; border-bottom: 1px solid var(--border); display: flex; }
        .detail-row:last-of-type { border-bottom: none; }
        .detail-label { width: 220px; color: var(--muted); font-weight: 500; }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--muted); }
    </style>
</head>
<body>
    <header>
        <div class="container nav-inner">
            <a href="/books" class="brand">📚 Библиотека</a>
            <div class="nav-links">
                <a href="/books" class="btn btn-outline">Все книги</a>
                <a href="/books/create" class="btn btn-primary">+ Добавить книгу</a>
            </div>
        </div>
    </header>

    <div class="container">
        <?php foreach ($messages['success'] ?? [] as $msg): ?>
            <div class="flash">✓ <?= htmlspecialchars($msg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        <?php endforeach; ?>

        <main><?= $content ?></main>
    </div>
</body>
</html>
