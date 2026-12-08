<?php

declare(strict_types=1);

use App\Core\Data;
use App\Validation\OrderValidator;

require dirname(__DIR__) . '/src/bootstrap.php';

$dataset = dirname(__DIR__) . '/dataset';
$methods = array_column(Data::json($dataset . '/delivery_methods.json'), null, 'id');
$cases = Data::json($dataset . '/order_cases.json');
$cases[] = [
    'case' => 'unknown_delivery',
    'input' => ['name' => 'Иван', 'email' => 'ivan@example.test', 'delivery' => 'mail'],
    'valid' => false,
];
$cases[] = [
    'case' => 'courier_without_address',
    'input' => ['name' => 'Иван', 'email' => 'ivan@example.test', 'delivery' => 'courier'],
    'valid' => false,
];
$validator = new OrderValidator();

foreach ($cases as $case) {
    $errors = $validator->errors($validator->values($case['input']), $methods);

    if (($errors === []) !== $case['valid']) {
        throw new RuntimeException('Заказ: ' . $case['case']);
    }

    echo $case['case'] . ': ' . ($errors === [] ? 'принят' : 'ошибки в полях') . PHP_EOL;
}
