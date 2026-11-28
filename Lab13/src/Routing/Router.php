<?php
declare(strict_types=1);

namespace App\Routing;

use App\Http\Response;
use Closure;

final class Router
{
    /** @var list<Route> */
    private array $routes = [];

    public function add(string $method, string $pattern, Closure $handler): void
    {
        $this->routes[] = new Route(strtoupper($method), $pattern, $handler);
    }

    public function dispatch(string $method, string $path): Response
    {
        $method = strtoupper($method);
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            $params = $route->matchPath($path);
            if ($params !== null) {
                if ($route->method === $method) {
                    return ($route->handler)(...$params);
                }
                $allowedMethods[] = $route->method;
            }
        }

        if ($allowedMethods !== []) {
            $allowHeader = implode(', ', array_unique($allowedMethods));
            return Response::html('Метод не разрешён', 405, ['Allow' => $allowHeader]);
        }

        return Response::html('Страница не найдена', 404);
    }
}
