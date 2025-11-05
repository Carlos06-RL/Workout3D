<?php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
  header("Location: index.php?msg=login_requerido");
  exit;
}

// Verificar carrito
if (empty($_SESSION['carrito'])) {
  header("Location: tienda.php?msg=carrito_vacio");
  exit;
}

// Inicializar variable de confirmación
$compra_realizada = false;

// Si el formulario final se envía
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['finalizar_compra'])) {
  $usuario_id = $_SESSION['usuario_id'];
  $nombre = trim($_POST['nombre']);
  $apellidos = trim($_POST['apellidos']);
  $telefono = trim($_POST['telefono']);
  $direccion = trim($_POST['direccion']);
  $pais = trim($_POST['pais']);
  $provincia = trim($_POST['provincia']);
  $codigo_postal = trim($_POST['codigo_postal']);
  $tipo_entrega = trim($_POST['tipo_entrega']);
  $metodo_pago = trim($_POST['metodo_pago']);

  if (
    empty($nombre) || empty($apellidos) || empty($telefono) ||
    empty($direccion) || empty($pais) || empty($provincia) ||
    empty($codigo_postal) || empty($tipo_entrega) || empty($metodo_pago)
  ) {
    $error = "⚠️ Por favor, completa todos los campos antes de continuar.";
  } else {
    // Calcular total
    $total = 0;
    foreach ($_SESSION['carrito'] as $producto) {
      $total += $producto['precio'] * $producto['cantidad'];
    }

    // Insertar compra principal
    $sql = "INSERT INTO compras 
      (usuario_id, nombre, apellidos, telefono, direccion_envio, pais, provincia, codigo_postal, tipo_entrega, metodo_pago, total, fecha_compra)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssssssd", $usuario_id, $nombre, $apellidos, $telefono, $direccion, $pais, $provincia, $codigo_postal, $tipo_entrega, $metodo_pago, $total);
    $stmt->execute();
    $compra_id = $conn->insert_id;

    // Insertar detalles
    $sqlDetalle = "INSERT INTO compra_detalles (compra_id, producto_id, cantidad, precio_unitario, subtotal)
                   VALUES (?, ?, ?, ?, ?)";
    $stmtDetalle = $conn->prepare($sqlDetalle);
    foreach ($_SESSION['carrito'] as $id => $producto) {
      $subtotal = $producto['precio'] * $producto['cantidad'];
      $stmtDetalle->bind_param("iiidd", $compra_id, $id, $producto['cantidad'], $producto['precio'], $subtotal);
      $stmtDetalle->execute();
    }

    // Vaciar carrito
    unset($_SESSION['carrito']);
    $compra_realizada = true;
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Finalizar compra</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg,#071017,#0f1416);
  margin: 0; padding: 0;
  color: #f1f5f8;
}
.container {
  width: 90%; max-width: 900px;
  margin: 40px auto;
  background: #0f1315;
  padding: 35px;
  border-radius: 16px;
  box-shadow: 0 4px 30px rgba(0,0,0,0.5);
}
h2 {
  text-align: center;
  color: #00b4d8;
  margin-bottom: 25px;
}
.steps {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
}
.step {
  width: 30%; padding: 10px;
  text-align: center;
  border-bottom: 4px solid #444;
  color: #9aa7b0; font-weight: 600;
}
.step.active {
  border-bottom: 4px solid #00b4d8;
  color: #00b4d8;
}
form { display: none; }
form.active { display: block; animation: fadeIn 0.4s ease; }
@keyframes fadeIn {
  from {opacity:0; transform: translateY(10px);}
  to {opacity:1; transform: translateY(0);}
}
label { display:block; margin-top:10px; font-weight:600; }
input, textarea, select {
  width:100%; padding:10px; margin-top:5px;
  border-radius:8px; border:1px solid #222;
  background:#111; color:#fff;
}
button {
  background:linear-gradient(90deg,#00b4d8,#0091c2);
  color:#000; border:none; padding:10px 20px;
  margin-top:20px; border-radius:10px;
  cursor:pointer; font-size:1em; font-weight:700;
  transition:transform 0.2s;
}
button:hover { transform:scale(1.05); }
.productos { margin-top:20px; border-top:1px solid #333; padding-top:15px; }
.producto { display:flex; align-items:center; margin-bottom:15px; }
.producto img { width:70px; border-radius:8px; margin-right:15px; }
.producto-info { flex:1; }
.total { font-size:1.3em; text-align:right; font-weight:bold; color:#00b4d8; margin-top:10px; }
.confirmacion {
  text-align:center;
  background:rgba(0,180,216,0.1);
  border:1px solid rgba(0,180,216,0.3);
  padding:25px;
  border-radius:12px;
  color:#00b4d8;
  font-size:1.2em;
}
.error { color:#e06a6a; text-align:center; margin-bottom:15px; }
</style>
</head>
<body>

<div class="container">
  <?php if ($compra_realizada): ?>
    <div class="confirmacion">
      ✅ <strong>¡Gracias por tu compra!</strong><br>
      Tu pedido se ha procesado correctamente.<br><br>
      <a href="tienda.php" style="color:#00b4d8;text-decoration:underline;">Volver a la tienda</a>
    </div>
  <?php else: ?>
    <h2>Introduce tus datos para finalizar la compra</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <div class="steps">
      <div class="step active" id="step-envio">1️⃣ Envío</div>
      <div class="step" id="step-pago">2️⃣ Pago</div>
      <div class="step" id="step-finalizar">3️⃣ Finalizar</div>
    </div>

    <!-- Paso 1 -->
    <form id="form-envio" class="active">
      <label>Nombre:</label><input type="text" id="nombre" required>
      <label>Apellidos:</label><input type="text" id="apellidos" required>
      <label>Teléfono:</label><input type="tel" id="telefono" required>
      <label>Dirección:</label><textarea id="direccion" required></textarea>
      <label>País:</label><input type="text" id="pais" required>
      <label>Provincia:</label><input type="text" id="provincia" required>
      <label>Código Postal:</label><input type="text" id="codigo_postal" required>
      <label>Tipo de envío:</label>
      <select id="tipo_entrega" required>
        <option value="recogida">Punto de recogida</option>
        <option value="domicilio">Domicilio estándar</option>
        <option value="express">Domicilio exprés</option>
      </select>
      <button type="button" onclick="siguientePaso(2)">Continuar a pago</button>
    </form>

    <!-- Paso 2 -->
    <form id="form-pago">
  <h3 style="color:#00b4d8; text-align:center;">Método de pago</h3>
  <label>¿Cómo quieres pagar?</label>
  <select id="metodo_pago" onchange="mostrarPago()" required>
    <option value="">Selecciona un método</option>
    <option value="tarjeta">💳 Tarjeta de crédito</option>
    <option value="bizum">📱 Bizum</option>
    <option value="paypal">🅿️ PayPal</option>
  </select>

  <!-- ==== TARJETA ==== -->
  <div id="pago-tarjeta" style="display:none; margin-top:15px;">
    <label>Número de tarjeta:</label>
    <input type="text" id="num_tarjeta" maxlength="16" placeholder="1234 5678 9012 3456">

    <label>Fecha de expiración:</label>
    <div style="display:flex; gap:10px;">
      <input type="text" id="exp_mes" maxlength="2" placeholder="MM" style="width:70px;">
      <input type="text" id="exp_anio" maxlength="2" placeholder="AA" style="width:70px;">
    </div>

    <label>CVV:</label>
    <input type="text" id="cvv" maxlength="3" placeholder="123">
  </div>

  <!-- ==== BIZUM ==== -->
  <div id="pago-bizum" style="display:none; margin-top:15px;">
    <label>Número de teléfono (Bizum):</label>
    <input type="tel" id="bizum_numero" placeholder="Ej: 612345678" maxlength="9">
  </div>

  <!-- ==== PAYPAL ==== -->
  <div id="pago-paypal" style="display:none; margin-top:15px; text-align:center;">
    <p>Serás redirigido a <strong>PayPal</strong> para completar tu compra de forma segura.</p>
    <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png" alt="Logo PayPal" style="width:90px; margin-top:10px;">
  </div>

  <button type="button" onclick="siguientePaso(3)">Revisar y finalizar</button>
</form>

    <!-- Paso 3 -->
    <form id="form-finalizar" method="POST">
      <input type="hidden" name="finalizar_compra" value="1">
      <input type="hidden" name="nombre" id="input_nombre">
      <input type="hidden" name="apellidos" id="input_apellidos">
      <input type="hidden" name="telefono" id="input_telefono">
      <input type="hidden" name="direccion" id="input_direccion">
      <input type="hidden" name="pais" id="input_pais">
      <input type="hidden" name="provincia" id="input_provincia">
      <input type="hidden" name="codigo_postal" id="input_codigo_postal">
      <input type="hidden" name="tipo_entrega" id="input_tipo_entrega">
      <input type="hidden" name="metodo_pago" id="input_metodo_pago">

      <h3>Revisa tu compra</h3>
      <div class="productos">
        <?php
        $total = 0;
        foreach ($_SESSION['carrito'] as $id => $producto) {
            $subtotal = $producto['precio'] * $producto['cantidad'];
            $total += $subtotal;
            echo "<div class='producto'>
                    <img src='{$producto['imagen']}' alt='{$producto['nombre']}'>
                    <div class='producto-info'>
                      <strong>{$producto['nombre']}</strong><br>
                      Cantidad: {$producto['cantidad']}<br>
                      Precio: {$producto['precio']} €
                    </div>
                    <div><strong>" . number_format($subtotal, 2) . " €</strong></div>
                  </div>";
        }
        echo "<div class='total'>Total: " . number_format($total, 2) . " €</div>";
        ?>
      </div>
      <button type="submit">Finalizar compra</button>
    </form>
  <?php endif; ?>
</div>

<script>
function siguientePaso(paso) {
  // Validación del paso 1 (envío)
  if (paso === 2) {
    const camposEnvio = ['nombre','apellidos','telefono','direccion','pais','provincia','codigo_postal','tipo_entrega'];
    for (let campo of camposEnvio) {
      if (!document.getElementById(campo).value.trim()) {
        alert('⚠️ Por favor, completa todos los campos de envío antes de continuar.');
        return;
      }
    }
  }

  // Validación del paso 2 (pago)
  if (paso === 3) {
    const metodo = document.getElementById('metodo_pago').value;
    if (!metodo) {
      alert('⚠️ Debes seleccionar un método de pago.');
      return;
    }

    // Validación según el método
    if (metodo === 'tarjeta') {
  const num = document.getElementById('num_tarjeta').value.trim();
  const mes = document.getElementById('exp_mes').value.trim();
  const anio = document.getElementById('exp_anio').value.trim();
  const cvv = document.getElementById('cvv').value.trim();

  if (num.length !== 16 || !/^[0-9]+$/.test(num)) {
    alert('⚠️ El número de tarjeta debe tener 16 dígitos numéricos.');
    return;
  }
  if (!/^(0[1-9]|1[0-2])$/.test(mes) || !/^[0-9]{2}$/.test(anio)) {
    alert('⚠️ La fecha de expiración debe tener formato MM/AA válido.');
    return;
  }
  if (cvv.length !== 3 || !/^[0-9]+$/.test(cvv)) {
    alert('⚠️ El CVV debe tener 3 números.');
    return;
  }
} else if (metodo === 'bizum') {
      const bizumNum = document.getElementById('bizum_numero').value.trim();
      if (bizumNum.length !== 9 || !/^[0-9]+$/.test(bizumNum)) {
        alert('⚠️ El número de teléfono para Bizum debe tener 9 dígitos numéricos.');
        return;
      }
    }


    // Si todo está correcto, pasamos los datos a los inputs ocultos
    document.getElementById('input_nombre').value = document.getElementById('nombre').value;
    document.getElementById('input_apellidos').value = document.getElementById('apellidos').value;
    document.getElementById('input_telefono').value = document.getElementById('telefono').value;
    document.getElementById('input_direccion').value = document.getElementById('direccion').value;
    document.getElementById('input_pais').value = document.getElementById('pais').value;
    document.getElementById('input_provincia').value = document.getElementById('provincia').value;
    document.getElementById('input_codigo_postal').value = document.getElementById('codigo_postal').value;
    document.getElementById('input_tipo_entrega').value = document.getElementById('tipo_entrega').value;
    document.getElementById('input_metodo_pago').value = metodo;
  }

  // Mostrar siguiente paso visualmente
  document.querySelectorAll('.step').forEach((s,i)=>s.classList.toggle('active',i===paso-1));
  document.querySelectorAll('form').forEach(f=>f.classList.remove('active'));
  if(paso===1) document.getElementById('form-envio').classList.add('active');
  if(paso===2) document.getElementById('form-pago').classList.add('active');
  if(paso===3) document.getElementById('form-finalizar').classList.add('active');
}

function mostrarPago(){
  document.getElementById('pago-tarjeta').style.display='none';
  document.getElementById('pago-bizum').style.display='none';
  document.getElementById('pago-paypal').style.display='none';
  const metodo=document.getElementById('metodo_pago').value;
  if(metodo==='tarjeta')document.getElementById('pago-tarjeta').style.display='block';
  if(metodo==='bizum')document.getElementById('pago-bizum').style.display='block';
  if(metodo==='paypal')document.getElementById('pago-paypal').style.display='block';
}
</script>

</body>
</html>