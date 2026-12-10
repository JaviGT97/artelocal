<?php
require __DIR__ . '/vendor/autoload.php';

$claves = require __DIR__ . '/claves.php';
\Stripe\Stripe::setApiKey($claves['secreta']);

$sesion = \Stripe\Checkout\Session::create([
    'mode' => 'payment',
    'line_items' => [[
        'price_data' => [
            'currency' => 'eur',
            'unit_amount' => 2500,
            'product_data' => ['name' => 'Camiseta ArteLocal — Edición artesana'],
        ],
        'quantity' => 1,
    ]],
    'success_url' => 'http://localhost:8000/exito.php?sesion={CHECKOUT_SESSION_ID}',
    'cancel_url' => 'http://localhost:8000/cancelado.php',
]);

header('Location: ' . $sesion->url);
exit;
