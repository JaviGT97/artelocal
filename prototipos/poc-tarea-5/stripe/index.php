<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>ArteLocal — Prueba de Stripe</title>
<style>
body { font-family: Arial, sans-serif; max-width: 560px; margin: 60px auto; padding: 0 20px; }
.tarjeta { border: 1px solid #ddd; border-radius: 12px; padding: 24px; }
.precio { font-size: 28px; font-weight: bold; }
button { background: #635bff; color: #fff; border: 0; border-radius: 8px; padding: 12px 24px; font-size: 16px; cursor: pointer; }
.aviso { background: #fff8e1; border: 1px solid #ffe082; border-radius: 8px; padding: 12px; margin-top: 20px; font-size: 14px; }
</style>
</head>
<body>
<div class="tarjeta">
<h1>Camiseta ArteLocal</h1>
<p>Edición artesana, algodón orgánico, serigrafía local.</p>
<p class="precio">25,00 €</p>
<form action="crear-sesion.php" method="post">
<button type="submit">Comprar con Stripe</button>
</form>
<div class="aviso">
<strong>Modo de pruebas de Stripe.</strong> No se cobra dinero real.
Usa la tarjeta de prueba <strong>4242 4242 4242 4242</strong>, cualquier fecha futura y cualquier CVC.
</div>
</div>
</body>
</html>
