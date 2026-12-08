<h1>Заказ принят</h1>
<section class="panel">
    <p>Номер заказа: <strong><?= $e($order['id']) ?></strong></p>
    <p>Доставка: <?= $e($order['delivery']) ?></p>
    <p class="total">Итого: <?= $e($money($order['total'])) ?></p>
    <a class="button" href="/catalog">В каталог</a>
</section>
