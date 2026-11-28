<?php
declare(strict_types=1);

use App\Controller\BookController;
use App\Repository\BookRepository;
use App\Routing\Router;
use App\Support\Csrf;
use App\Support\Flash;
use App\View\Renderer;

require dirname(__DIR__) . '/vendor/autoload.php';

// Инициализация тестовой БД SQLite в памяти
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('CREATE TABLE books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    isbn TEXT NOT NULL UNIQUE,
    title TEXT NOT NULL,
    author TEXT NOT NULL,
    copies INTEGER NOT NULL
)');

$renderer   = new Renderer(dirname(__DIR__) . '/templates');
$repository = new BookRepository($pdo);
$controller = new BookController($repository, $renderer);
$router     = new Router();

$_SESSION = [];
$token = Csrf::token();

// Регистрация маршрутов для теста
$router->add('GET', '/books', fn () => $controller->index($_GET));
$router->add('GET', '/books/create', fn () => $controller->create());
$router->add('POST', '/books', fn () => $controller->store($_POST));
$router->add('GET', '/books/{id}', fn (string $id) => $controller->show($id));
$router->add('GET', '/books/{id}/edit', fn (string $id) => $controller->edit($id));
$router->add('POST', '/books/{id}/edit', fn (string $id) => $controller->update($id, $_POST));
$router->add('POST', '/books/{id}/delete', fn (string $id) => $controller->destroy($id, $_POST));

function assertTrue(bool $cond, string $msg): void {
    if (!$cond) {
        fwrite(STDERR, "[FAIL] $msg\n");
        exit(1);
    }
    echo "[PASS] $msg\n";
}

// Тест 1: GET списка -> 200
$_GET = [];
$res = $router->dispatch('GET', '/books');
assertTrue($res->status === 200 && str_contains($res->body, 'Каталог книг'), '1. GET /books -> 200');

// Тест 6: Корректный create -> 303
$_POST = ['_csrf' => $token, 'isbn' => '978-5-001', 'title' => 'Мастер и Маргарита', 'author' => 'Булгаков', 'copies' => '5'];
$res = $router->dispatch('POST', '/books');
assertTrue($res->status === 303 && ($res->headers['Location'] ?? '') === '/books/1', '6. Корректный create -> 303 redirect');

// Тест 12: Flash потребляется один раз (повторный GET не повторяет сообщение)
$firstFlash = Flash::consume();
$secondFlash = Flash::consume();
assertTrue(!empty($firstFlash['success']) && empty($secondFlash), '12. PRG & Flash одноразовый');

// Тест 2: GET существующего id -> 200
$res = $router->dispatch('GET', '/books/1');
assertTrue($res->status === 200 && str_contains($res->body, 'Мастер и Маргарита'), '2. GET /books/1 -> 200');

// Тест 3: GET неизвестного id -> 404
$res = $router->dispatch('GET', '/books/999');
assertTrue($res->status === 404, '3. GET /books/999 -> 404');

// Тест 4: Неизвестный путь -> 404
$res = $router->dispatch('GET', '/unknown');
assertTrue($res->status === 404, '4. GET /unknown -> 404');

// Тест 5: POST на GET-only URI -> 405
$res = $router->dispatch('POST', '/books/1');
assertTrue($res->status === 405 && ($res->headers['Allow'] ?? '') === 'GET', '5. POST /books/1 -> 405 + Allow');

// Тест 7: Некорректный create -> 422 и заполненная форма
$_POST = ['_csrf' => $token, 'isbn' => '', 'title' => 'Тест', 'author' => '', 'copies' => '-1'];
$res = $router->dispatch('POST', '/books');
assertTrue($res->status === 422 && str_contains($res->body, 'Тест'), '7. Некорректный create -> 422');

// Тест 8: Корректный update -> 303 и новые данные
$_POST = ['_csrf' => $token, 'isbn' => '978-5-001', 'title' => 'Собачье сердце', 'author' => 'Булгаков', 'copies' => '3'];
$res = $router->dispatch('POST', '/books/1/edit');
assertTrue($res->status === 303 && $repository->find(1)['title'] === 'Собачье сердце', '8. Корректный update -> 303');

// Тест 11: XSS-инъекция (<script> в title) экранируется
$_POST = ['_csrf' => $token, 'isbn' => '978-5-002', 'title' => '<script>alert(1)</script>', 'author' => 'Хакер', 'copies' => '1'];
$router->dispatch('POST', '/books');
$res = $router->dispatch('GET', '/books/2');
assertTrue(!str_contains($res->body, '<script>alert(1)</script>') && str_contains($res->body, '&lt;script&gt;'), '11. XSS экранирован');

// Тест 9: Delete без CSRF -> 403
$_POST = [];
$res = $router->dispatch('POST', '/books/1/delete');
assertTrue($res->status === 403 && $repository->find(1) !== null, '9. Delete без CSRF -> 403');

// Тест 10: Корректный delete -> 303 и запись удалена
$_POST = ['_csrf' => $token];
$res = $router->dispatch('POST', '/books/1/delete');
assertTrue($res->status === 303 && $repository->find(1) === null, '10. Корректный delete -> 303');

echo "\nВсе 12 тестов успешно пройдены!\n";
