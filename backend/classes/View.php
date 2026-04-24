<?php
declare(strict_types=1);

namespace App;

final class View
{
    public function __construct(private string $viewsRoot) {}

    public function render(string $template, array $data = [], ?string $layout = 'layouts/admin'): string
    {
        $content = $this->capture($template, $data);
        if ($layout === null) return $content;
        return $this->capture($layout, array_merge($data, ['content' => $content]));
    }

    public function send(string $template, array $data = [], ?string $layout = 'layouts/admin'): void
    {
        Response::html($this->render($template, $data, $layout));
    }

    private function capture(string $template, array $data): string
    {
        $path = $this->viewsRoot . '/' . ltrim($template, '/') . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException('View not found: ' . $template);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        return (string)ob_get_clean();
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
