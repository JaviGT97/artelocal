<?php
require __DIR__ . '/vendor/autoload.php';

$claves = require __DIR__ . '/claves.php';
\Stripe\Stripe::setApiKey($claves['secreta']);

$contenido = file_get_contents('php://input');
$firma = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {
    $evento = \Stripe\Webhook::constructEvent($contenido, $firma, $claves['secreto_webhook']);
} catch (\Exception $error) {
    http_response_code(400);
    exit;
}

if ($evento->type === 'checkout.session.completed') {
    $sesion = $evento->data->object;
    $linea = date('Y-m-d H:i:s') . ' | ' . $sesion->id . ' | ' . ($sesion->amount_total / 100) . ' EUR | ' . $sesion->customer_details->email . PHP_EOL;
    file_put_contents(__DIR__ . '/pedidos.log', $linea, FILE_APPEND);
}

http_response_code(200);
