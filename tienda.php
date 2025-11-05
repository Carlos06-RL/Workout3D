<?php
session_start();
include("conexion.php");

// Inicializar carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Añadir producto al carrito
if (isset($_POST['agregar_carrito'])) {
    $id = (int)$_POST['producto_id'];
    $stmt = $conn->prepare("SELECT id, nombre, precio, imagen_url FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();

    if ($producto) {
        $pid = $producto['id'];
        if (isset($_SESSION['carrito'][$pid])) {
            $_SESSION['carrito'][$pid]['cantidad']++;
        } else {
            $_SESSION['carrito'][$pid] = [
                'id' => $producto['id'], // ✅ Añadido
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'imagen' => $producto['imagen_url'],
                'cantidad' => 1
            ];
        }
    }
    header("Location: tienda.php?msg=producto_agregado");
    exit;
}


// Eliminar producto del carrito
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
    header("Location: tienda.php?msg=producto_eliminado");
    exit;
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: tienda.php?msg=carrito_vaciado");
    exit;
}

// Obtener productos (filtro opcional)
$categoria = $_GET['categoria'] ?? '';
if ($categoria && in_array($categoria, ['Proteína','Creatina','Vitaminas','Accesorios'])) {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE categoria=?");
    $stmt->bind_param("s", $categoria);
    $stmt->execute();
    $productos = $stmt->get_result();
} else {
    $productos = $conn->query("SELECT * FROM productos ORDER BY id DESC");
}

// Mensajes
$msg = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'producto_agregado': $msg = "✅ Producto añadido al carrito."; break;
        case 'producto_eliminado': $msg = "🗑️ Producto eliminado del carrito."; break;
        case 'carrito_vaciado': $msg = "🧹 Carrito vaciado."; break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Tienda - Workout 3D</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Lato:wght@400;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg:#071017;
  --card:#0f1315;
  --accent:#00b4d8;
  --accent-2:#0091c2;
  --text:#f1f5f8;
  --muted:#9aa7b0;
}

/* ======== ESTILO GENERAL ======== */
body {
  font-family:'Lato', Arial, sans-serif;
  background:linear-gradient(135deg,var(--bg),#031216);
  color:var(--text);
  margin:0;
  padding:0;
  min-height:100vh;
}

/* ======== NAVBAR ======== */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:rgba(255,255,255,0.03);
  padding:14px 26px;
  border-bottom:1px solid rgba(255,255,255,0.05);
  box-shadow:0 4px 20px rgba(0,0,0,0.5);
}
.navbar h1 {
  font-family:'Oswald', sans-serif;
  color:var(--accent);
  font-size:1.4rem;
  margin:0;
}
.navbar a {
  font-family:'Lato', sans-serif;
  color:#000;
  text-decoration:none;
  background:linear-gradient(90deg,var(--accent),var(--accent-2));
  padding:9px 15px;
  border-radius:8px;
  font-weight:600;
  transition:0.3s;
}
.navbar a:hover {
  transform:scale(1.07);
}

/* ======== CONTENEDOR ======== */
.container {
  max-width:1200px;
  margin:40px auto;
  padding:0 20px;
}
h2 {
  font-family:'Oswald', sans-serif;
  color:var(--accent);
  text-align:center;
  margin-bottom:20px;
}

/* ======== FILTROS ======== */
.filtros {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:25px;
}
.filtros a {
  font-family:'Lato', sans-serif;
  text-decoration:none;
  color:var(--text);
  border:1px solid rgba(255,255,255,0.1);
  padding:8px 14px;
  border-radius:8px;
  transition:0.3s;
}
.filtros a:hover,
.filtros a.active {
  background:var(--accent);
  color:#000;
}

/* ======== PRODUCTOS ======== */
.productos-grid {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:24px;
}
.producto {
  background:var(--card);
  border-radius:12px;
  overflow:hidden;
  border:1px solid rgba(255,255,255,0.05);
  box-shadow:0 8px 25px rgba(0,0,0,0.6);
  text-align:center;
  transition:transform 0.3s, box-shadow 0.3s;
}
.producto:hover {
  transform:translateY(-6px);
  box-shadow:0 12px 30px rgba(0,180,216,0.3);
}
.producto img {
  width:100%;
  height:200px;
  object-fit:cover;
  background:#111;
}
.producto h3 {
  font-family:'Oswald', sans-serif;
  color:var(--accent);
  margin:10px 0 6px;
}
.producto p {
  font-family:'Roboto', sans-serif;
  color:var(--muted);
  font-size:0.95rem;
  padding:0 10px;
  min-height:55px;
}
.precio {
  font-family:'Lato', sans-serif;
  font-size:1.1rem;
  font-weight:700;
  margin:8px 0;
}

/* ======== BOTÓN COMPRAR ======== */
.btn-comprar {
  font-family:'Lato', sans-serif;
  background:linear-gradient(90deg,var(--accent),var(--accent-2));
  color:#000;
  border:none;
  padding:10px 16px;
  border-radius:8px;
  font-weight:700;
  cursor:pointer;
  margin-bottom:14px;
  transition:transform 0.3s;
}
.btn-comprar:hover {
  transform:scale(1.05);
}

