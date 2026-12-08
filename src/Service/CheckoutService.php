<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Order;
use App\Repository\OrderRepository;
use App\Validation\OrderValidator;

final class CheckoutService
{
    public function __construct(private OrderRepository $orders)
    {
    }

    public function place(array $values, array $method, array $summary): Order
    {
        $contact = ['name' => $values['name'], 'email' => $values['email']];
        $address = $method['id'] === 'pickup' ? OrderValidator::PICKUP_POINT : $values['address'];
        $delivery = $method + ['address' => $address];
        $items = [];

        foreach ($summary['items'] as $item) {
            $product = $item['product'];
            $items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $item['subtotal'],
            ];
        }

        $order = new Order(
            strtoupper(bin2hex(random_bytes(6))),
            $contact,
            $delivery,
            $items,
            $summary['total'] + $method['price']
        );
        $this->orders->save($order);

        return $order;
    }

    public function confirmation(string $id): ?array
    {
        $order = $this->orders->find($id);

        if ($order === null) {
            return null;
        }

        return [
            'id' => $order['id'],
            'total' => $order['total'],
            'delivery' => $order['delivery']['title'],
        ];
    }
}
