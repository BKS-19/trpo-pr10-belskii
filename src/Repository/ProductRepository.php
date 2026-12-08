<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Data;
use App\Model\Category;
use App\Model\Product;

final class ProductRepository
{
    private array $categories = [];
    private array $products = [];

    public function __construct(string $dataset, array $categoryByProduct = [])
    {
        foreach (Data::json($dataset . '/categories.json') as $row) {
            $this->categories[$row['id']] = new Category($row['id'], $row['name']);
        }

        foreach (Data::json($dataset . '/products.json') as $row) {
            $categoryId = $row['category_id'] ?? $categoryByProduct[$row['id']] ?? 0;
            $this->products[$row['id']] = new Product(
                $row['id'],
                $row['name'],
                (int) round($row['price'] * 100),
                $this->categories[$categoryId] ?? null,
                $row['stock'] ?? null
            );
        }
    }

    public function categories(): array
    {
        return array_values($this->categories);
    }

    public function find(int $id): ?Product
    {
        return $this->products[$id] ?? null;
    }

    public function search(string $category, string $sort): array
    {
        $products = array_values(array_filter(
            $this->products,
            static fn (Product $product): bool =>
                $category === '' || (string) $product->category?->id === $category
        ));

        usort($products, static function (Product $first, Product $second) use ($sort): int {
            if ($sort === 'price' && $first->price !== $second->price) {
                return $first->price <=> $second->price;
            }

            return strnatcasecmp($first->name, $second->name);
        });

        return $products;
    }
}
