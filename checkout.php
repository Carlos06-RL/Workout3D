<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php?msg=login_requerido");
    exit;
}

// Si el carrito está vacío, redirigir
if (empty($_SESSION['carrito'])) {
    header("Location: tienda.php?msg=carrito_vacio");
    exit;
}

$carrito = $_SESSION['carrito'];
$total = 0;

// Calcular total sumando precio*cantidad
foreach ($carrito as $producto) {
    $total += $producto['precio'] * $producto['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Finalizar compra</title>
<style>
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background: linear-gradient(135deg, #071017, #031216);
  color: #fff;
  margin: 0;
  padding: 20px;
  text-align: center;
}
.checkout-container {
  max-width: 700px;
  margin: 30px auto;
  background: #0f1315;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.6);
  text-align: left;
}
.producto {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
  background: rgba(255,255,255,0.03);
  border-radius: 10px;
  padding: 10px;
}
.producto img {
  width: 80px;
  height: 80px;
  border-radius: 10px;
  object-fit: cover;
  margin-right: 15px;
}
.formulario label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
.formulario input, .formulario textarea, .formulario select {
  width: 100%;
  padding: 8px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.05);
  color: #fff;
}
.btn {
  background: #00b4d8;
  color: #000;
  font-weight: bold;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 15px;
  display: block;
  width: 100%;
  transition: 0.3s;
}
.btn:hover {
  background: #1CAAD9;
}
.total {
  margin-top: 20px;
  font-size: 1.2rem;
  font-weight: bold;
  color: #00b4d8;
}
</style>
</head>
<body>

<h2>🛒 Finalizar compra</h2>

<div class="checkout-container">

  <h3>Productos en tu carrito</h3>
  <?php foreach ($carrito as $producto): ?>
    <div class="producto">
      <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
      <div>
        <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong><br>
        Cantidad: <?php echo htmlspecialchars($producto['cantidad']); ?><br>
        Precio: <?php echo htmlspecialchars($producto['precio']); ?> €
      </div>
    </div>
  <?php endforeach; ?>

  <p class="total">Total a pagar: <?php echo number_format($total, 2); ?> €</p>

  <form class="formulario" action="procesar_compra.php" method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Apellidos:</label>
    <input type="text" name="apellidos" required>

    <label>Teléfono:</label>
    <input type="tel" name="telefono" pattern="[0-9]{9,15}" required>

    <label>Dirección:</label>
    <textarea name="direccion" required></textarea>

    <label>País:</label>
    <input type="text" name="pais" required>

    <label>Provincia:</label>
    <input type="text" name="provincia" required>

    <label>Código postal:</label>
    <input type="text" name="codigo_postal" pattern="[0-9]{4,10}" required>

    <button type="submit" class="btn">Finalizar compra</button>
  </form>
</div>

</body>
</html>