/* ======== CARRITO ======== */
.carrito {
  background:rgba(255,255,255,0.05);
  border-radius:12px;
  padding:18px;
  margin-top:40px;
  box-shadow:0 8px 20px rgba(0,0,0,0.5);
}
.carrito h3 {
  font-family:'Oswald', sans-serif;
  color:var(--accent);
  margin-top:0;
}
.carrito-item {
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:8px 0;
  border-bottom:1px solid rgba(255,255,255,0.1);
}
.carrito-item img {
  width:60px;
  height:60px;
  border-radius:8px;
  object-fit:cover;
}
.carrito-total {
  font-family:'Lato', sans-serif;
  text-align:right;
  margin-top:10px;
  font-weight:bold;
  color:var(--accent);
}
.carrito a {
  font-family:'Lato', sans-serif;
  text-decoration:none;
  color:var(--text);
  margin-right:10px;
  font-size:0.9rem;
}

/* ======== FOOTER ======== */
footer {
  font-family:'Lato', sans-serif;
  text-align:center;
  color:var(--muted);
  padding:20px;
  font-size:0.9rem;
  margin-top:40px;
}

/* ======== TOAST ======== */
.toast {
  font-family:'Lato', sans-serif;
  position:fixed;
  top:20px;
  right:20px;
  background:linear-gradient(90deg,var(--accent),var(--accent-2));
  color:#000;
  padding:10px 14px;
  border-radius:8px;
  font-weight:700;
  box-shadow:0 4px 20px rgba(0,0,0,0.5);
  animation:fadeOut 4s forwards;
  z-index:2000;
}
@keyframes fadeOut {
  0%{opacity:1;}
  80%{opacity:1;}
  100%{opacity:0;}
}

/* ======== MENSAJE DE ÉXITO ======== */
.mensaje-exito {
  font-family:'Lato', sans-serif;
  background: linear-gradient(90deg, #00b4d8, #1CAAD9);
  color: #021018;
  padding: 14px 20px;
  border-radius: 10px;
  margin: 20px auto;
  max-width: 600px;
  font-weight: 700;
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

/* ======== RESPONSIVO ======== */
@media (max-width: 768px) {
  .navbar { flex-direction:column; gap:10px; }
  .productos-grid { grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); }
}
</style>
</head>
<body>

<div class="navbar">
  <h1>🛒 Tienda Workout 3D</h1>
  <a href="index.php">⬅️ Volver al inicio</a>
</div>

<?php if (isset($_SESSION['mensaje_compra'])): ?>
  <div class="mensaje-exito">
      <?php 
        echo $_SESSION['mensaje_compra']; 
        unset($_SESSION['mensaje_compra']); 
      ?>
  </div>
<?php endif; ?>


<div class="container">
  <h2>Suplementos y accesorios</h2>

  <!-- Filtros -->
  <div class="filtros">
    <?php
    $cats = ['Proteína','Creatina','Vitaminas','Accesorios'];
    foreach($cats as $cat){
        $active = ($categoria === $cat) ? 'active' : '';
        echo "<a href='?categoria=$cat' class='$active'>$cat</a>";
    }
    echo "<a href='tienda.php' class='".($categoria===''?'active':'')."'>Todos</a>";
    ?>
  </div>

  <!-- Productos -->
  <div class="productos-grid">
    <?php while($p = $productos->fetch_assoc()): ?>
      <div class="producto">
        <img src="<?php echo htmlspecialchars($p['imagen_url']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
        <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
        <p><?php echo htmlspecialchars($p['descripcion']); ?></p>
        <div class="precio">€<?php echo number_format($p['precio'],2); ?></div>
        <form method="post">
          <input type="hidden" name="producto_id" value="<?php echo $p['id']; ?>">
          <button type="submit" name="agregar_carrito" class="btn-comprar">Agregar al carrito 🛍️</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Carrito -->
  <div class="carrito">
    <h3>🧾 Tu carrito</h3>
    <?php if(!empty($_SESSION['carrito'])): ?>
      <?php $total = 0; ?>
      <?php foreach($_SESSION['carrito'] as $id => $item): ?>
        <div class="carrito-item">
          <img src="<?php echo htmlspecialchars($item['imagen']); ?>" alt="">
          <div><?php echo htmlspecialchars($item['nombre']); ?> x<?php echo $item['cantidad']; ?></div>
          <div>€<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></div>
          <a href="?eliminar=<?php echo $id; ?>">❌</a>
        </div>
        <?php $total += $item['precio'] * $item['cantidad']; ?>
      <?php endforeach; ?>
      <div class="carrito-total">Total: €<?php echo number_format($total,2); ?></div>
      <div style="text-align:right;margin-top:10px;">
        <a href="?vaciar=1">🧹 Vaciar carrito</a>
        <a href="procesar_compra.php" style="color:var(--accent);font-weight:700;">Confirmar pedido ➜</a>
      </div>
    <?php else: ?>
      <p style="color:var(--muted);">Tu carrito está vacío.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Mis compras -->
<div class="compras">
  <div class="container">
    <a href="mis_compras.php" style="text-decoration:none;color:var(--accent);font-weight:700;">Ver historial de compras ➜</a>
  </div>
</div>

<footer>© <?php echo date('Y'); ?> Salud y Músculos 3D — Todos los derechos reservados.</footer>

<?php if($msg): ?>
<div class="toast"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

</body>
</html>