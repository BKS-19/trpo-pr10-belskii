<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Data;
use App\Model\Order;
use RuntimeException;

final class OrderRepository
{
    public function __construct(private string $directory, private string $seedPath)
    {
    }

    public function save(Order $order): void
    {
        $lock = @fopen($this->directory . '/orders.lock', 'c');

        if ($lock === false) {
            throw new RuntimeException('Не удалось открыть хранилище заказов.');
        }

        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Не удалось заблокировать хранилище заказов.');
            }

            $orders = $this->all();
            $orders[] = $order->toArray();
            $contents = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $temporary = @tempnam($this->directory, 'order-');

            if ($temporary === false) {
                throw new RuntimeException('Не удалось создать временный файл.');
            }

            try {
                if (@file_put_contents($temporary, $contents . PHP_EOL) !== strlen($contents . PHP_EOL)
                    || !@rename($temporary, $this->directory . '/orders.json')
                ) {
                    throw new RuntimeException('Не удалось сохранить заказ.');
                }
            } finally {
                if (is_file($temporary)) {
                    @unlink($temporary);
                }
            }
        } finally {
            fclose($lock);
        }
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $order) {
            if ($order['id'] === $id) {
                return $order;
            }
        }

        return null;
    }

    private function all(): array
    {
        $path = $this->directory . '/orders.json';

        return Data::json(is_file($path) ? $path : $this->seedPath);
    }
}
