<p><a href="/catalog">Вернуться в каталог</a></p>
<h1><?= $e($product->name) ?></h1>
<article class="panel">
    <?php if ($product->category !== null): ?>
        <p>Категория: <a href="/catalog?category=<?= $e($product->category->id) ?>"><?= $e($product->category->name) ?></a></p>
    <?php endif; ?>
    <p class="price"><?= $e($money($product->price)) ?></p>
    <?php if ($product->stock !== null): ?>
        <p><?= $product->stock > 0 ? 'В наличии: ' . $e($product->stock) : 'Нет в наличии' ?></p>
    <?php endif; ?>
    <form class="add-form" action="/cart/add" method="post">
        <input type="hidden" name="_token" value="<?= $e($csrf) ?>">
        <input type="hidden" name="product_id" value="<?= $e($product->id) ?>">
        <button class="button" type="submit">В корзину</button>
    </form>
</article>
