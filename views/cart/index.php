<h1>Корзина</h1>
<?php if ($flash !== null): ?>
    <p class="notice" role="status"><?= $e($flash) ?></p>
<?php endif; ?>
<?php if ($error !== null): ?>
    <p class="notice error" role="alert"><?= $e($error) ?></p>
<?php endif; ?>
<?php if ($items === []): ?>
    <p>Корзина пуста.</p>
    <a class="button" href="/catalog">Открыть каталог</a>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Товар</th>
                    <th scope="col">Цена</th>
                    <th scope="col">Количество</th>
                    <th scope="col">Сумма</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <th scope="row"><a href="/product/<?= $e($item['product']->id) ?>"><?= $e($item['product']->name) ?></a></th>
                        <td><?= $e($money($item['product']->price)) ?></td>
                        <td>
                            <form class="row-form" action="/cart/update" method="post">
                                <input type="hidden" name="_token" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="product_id" value="<?= $e($item['product']->id) ?>">
                                <input type="number" name="quantity" min="1" max="999" step="1" value="<?= $e($item['quantity']) ?>"
                                       aria-label="Количество: <?= $e($item['product']->name) ?>" required>
                                <button class="button" type="submit">Сохранить</button>
                            </form>
                        </td>
                        <td><?= $e($money($item['subtotal'])) ?></td>
                        <td>
                            <form action="/cart/remove" method="post">
                                <input type="hidden" name="_token" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="product_id" value="<?= $e($item['product']->id) ?>">
                                <button class="button secondary" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="total">Итого: <?= $e($money($total)) ?></p>
    <a class="button" href="/checkout">Оформить заказ</a>
<?php endif; ?>
