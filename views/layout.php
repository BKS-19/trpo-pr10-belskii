<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($title) ?> · <?= $e($site['store_name']) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="/">
            <img src="/shop-logo" alt="" width="42" height="42">
            <span><?= $e($site['store_name']) ?></span>
        </a>
        <nav aria-label="Основная навигация">
            <a href="/catalog">Каталог</a>
            <a href="/about">О магазине</a>
            <a href="/cart">Корзина (<?= $e($cartCount) ?>)</a>
        </nav>
    </div>
</header>
<main class="wrap">
    <?= $content ?>
</main>
<footer class="wrap site-footer"><?= $e($site['store_name']) ?></footer>
</body>
</html>
