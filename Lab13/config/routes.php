<?php
declare(strict_types=1);

$router->add('GET', '/books', fn () => $controller->index($_GET));
$router->add('GET', '/books/create', fn () => $controller->create());
$router->add('POST', '/books', fn () => $controller->store($_POST));
$router->add('GET', '/books/{id}', fn (string $id) => $controller->show($id));
$router->add('GET', '/books/{id}/edit', fn (string $id) => $controller->edit($id));
$router->add('POST', '/books/{id}/edit', fn (string $id) => $controller->update($id, $_POST));
$router->add('POST', '/books/{id}/delete', fn (string $id) => $controller->destroy($id, $_POST));
