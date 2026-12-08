<h1>Оформление заказа</h1>
<?php if ($summary['items'] === []): ?>
    <p>Добавьте хотя бы один товар, чтобы оформить заказ.</p>
    <a class="button" href="/catalog">Открыть каталог</a>
<?php else: ?>
    <form class="panel order-form" action="/checkout" method="post">
        <input type="hidden" name="_token" value="<?= $e($csrf) ?>">
        <?php if (isset($errors['form'])): ?>
            <p class="notice error" role="alert"><?= $e($errors['form']) ?></p>
        <?php endif; ?>
        <label>Имя
            <input name="name" value="<?= $e($values['name']) ?>" autocomplete="name" maxlength="80"
                   aria-describedby="name-error" <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?> required>
        </label>
        <span class="field-error" id="name-error"><?= $e($errors['name'] ?? '') ?></span>
        <label>Email
            <input name="email" type="email" value="<?= $e($values['email']) ?>" autocomplete="email" maxlength="254"
                   aria-describedby="email-error" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?> required>
        </label>
        <span class="field-error" id="email-error"><?= $e($errors['email'] ?? '') ?></span>
        <label>Доставка
            <select name="delivery" aria-describedby="delivery-error"
                    <?= isset($errors['delivery']) ? 'aria-invalid="true"' : '' ?> required>
                <option value="">Выберите способ</option>
                <?php foreach ($methods as $method): ?>
                    <option value="<?= $e($method['id']) ?>" <?= $values['delivery'] === $method['id'] ? 'selected' : '' ?>>
                        <?= $e($method['title']) ?> — <?= $e($money($method['price'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <span class="field-error" id="delivery-error"><?= $e($errors['delivery'] ?? '') ?></span>
        <p class="muted">Пункт самовывоза: <?= $e($pickupPoint) ?>.</p>
        <label>Адрес для курьера
            <input name="address" value="<?= $e($values['address']) ?>" autocomplete="street-address" maxlength="200"
                   aria-describedby="address-error" <?= isset($errors['address']) ? 'aria-invalid="true"' : '' ?>>
        </label>
        <span class="field-error" id="address-error"><?= $e($errors['address'] ?? '') ?></span>
        <p class="total">Товары: <?= $e($money($summary['total'])) ?></p>
        <button class="button" type="submit">Подтвердить заказ</button>
    </form>
<?php endif; ?>
