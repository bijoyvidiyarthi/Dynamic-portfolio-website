<?php
declare(strict_types=1);

namespace App;

use Closure;

/**
 * Minimal routing layer.
 * Supports static segments and `:param` placeholders.
 * Handlers receive the Request object; route params are merged into $request->params.
 */
final class Router
{
    /** @var array<int, array{method:string,pattern:string,regex:string,vars:array<int,string>,handler:callable,middleware:array<int,callable>}> */
    private array $routes = [];

    /** @var array<int, callable> */
    private array $globalMiddleware = [];

    public function use(callable $middleware): void
    {
        $this->globalMiddleware[] = $middleware;
    }

    public function get(string $pattern, callable $handler, array $middleware = []): void
    { $this->add('GET', $pattern, $handler, $middleware); }

    public function post(string $pattern, callable $handler, array $middleware = []): void
    { $this->add('POST', $pattern, $handler, $middleware); }

    public function any(string $pattern, callable $handler, array $middleware = []): void
    { $this->add('ANY', $pattern, $handler, $middleware); }

    private function add(string $method, string $pattern, callable $handler, array $middleware): void
    {
        $clean = '/' . trim($pattern, '/');
        $vars = [];
        $regex = preg_replace_callback('#:([A-Za-z_][A-Za-z0-9_]*)#', function ($m) use (&$vars) {
            $vars[] = $m[1];
            return '([^/]+)';
        }, $clean);
        $regex = '#^' . $regex . '/?$#';
        $this->routes[] = compact('method', 'pattern', 'regex', 'vars', 'handler', 'middleware');
    }

    public function dispatch(Request $request): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== 'ANY' && $route['method'] !== $request->method) continue;
            if (!preg_match($route['regex'], $request->path, $m)) continue;
            array_shift($m);
            foreach ($route['vars'] as $i => $name) {
                $request->params[$name] = urldecode((string)$m[$i]);
            }
            $stack = array_merge($this->globalMiddleware, $route['middleware'], [$route['handler']]);
            $this->runStack($stack, $request);
            return;
        }
        Response::notFound('No route matched ' . $request->path);
    }

    private function runStack(array $stack, Request $request): void
    {
        $i = 0;
        $next = function () use (&$next, &$i, $stack, $request) {
            if ($i >= count($stack)) return;
            $handler = $stack[$i++];
            $handler($request, $next);
        };
        $next();
    }
}
