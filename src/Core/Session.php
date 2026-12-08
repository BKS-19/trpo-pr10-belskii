<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    public function cart(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public function replaceCart(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    public function setFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    public function pullFlash(): ?string
    {
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $message;
    }

    public function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public function validToken(mixed $value): bool
    {
        return is_string($value) && hash_equals($this->token(), $value);
    }

    public function rememberOrder(string $id): void
    {
        $_SESSION['last_order_id'] = $id;
    }

    public function lastOrder(): ?string
    {
        return $_SESSION['last_order_id'] ?? null;
    }
}
