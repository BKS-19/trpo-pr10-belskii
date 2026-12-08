<?php

declare(strict_types=1);

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Data;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Repository\ProductRepository;
use App\Service\CartService;

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }

    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';

    if (is_file($path)) {
        require $path;
    }
});

$root = dirname(__DIR__);
$dataset = $root . '/dataset';
session_start();
$session = new Session();
$products = new ProductRepository($dataset, Data::json($root . '/data/catalog-meta.json'));
$cart = new CartService($products);
$view = new View($root . '/views', Data::json($dataset . '/pages.json'), [
    'cartCount' => $cart->summary($session->cart())['count'],
]);
$home = new HomeController($view, $dataset . '/assets/shop-logo.svg');
$errors = new ErrorController($view);
$catalog = new CatalogController($view, $products, $errors);
$basket = new CartController($view, $session, $products, $cart, $errors);
$controllers = [
    'HomeController' => $home,
    'CatalogController' => $catalog,
    'ErrorController' => $errors,
];

$router = new Router($errors->notFound(...));

foreach (Data::csv($dataset . '/routes.csv') as $route) {
    $router->add($route['method'], $route['path'], [$controllers[$route['controller']], $route['action']]);
}

$router->add('GET', '/product/{id}', $catalog->show(...));
$router->add('GET', '/shop-logo', $home->logo(...));

$router->add('GET', '/cart', $basket->index(...));
$router->add('POST', '/cart/add', $basket->add(...));
$router->add('POST', '/cart/update', $basket->update(...));
$router->add('POST', '/cart/remove', $basket->remove(...));

return $router;
