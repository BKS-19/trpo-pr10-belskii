<?php

declare(strict_types=1);

namespace App\Validation;

final class OrderValidator
{
    public const PICKUP_POINT = 'Стойка выдачи учебного магазина';

    public function values(array $input): array
    {
        $values = [];

        foreach (['name', 'email', 'delivery', 'address'] as $field) {
            $value = $input[$field] ?? '';
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        return $values;
    }

    public function errors(array $values, array $methods): array
    {
        $errors = [];

        if (preg_match('/\A.{1,80}\z/us', $values['name']) !== 1) {
            $errors['name'] = 'Введите имя длиной до 80 символов.';
        }

        if (strlen($values['email']) > 254 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный email.';
        }

        if (!isset($methods[$values['delivery']])) {
            $errors['delivery'] = 'Выберите способ доставки из списка.';
        } elseif ($values['delivery'] !== 'pickup'
            && preg_match('/\A.{1,200}\z/us', $values['address']) !== 1
        ) {
            $errors['address'] = 'Введите адрес доставки длиной до 200 символов.';
        }

        return $errors;
    }
}
