<?php
session_start();
include("conexion.php");

// Si no hay sesión activa, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php?msg=login_requerido");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener todas las compras del usuario
$sql = "
    SELECT c.id AS compra_id, c.fecha_compra, c.total, c.direccion_envio,
           d.producto_id, d.cantidad, d.precio_unitario, d.subtotal,
           p.nombre AS producto_nombre, p.imagen_url
    FROM compras c
    JOIN compra_detalles d ON c.id = d.compra_id
    JOIN productos p ON d.producto_id = p.id
    WHERE c.usuario_id = ?
    ORDER BY c.fecha_compra DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

// Agrupar compras por ID
$compras = [];
while ($fila = $resultado->fetch_assoc()) {
    $compras[$fila['compra_id']]['info'] = [
        'fecha_compra' => $fila['fecha_compra'],
        'total' => $fila['total'],
        'direccion_envio' => $fila['direccion_envio']
    ];
    $compras[$fila['compra_id']]['detalles'][] = $fila;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Compras - Salud y Músculos 3D</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Lato:wght@400;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
:root {
  --bg: #071017;
  --panel: #0f1416;
  --card: #0f1315;
  --accent: #00b4d8;
  --accent-2: #1CAAD9;
  --muted: #9aa7b0;
  --white: #f1f5f8;
  --success: #2ec286;
  --danger: #e06a6a;
}

/* ======== ESTILO GENERAL ======== */
body {
  font-family: 'Lato', Arial, sans-serif;
  background: linear-gradient(135deg, var(--bg), #031216);
  color: var(--white);
  margin: 0;
  padding: 20px;
}

/* ======== CONTENEDOR ======== */
.container {
  max-width: 1000px;
  margin: 0 auto;
}

/* ======== ENCABEZADOS ======== */
h1 {
  font-family: 'Oswald', sans-serif;
  text-align: center;
  color: var(--accent);
  margin-bottom: 30px;
}
.compra h2 {
  font-family: 'Oswald', sans-serif;
  margin: 0 0 10px 0;
  color: var(--accent-2);
}

/* ======== TARJETAS DE COMPRA ======== */
.compra {
  background: var(--card);
  border: 1px solid rgba(255,255,255,0.05);
  border-radius: 14px;
  padding: 20px;
  margin-bottom: 25px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.5);
}

/* ======== TEXTOS ======== */
small {
  font-family: 'Lato', sans-serif;
  color: var(--muted);
}
p {
  font-family: 'Roboto', sans-serif;
  color: var(--muted);
  line-height: 1.6;
}

/* ======== PRODUCTOS ======== */
.productos {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  margin-top: 10px;
}
.producto {
  background: rgba(255,255,255,0.03);
  border-radius: 10px;
  padding: 12px;
  flex: 1 1 230px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}
.producto:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,180,216,0.3);
}
.producto img {
  width: 100%;
  max-width: 200px;
  border-radius: 10px;
  margin-bottom: 8px;
}
.producto h3 {
  font-family: 'Oswald', sans-serif;
  margin: 5px 0;
  font-size: 1rem;
  color: var(--white);
}
.producto p {
  font-family: 'Roboto', sans-serif;
  font-size: 0.9rem;
  color: var(--muted);
  margin: 2px 0;
}

/* ======== TOTAL ======== */
.total {
  font-family: 'Lato', sans-serif;
  text-align: right;
  margin-top: 15px;
  font-weight: bold;
  font-size: 1.1rem;
  color: var(--success);
}

/* ======== BOTÓN VOLVER ======== */
.btn-volver {
  font-family: 'Lato', sans-serif;
  display: inline-block;
  margin-top: 20px;
  padding: 10px 16px;
  background: var(--accent);
  color: #000;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s, transform 0.3s;
}
.btn-volver:hover {
  background: var(--accent-2);
  transform: scale(1.05);
}
</style>

</head>
<body>
<div class="container">
  <h1>🛍️ Mis Compras</h1>

  <?php if (empty($compras)): ?>
    <p style="text-align:center; color:var(--muted);">No has realizado ninguna compra todavía.</p>
  <?php else: ?>
    <?php foreach ($compras as $id => $compra): ?>
      <div class="compra">
        <h2>Compra #<?= $id ?></h2>
        <small>📅 <?= $compra['info']['fecha_compra'] ?> | 🚚 Enviado a: <?= htmlspecialchars($compra['info']['direccion_envio']) ?></small>

        <div class="productos">
          <?php foreach ($compra['detalles'] as $p): ?>
            <div class="producto">
              <img src="<?= htmlspecialchars($p['imagen_url']) ?>" alt="<?= htmlspecialchars($p['producto_nombre']) ?>">
              <h3><?= htmlspecialchars($p['producto_nombre']) ?></h3>
              <p>Cantidad: <?= $p['cantidad'] ?></p>
              <p>Precio: <?= number_format($p['precio_unitario'], 2) ?> €</p>
              <p>Subtotal: <?= number_format($p['subtotal'], 2) ?> €</p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="total">Total: <?= number_format($compra['info']['total'], 2) ?> €</div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <div style="text-align:center;">
    <a href="tienda.php" class="btn-volver">← Volver a la Tienda</a>
  </div>
</div>
</body>
</html>