<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    private string $viewPath;

    public function __construct(?string $viewPath = null)
    {
        $this->viewPath = $viewPath ?? base_path('resources/views');
    }

    public function render(string $view, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $content = $this->partial($view, $data);

        if ($layout === null) {
            return $content;
        }

        return $this->partial($layout, array_merge($data, ['content' => $content]));
    }

    public function partial(string $view, array $data = []): string
    {
        $file = $this->viewPath . DIRECTORY_SEPARATOR . str_replace('.', DIRECTORY_SEPARATOR, $view) . '.php';

        if (!is_file($file)) {
            throw new RuntimeException("Vue introuvable : {$view}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
