<?php
require __DIR__ . '/vendor/autoload.php';

$claves = require __DIR__ . '/claves.php';
\Stripe\Stripe::setApiKey($claves['secreta']);

$identificadorSesion = $_GET['sesion'] ?? '';
$sesion = \Stripe\Checkout\Session::retrieve($identificadorSesion);
$estadoPago = $sesion->payment_status;
$importe = number_format($sesion->amount_total / 100, 2, ',', '.');
$correoCliente = $sesion->customer_details->email ?? '';
$medicionGa = $claves['medicion_ga'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>ArteLocal — Pago completado</title>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($medicionGa); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?php echo htmlspecialchars($medicionGa); ?>');
gtag('event', 'purchase', {
    transaction_id: '<?php echo htmlspecialchars($sesion->id); ?>',
    value: <?php echo $sesion->amount_total / 100; ?>,
    currency: 'EUR',
    items: [{ item_name: 'Camiseta ArteLocal — Edición artesana', price: 25, quantity: 1 }]
});
</script>
<style>
body { font-family: Arial, sans-serif; max-width: 560px; margin: 60px auto; padding: 0 20px; }
.caja { border: 1px solid #ddd; border-radius: 12px; padding: 24px; }
</style>
</head>
<body>
<div class="caja">
<h1>Pago completado</h1>
<p><strong>Estado del pago:</strong> <?php echo htmlspecialchars($estadoPago); ?></p>
<p><strong>Importe:</strong> <?php echo $importe; ?> €</p>
<p><strong>Correo:</strong> <?php echo htmlspecialchars($correoCliente); ?></p>
<p><strong>Identificador de sesión:</strong> <?php echo htmlspecialchars($sesion->id); ?></p>
<p>El evento de compra se ha enviado a Google Analytics con el identificador de la sesión de Stripe, así que GA4 y Stripe cuadran.</p>
<p><a href="index.php">Volver a la tienda</a></p>
</div>
</body>
</html>
