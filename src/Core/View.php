<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public function __construct(
        private string $directory,
        private array $site,
        private array $layout = []
    ) {
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');

        $e = static fn (mixed $value): string => htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        $money = static fn (int $value): string => number_format(
            $value / 100,
            $value % 100 === 0 ? 0 : 2,
            ',',
            ' '
        ) . ' ₽';

        $site = $this->site;
        extract($this->layout, EXTR_SKIP);
        extract($data, EXTR_SKIP);

        ob_start();

        try {
            require $this->directory . '/' . $template . '.php';
            $content = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        require $this->directory . '/layout.php';
    }
}
