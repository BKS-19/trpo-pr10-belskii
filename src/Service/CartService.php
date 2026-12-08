<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Product;
use App\Repository\ProductRepository;
use InvalidArgumentException;

final class CartService
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function add(array $cart, Product $product): array
    {
        return $this->set($cart, $product, ($cart[$product->id] ?? 0) + 1);
    }

    public function set(array $cart, Product $product, int $quantity): array
    {
        if ($quantity < 1 || $quantity > 999) {
            throw new InvalidArgumentException('Количество должно быть целым числом от 1 до 999.');
        }

        $cart[$product->id] = $quantity;

        return $cart;
    }

    public function remove(array $cart, Product $product): array
    {
        unset($cart[$product->id]);

        return $cart;
    }

    public function summary(array $cart): array
    {
        $items = [];
        $count = 0;
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = $this->products->find((int) $id);

            if ($product === null) {
                continue;
            }

            $subtotal = $product->price * $quantity;
            $items[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
            $count += $quantity;
            $total += $subtotal;
        }

        return ['items' => $items, 'count' => $count, 'total' => $total];
    }
}
