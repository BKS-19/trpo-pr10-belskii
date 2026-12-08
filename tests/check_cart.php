<?php

declare(strict_types=1);

use App\Core\Data;
use App\Repository\ProductRepository;
use App\Service\CartService;

require dirname(__DIR__) . '/src/bootstrap.php';

$root = dirname(__DIR__);
$dataset = $root . '/dataset';
$repository = new ProductRepository($dataset, Data::json($root . '/data/catalog-meta.json'));
$priceById = array_column(Data::json($dataset . '/products.json'), 'price', 'id');
$service = new CartService($repository);

foreach (Data::json($dataset . '/cart_scenarios.json') as $index => $scenario) {
    $cart = [];

    foreach ($scenario['steps'] as $step) {
        [$action, $id, $quantity] = array_pad(explode(':', $step), 3, null);
        $product = $repository->find((int) $id);

        $cart = match ($action) {
            'add' => $service->add($cart, $product),
            'set' => $service->set($cart, $product, (int) $quantity),
            'remove' => $service->remove($cart, $product),
        };
    }

    $expectedTotal = 0;

    foreach ($scenario['expected'] as $id => $quantity) {
        $expectedTotal += (int) round($priceById[$id] * 100) * $quantity;
    }

    $summary = $service->summary($cart);

    if ($cart !== $scenario['expected']
        || $summary['count'] !== array_sum($scenario['expected'])
        || $summary['total'] !== $expectedTotal
    ) {
        throw new RuntimeException('Корзина: сценарий ' . ($index + 1));
    }

    echo implode(', ', $scenario['steps']) . ' — ' . $expectedTotal / 100 . ' ₽' . PHP_EOL;
}
