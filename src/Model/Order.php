<?php

declare(strict_types=1);

namespace App\Model;

final class Order
{
    public function __construct(
        public readonly string $id,
        public readonly array $contact,
        public readonly array $delivery,
        public readonly array $items,
        public readonly int $total
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'contact' => $this->contact,
            'delivery' => $this->delivery,
            'items' => $this->items,
            'total' => $this->total,
        ];
    }
}
