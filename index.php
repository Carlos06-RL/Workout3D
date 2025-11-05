<?php
session_start();
include("conexion.php"); // Debe definir $conn (mysqli)

// ---- Manejo eliminar rutina (seguro: solo usuario dueño) ----
if (isset($_GET['eliminar']) && isset($_SESSION['usuario_id'])) {
    $rutina_id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM rutinas WHERE id=? AND usuario_id=?");
    $stmt->bind_param("ii", $rutina_id, $_SESSION['usuario_id']);
    $stmt->execute();
    header("Location: index.php?msg=rutina_eliminada");
    exit;
}

// ---- Obtener datos usuario si está logueado (para prefill calculadora y preview) ----
$datos = [];
$progress_json = '[]';
if (isset($_SESSION['usuario_id'])) {
    $uid = $_SESSION['usuario_id'];

    // Datos básicos
    $stmt = $conn->prepare("SELECT usuario, edad, peso, altura FROM usuarios WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $datos = $stmt->get_result()->fetch_assoc();

    // Obtener últimos 7 registros de progreso para preview (peso)
    $stmt = $conn->prepare("SELECT fecha, peso FROM progreso WHERE usuario_id=? ORDER BY fecha DESC LIMIT 7");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $chart_arr = [];
    while ($r = $res->fetch_assoc()) {
        $chart_arr[] = ['fecha' => $r['fecha'], 'peso' => (float)$r['peso']];
    }
    // invertir para mostrar cronológico ascendente
    $chart_arr = array_reverse($chart_arr);
    $progress_json = json_encode($chart_arr);
}

// ---- Manejo mensajes via GET para toasts ----
$toast_msg = '';
$toast_type = 'info';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case "rutina_creada":
            $toast_msg = "✅ Rutina creada correctamente.";
            $toast_type = "success";
            break;
        case "rutina_editada":
            $toast_msg = "✏️ Rutina editada correctamente.";
            $toast_type = "success";
            break;
        case "rutina_eliminada":
            $toast_msg = "🗑️ Rutina eliminada correctamente.";
            $toast_type = "success";
            break;
        case "error":
            $toast_msg = "⚠️ Ha ocurrido un error.";
            $toast_type = "error";
            break;
        case "login_requerido":
            $toast_msg = "🔒 Debes iniciar sesión para acceder a esa página.";
            $toast_type = "error";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="icon" href="./img/favicon.ico" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600&family=Oswald:wght@500;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <title>Workout 3D</title>

  <!-- model-viewer para los modelos 3D -->
  <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js" defer></script>

  <!-- Chart.js para preview de progreso -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>

  <style>
  /* ===== RESET y variables de tema ===== */
  :root {
    --bg:#071017;
    --panel:#0f1416;
    --card:#0f1315;
    --accent:#00b4d8;
    --accent-2:#1CAAD9;
    --muted:#9aa7b0;
    --white:#FFFFFF;
    --success:#2ec286;
    --danger:#E63946;
    --glass:#1F1F1F;
  }

  *{box-sizing:border-box}

  html,body{height:100%}

  body {
    font-family: "Lato", "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, var(--bg), #031216);
    color: var(--white);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    line-height: 1.5;
  }

  /* ===== NAVBAR ===== */
  .navbar{ position:sticky;top:0;left:0;right:0; background:linear-gradient(90deg, rgba(7,16,23,0.9), rgba(6,12,20,0.85)); display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid rgba(255,255,255,0.03);z-index:1000; }
  .brand { display: flex; align-items: center; gap: 8px; font-family: "Oswald", sans-serif; font-weight: 700; color: var(--accent); font-size: 1.3rem; letter-spacing: 0.5px;}
  .nav-links{display:flex;gap:8px;align-items:center;margin-left:12px}
  .nav-links a { font-family: "Lato", sans-serif; color: var(--white); text-decoration: none; padding: 8px 10px; border-radius: 8px; font-weight: 600; opacity: 0.95; transition: background 0.3s ease;}
  .nav-links a:hover{background:rgba(255,255,255,0.03)}
  .nav-right{margin-left:auto;display:flex;gap:10px;align-items:center}

  .btn { font-family: "Oswald", sans-serif; background: var(--accent); color: #000; padding: 8px 14px; border-radius: 8px; border: none; cursor: pointer; text-decoration: none; font-weight: 700; transition: 0.3s;}
  .btn-red {background: #e63946; color: #1F1F1F; padding: 8px 12px; border-radius: 8px; border: none; cursor: pointer; font-weight: 700; text-decoration: none; transition: background 0.3s ease; }
  .btn.secondary{background:transparent;border:1px solid #1F1F1F; color:var(--white)}
  .btn.secondary-red{background:#E63946;border:1px solid #1F1F1F; color:black}
  .btn.ghost{background:transparent;color:#E63946;border:none}
  .icon-btn{background:transparent;border:none;color:var(--white);cursor:pointer;padding:6px;border-radius:6px}

  .logo { height: 80px; width: auto; vertical-align: middle; margin-right: 10px; }
  .brand { display: flex; align-items: center; gap: 8px; font-weight: 700; color: var(--accent); font-size: 1.1rem; }

  /* ===== Layout principal ===== */
  .main {
    max-width:1200px;margin:28px auto;padding:12px;
    display:grid;grid-template-columns: 1fr 360px; gap:20px;
  }

  /* Modelo 3D / hero */
  .hero { background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(0,0,0,0.15)); border-radius:12px;padding:14px; box-shadow:0 8px 30px rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.02);}
  .hero h1 { font-family: "Oswald", sans-serif; color: var(--accent); font-size: 1.8rem; margin-bottom: 10px;}
  model-viewer { width:100%; height:520px; border-radius:10px; background:#000; display:block }

  /* Sidebar (calculadora + progreso preview) */
  .sidebar { position:relative; display:flex;flex-direction:column; gap:14px; }
  .card { background:var(--card); padding:14px; border-radius:12px; border:1px solid rgba(255,255,255,0.03); box-shadow: 0 8px 20px rgba(0,0,0,0.6); }

  /* Calculadora */
  .calculadora label { display: block; margin-bottom: 4px; color: var(--muted); font-family: "Lato", sans-serif; font-weight: 600;}
  .calculadora input, .calculadora select { width:100%; padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.04); background:transparent; color:var(--white); font-family: "Roboto", sans-serif; }
  .calculadora .resultado{margin-top:10px;color:var(--accent);font-weight:700}

  /* Progress small chart */
  #progressChart { width:100%; height:160px; }

  /* Botón rutinas (flotante) */
  #btnRutinas { position:fixed; bottom:20px; left:20px; z-index:1000; box-shadow: 0 10px 20px rgba(0,0,0,0.5) }

  /* MODALS RUTINAS */ 
  #modalRutinas { display:none; position:fixed; inset:0; background: rgba(0,0,0,0.7); justify-content:center; align-items:center; z-index:2000 }
  .modal-content { width:90%; max-width:760px; max-height:90%; overflow-y:auto; background:linear-gradient(180deg,#0b0b0b,#111); border-radius:12px; padding:18px; border:1px solid rgba(255,255,255,0.02) }
  .modal-close{position:absolute;right:18px;top:10px;cursor:pointer;font-size:20px;color:var(--muted)}
  .rutina-card { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; padding:12px; border-radius:10px; background:rgba(255,255,255,0.02); margin-bottom:10px }
  .rutina-actions button { margin-left:8px }


  /* ===== Formulario: Crear nueva rutina ===== */
.form-rutina { background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.25)); border-radius: 14px; padding: 24px 28px; box-shadow: 0 8px 28px rgba(0,0,0,0.6); border: 1px solid rgba(255,255,255,0.05); margin-top: 18px; display: flex; flex-direction: column; gap: 14px; animation: fadeIn 0.8s ease forwards; }
h3 { text-align: center; color: var(--accent); font-size: 1.4rem; letter-spacing: 0.5px; margin-bottom: 12px; }
.form-rutina label { font-weight: 600; color: var(--muted); font-size: 0.95rem; }
.form-rutina input, .form-rutina textarea {width: 100%; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; padding: 10px 14px; color: var(--white); font-size: 0.95rem; transition: all 0.3s ease; }
.form-rutina input:focus, .form-rutina textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 10px rgba(0,180,216,0.4); }
.form-rutina textarea { resize: vertical; min-height: 90px; }

/* Botón crear */
.form-rutina .btn-crear { background: linear-gradient(90deg, var(--accent), var(--accent-2)); border: none; color: #000; font-weight: 700; font-size: 1rem; padding: 10px 16px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; }
.form-rutina .btn-crear:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(0,180,216,0.3); }

/* Animación de entrada */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

  /* Toasts */
  .toasts { position:fixed; top:18px; right:18px; display:flex;flex-direction:column; gap:8px; z-index:4000 }
  .toast { padding:10px 14px; border-radius:8px; color:#000; font-weight:700; box-shadow:0 8px 20px rgba(0,0,0,0.4) }
  .toast.info{ background:linear-gradient(90deg,var(--accent),var(--accent-2)); color:#021018 }
  .toast.success{ background:linear-gradient(90deg,var(--success),#5ce0a8); color:#021018 }
  .toast.error{ background:linear-gradient(90deg,var(--danger),#ff8f8f); color:#021018 }

  /* Responsivo */
  @media(max-width:1000px){
    .main{grid-template-columns: 1fr; padding:12px}
    model-viewer{height:370px}
    .sidebar{order:2}
  }

/* PRODUCTOS RECOMENDADOS */
.productos-recomendados { background: var(--card); border-radius: 12px; padding: 20px; margin-top: 30px; box-shadow: 0 8px 25px rgba(0,0,0,0.5); }
.productos-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
.producto { background: rgba(255,255,255,0.02); border-radius: 10px; padding: 15px; text-align: center; transition: transform 0.3s, box-shadow 0.3s; }
.producto:hover { transform: translateY(-6px); box-shadow: 0 8px 25px #e63946; }
.producto img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; }
.producto h3 { margin: 10px 0 6px; color: var(--accent); font-size: 1.2rem; font-family: "Oswald", sans-serif; }
.producto p { color: var(--muted); font-size: 0.9rem; line-height: 1.4; font-family: "Roboto", sans-serif; }
.precio { display: block; margin-top: 8px; font-weight: 700; color: var(--white); font-size: 1.1rem; }
.producto .btn { margin-top: 12px; display: inline-block; }

/* ======== ESTILOS PIE DE PÁGINA ======== */
.footer { background-color: #1F1F1F; color: #FFFFFF; padding: 60px 20px 30px; font-family: "Roboto", sans-serif; border-top: 4px solid #00b4d8; }
.footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; max-width: 1100px; margin: 0 auto;}
.footer-section h2 { color: #00b4d8; margin-bottom: 10px; text-transform: uppercase; font-size: 1.2em; font-family: "Oswald", sans-serif; }
.footer-section p,.footer-section ul { font-size: 0.95em; font-family: "Roboto", sans-serif; line-height: 1.6; color: #dddddd;}
.footer-section ul { list-style: none; padding: 0;}
.footer-section li { margin-bottom: 8px; font-family: "Roboto", sans-serif;}
.footer-section strong { color: #E63946;}
.footer-social { text-align: center; margin-top: 40px; border-top: 1px solid #333; padding-top: 30px;}
.footer-social h3 { color: #00b4d8; margin-bottom: 15px;}
.social-icons { display: flex; justify-content: center; gap: 20px;}
.social-icons a { color: #FFFFFF; font-size: 24px; transition: transform 0.3s ease, color 0.3s ease;}
.social-icons a:hover {transform: scale(1.2); color: #00b4d8; }
.footer-bottom { margin-top: 40px; text-align: center; font-size: 0.9em; color: #aaa; border-top: 1px solid #333; padding-top: 15px;}


/* Adaptación móvil */
@media (max-width: 768px) {
  .footer-container {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .footer-section p {
    text-align: justify;
  }
}
</style>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar" role="navigation" aria-label="Barra principal">
     <div class="brand">
    <img src="./img/logo.png" alt="Logo Workout 3D" class="logo">
  </div>
    <div class="nav-links" role="menubar" aria-label="Enlaces principales">
      <a href="index.php" role="menuitem">Inicio</a>
      <a href="<?php echo isset($_SESSION['usuario']) ? 'recursos.php' : 'index.php?msg=login_requerido'; ?>">Recursos</a>
      <a href="<?php echo isset($_SESSION['usuario']) ? 'progreso.php' : 'index.php?msg=login_requerido'; ?>">Progreso</a>
    </div>

    <div class="nav-right">
      <?php if(isset($_SESSION['usuario'])): ?>
        <span aria-hidden="true" style="color:var(--muted);margin-right:8px">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
        <a class="btn secondary" href="perfil.php" aria-label="Perfil">Perfil</a>
        <a class="btn ghost" href="logout.php" aria-label="Cerrar sesión">Salir</a>
      <?php else: ?>
        <a class="btn" href="auth.php" aria-label="Iniciar sesión">Iniciar sesión</a>
      <?php endif; ?>

      <!-- Toggle tema (simple placeholder) -->
      <button class="icon-btn" id="themeToggle" aria-label="Cambiar tema">🌓</button>
    </div>
  </nav>

  <!-- ===== TOASTS CONTAINER (para mensajes) ===== -->
  <div class="toasts" id="toasts" aria-live="polite" aria-atomic="true"></div>

  <!-- Mostrar mensaje inicial (si existe) -->
  <?php if($toast_msg): ?>
    <script>
      // renderizado inicial de toast al cargar (se mostrará mediante JS defer)
      window._INITIAL_TOAST = { text: <?php echo json_encode($toast_msg); ?>, type: <?php echo json_encode($toast_type); ?> };
    </script>
  <?php endif; ?>

  <!-- ===== CONTENIDO PRINCIPAL ===== -->
  <main class="main" role="main">
    <!-- HERO / Modelo 3D -->
    <section class="hero card" aria-labelledby="titulo-hero">
      <h1 id="titulo-hero">Explora la musculatura en 3D</h1>
      <p style="color:var(--muted)">Gira, acerca y rota el modelo. Selecciona un músculo desde el menú o desde la página de ejercicios.</p>

      <!-- model-viewer (mantén src apuntando a tu scene.gltf) -->
      <model-viewer id="modelo" src="./models/cuerpo/scene.gltf" alt="Modelo del cuerpo humano con musculatura"
         camera-controls auto-rotate exposure="1" shadow-intensity="1" loading="lazy"
         ar ar-modes="webxr scene-viewer quick-look" style="margin-top:12px; display:block;">
        <div slot="poster" style="color:white;font-size:1.1rem;margin-top:2em;">Cargando modelo 3D...</div>
      </model-viewer>

      <!-- Accesos rápidos -> botones grandes -->
      <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;justify-content:center;">
        <a class="btn-red" href="biceps.php">Bíceps</a>
        <a class="btn-red" href="pecho.php">Pecho</a>
        <a class="btn-red" href="abdomen.php">Abdomen</a>
      </div>

      <!-- ===== PRODUCTOS RECOMENDADOS ===== -->
    <section class="productos-recomendados card" style="margin-top:40px;">
      <h2 style="color:var(--accent); text-align:center;">🛒 Productos Recomendados</h2>
      <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
        Mejora tu rendimiento y recuperación con nuestros productos más populares.
      </p>

<div class="productos-grid">
  <?php
  // Obtener los primeros 4 productos de la base de datos
  $productos_index = $conn->query("SELECT id, nombre, descripcion, precio, imagen_url FROM productos ORDER BY id ASC LIMIT 4");
  
  if ($productos_index && $productos_index->num_rows > 0):
      while ($p = $productos_index->fetch_assoc()):
  ?>
    <div class="producto">
      <img src="<?php echo htmlspecialchars($p['imagen_url']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
      <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
      <p><?php echo htmlspecialchars($p['descripcion']); ?></p>
      <span class="precio"><?php echo number_format($p['precio'], 2); ?> €</span>
      <a href="<?php echo isset($_SESSION['usuario']) ? 'tienda.php?id=' . $p['id'] : 'index.php?msg=login_requerido'; ?>" class="btn">Ver más</a>
    </div>
  <?php
      endwhile;
  else:
      echo "<p style='color:var(--muted);text-align:center;'>No hay productos disponibles por ahora.</p>";
  endif;
  ?>
</div>
    </section>
  </section>

    <!-- SIDEBAR: calculadora + progreso preview -->
    <aside class="sidebar">
      <!-- Calculadora -->
      <div class="card calculadora" role="region" aria-labelledby="calc-title">
        <h3 id="calc-title" style="color:var(--accent)">Estimador de grasa corporal</h3>

        <label for="sexo">Sexo</label>
        <select id="sexo" aria-label="Sexo">
          <option value="hombre">Hombre</option>
          <option value="mujer">Mujer</option>
        </select>

        <label for="edad">Edad</label>
        <input id="edad" type="number" min="18" max="100" placeholder="Ej: 25" value="<?php echo htmlspecialchars($datos['edad'] ?? ''); ?>">

        <label for="peso">Peso (kg)</label>
        <input id="peso" type="number" min="30" max="150" placeholder="Ej: 75" step="0.1" value="<?php echo htmlspecialchars($datos['peso'] ?? ''); ?>">

        <label for="altura">Altura (cm)</label>
        <input id="altura" type="number" min="100" max="250" placeholder="Ej: 175" value="<?php echo htmlspecialchars($datos['altura'] ?? ''); ?>">

        <button id="calcularGrasa" class="btn" style="margin-top:10px">Calcular</button>
        <div class="resultado" id="resultadoGrasa" role="status" aria-live="polite"></div>

        <hr>

        <h4 style="color:var(--accent)">Riesgo cardiometabólico</h4>
        <label for="cintura">Cintura (cm)</label>
        <input id="cintura" type="number" min="40" max="150">
        <label for="presion">Presión sistólica (mmHg)</label>
        <input id="presion" type="number" min="80" max="250">
        <label for="glucosa">Glucosa (mg/dL)</label>
        <input id="glucosa" type="number" min="50" max="300">
        <button id="calcularRiesgo" class="btn" style="margin-top:8px">Calcular riesgo</button>
        <div class="resultado" id="resultadoRiesgo"></div>
      </div>

      <!-- Preview progreso (pequeña gráfica) -->
      <div class="card" role="region" aria-labelledby="preview-title">
        <h3 id="preview-title" style="color:var(--accent)">Tu último progreso</h3>
        <canvas id="progressChart" aria-label="Gráfico de peso reciente" role="img"></canvas>
        <div style="text-align:center; margin-top:10px">
          <a href="progreso.php" class="btn">Ver historial completo</a>
        </div>
      </div>
    </aside>
  </main>

  <!-- Botón flotante -> abre modal de rutinas -->
  <button id="btnRutinas" class="btn">Rutinas</button>

  <!-- ===== MODAL RUTINAS (lista + crear) ===== -->
  <div id="modalRutinas" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-content" role="document">
      <span class="modal-close" id="modalClose">&times;</span>
      <h2>Mis Rutinas</h2>

      <?php if(isset($_SESSION['usuario_id'])): ?>
        <div id="listaRutinas">
        <?php
          $stmt = $conn->prepare("SELECT id, nombre, descripcion, fecha_creacion FROM rutinas WHERE usuario_id=? ORDER BY fecha_creacion DESC");
          $stmt->bind_param("i", $_SESSION['usuario_id']);
          $stmt->execute();
          $rutinas = $stmt->get_result();
          while($r = $rutinas->fetch_assoc()){
            echo "<div class='rutina-card'>";
            echo "<div style='flex:1'><strong>".htmlspecialchars($r['nombre'])."</strong><div style='color:var(--muted);font-size:0.9rem;margin-top:6px'>".nl2br(htmlspecialchars($r['descripcion']))."</div></div>";
            echo "<div class='rutina-actions'>";
            echo "<form method='get' style='display:inline'><input type='hidden' name='eliminar' value='".$r['id']."'><button class='btn secondary-red' type='submit'>Eliminar</button></form>";
            echo "<form action='editar_rutina.php' method='get' style='display:inline'><input type='hidden' name='rutina_id' value='".$r['id']."'><button class='btn' type='submit'>Editar</button></form>";
            echo "</div></div>";
          }
        ?>
        </div>

        <hr>

        <h3>Crear nueva rutina</h3>
        <form class="form-rutina" method="get" action="crear_rutina.php" onsubmit="return validarCrearRutina(this);">
          <label for="nombreRutinaModal">Nombre</label>
          <input id="nombreRutinaModal" name="nombreRutina" required>
          <label for="descripcionRutinaModal">Descripción</label>
          <textarea id="descripcionRutinaModal" name="descripcionRutina" rows="3"></textarea>
          <button type="submit" class="btn btn-crear">Crear Rutina</button>
        </form>

      <?php else: ?>
        <p>Debes <a href="auth.php">iniciar sesión</a> para gestionar rutinas.</p>
      <?php endif; ?>

    </div>
  </div>
  

  <!-- Contenedor toasts (ya en DOM arriba) -->
  <div aria-hidden="true"></div>

  <!-- ===== SCRIPTS (defer) ===== -->
  <script defer>
  // ----------------------------
  // Utilidades: Toasts
  // ----------------------------
  function showToast(text, type='info', timeout=3500){
    const container = document.getElementById('toasts');
    if(!container) return;
    const div = document.createElement('div');
    div.className = 'toast ' + (type || 'info');
    div.textContent = text;
    container.appendChild(div);
    setTimeout(()=>{ div.style.opacity = '1'; }, 20);
    setTimeout(()=>{ div.style.transition = 'opacity 400ms'; div.style.opacity = '0'; setTimeout(()=>div.remove(),420); }, timeout);
  }

  // Mostrar toast inicial si viene del servidor
  document.addEventListener('DOMContentLoaded', ()=> {
    if(window._INITIAL_TOAST){
      showToast(window._INITIAL_TOAST.text, window._INITIAL_TOAST.type);
      // limpiar para evitar duplicados
      window._INITIAL_TOAST = null;
    }
  });

  // ----------------------------
  // Tema: Toggle simple (persistir en localStorage)
  // ----------------------------
  (function(){
  const btn = document.getElementById('themeToggle');
  const root = document.documentElement;

  const apply = (mode) => {
    if(mode === 'light'){
      // 🎨 Tema claro
      root.style.setProperty('--bg','#f7fbfc');
      root.style.setProperty('--card','#ffffff');
      root.style.setProperty('--card-2','#f2f7f8');
      root.style.setProperty('--accent','#0b7b8a');
      root.style.setProperty('--white','#ffffffff');
      root.style.setProperty('--muted','#2f4b52');

      // 🧾 Campos de texto legibles
      document.querySelectorAll('input, select, textarea').forEach(el => {
        el.style.color = '#000';
        el.style.backgroundColor = '#ffffff';
        el.style.borderColor = '#ccc';
      });
    } else {
      // 🌙 Tema oscuro (restaurar valores por defecto)
      root.style.removeProperty('--bg');
      root.style.removeProperty('--card');
      root.style.removeProperty('--card-2');
      root.style.removeProperty('--accent');
      root.style.removeProperty('--white');
      root.style.removeProperty('--muted');

      // Restaurar estilos oscuros en inputs
      document.querySelectorAll('input, select, textarea').forEach(el => {
        el.style.color = '#f1f5f8';
        el.style.backgroundColor = 'transparent';
        el.style.borderColor = 'rgba(255,255,255,0.1)';
      });
    }

    localStorage.setItem('theme', mode);
  };

  // Inicialización y evento del botón
  const init = () => {
    const theme = localStorage.getItem('theme') || 'dark';
    apply(theme);

    btn.addEventListener('click', () => {
      const next = (localStorage.getItem('theme') === 'light') ? 'dark' : 'light';
      apply(next);

      // Pequeña animación visual de confirmación
      showToast('Tema cambiado a ' + (next === 'light' ? 'claro 🌞' : 'oscuro 🌙'), 'info', 1800);
    });
  };
  init();
})();


  // ----------------------------
  // Rutinas modal handlers
  // ----------------------------
  const btnRutinas = document.getElementById('btnRutinas');
  const modal = document.getElementById('modalRutinas');
  const openRutinasBtn = document.getElementById('openRutinasBtn');
  const modalClose = document.getElementById('modalClose');

  function abrirRutinas(){
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden','false');
  }
  function cerrarRutinas(){
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden','true');
  }
  btnRutinas.addEventListener('click', abrirRutinas);
  if(openRutinasBtn) openRutinasBtn.addEventListener('click', abrirRutinas);
  modalClose.addEventListener('click', cerrarRutinas);
  window.addEventListener('click', (e)=>{ if(e.target === modal) cerrarRutinas(); });

  // Validación básica antes de crear rutina
  function validarCrearRutina(form){
    const nombre = form.nombreRutina.value.trim();
    if(!nombre){ showToast('El nombre de la rutina es obligatorio','error'); return false; }
    return true;
  }

  // ----------------------------
  // Calculadoras (fórmulas simples)
  // ----------------------------
  document.getElementById('calcularGrasa').addEventListener('click', function(){
    const sexo = document.getElementById('sexo').value;
    const edad = parseFloat(document.getElementById('edad').value);
    const peso = parseFloat(document.getElementById('peso').value);
    const altura = parseFloat(document.getElementById('altura').value);
    let grasa = null;
    if(sexo==='hombre' && peso && altura && edad){
      grasa = (1.20 * (peso / ((altura/100)**2))) + (0.23 * edad) - 16.2;
    } else if(sexo==='mujer' && peso && altura && edad){
      grasa = (1.20 * (peso / ((altura/100)**2))) + (0.23 * edad) - 5.4;
    }
    const el = document.getElementById('resultadoGrasa');
    if(grasa && grasa>0 && grasa<70) el.textContent = `Estimación grasa corporal: ${grasa.toFixed(1)}%`;
    else el.textContent = 'Rellena todos los campos correctamente.';
  });

  document.getElementById('calcularRiesgo').addEventListener('click', function(){
    const cintura = parseFloat(document.getElementById('cintura').value);
    const presion = parseFloat(document.getElementById('presion').value);
    const glucosa = parseFloat(document.getElementById('glucosa').value);
    const el = document.getElementById('resultadoRiesgo');
    if(!cintura || !presion || !glucosa){ el.textContent = 'Rellena todos los campos correctamente.'; return; }
    let riesgo = 0;
    if(cintura>102 || presion>130 || glucosa>100) riesgo++;
    if(cintura>110 || presion>140 || glucosa>126) riesgo++;
    const msg = riesgo===0 ? 'Riesgo bajo' : riesgo===1 ? 'Riesgo moderado' : 'Riesgo alto';
    el.textContent = `Tu riesgo cardiometabólico estimado es: ${msg}`;
  });

  // ----------------------------
  // Compartir social
  // ----------------------------
  function compartir(red){
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent("¡Mira esta página sobre Workout 3D!");
    if(red==='twitter') window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`,'_blank');
    else if(red==='facebook') window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`,'_blank');
  }
  window.compartir = compartir;

  // ----------------------------
  // Chart.js - preview de progreso (si hay datos)
  // ----------------------------
  document.addEventListener('DOMContentLoaded', ()=> {
    try {
      const raw = <?php echo $progress_json; ?>;
      if(Array.isArray(raw) && raw.length>0){
        const labels = raw.map(r => r.fecha.slice(0,10));
        const data = raw.map(r => r.peso);
        const ctx = document.getElementById('progressChart').getContext('2d');
        new Chart(ctx, {
          type: 'line',
          data: {
            labels: labels,
            datasets: [{ label: 'Peso (kg)', data: data, fill:false, borderColor: getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#00b4d8', tension:0.3 }]
          },
          options: {
            responsive:true,
            plugins:{ legend:{ display:false } },
            scales:{ x:{ ticks:{ color:'#9aa7b0' } }, y:{ ticks:{ color:'#9aa7b0' } } }
          }
        });
      } else {
        // no hay datos -> mostrar mensaje
        const canvas = document.getElementById('progressChart');
        const ctx = canvas.getContext('2d');
        ctx.font = '14px "Segoe UI", Arial';
        ctx.fillStyle = '#9aa7b0';
        ctx.textAlign = 'center';
        ctx.fillText('No hay datos de progreso guardados', canvas.width/2, canvas.height/2);
      }
    } catch(err){
      console.error(err);
    }
  });
  // Hacer accesible showToast desde PHP-iniciado variable si se carga antes
  </script>

<!-- ======== PIE DE PÁGINA ======== -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-section">
      <h2>Misión</h2>
      <p>
        Promover un estilo de vida saludable a través de la tecnología 3D y el conocimiento del cuerpo humano, ofreciendo a los usuarios herramientas interactivas, rutinas personalizadas y recursos educativos que mejoren su bienestar físico y mental.
      </p>
    </div>

    <div class="footer-section">
      <h2>Visión</h2>
      <p>
        Convertirse en la plataforma líder en fitness digital, donde la innovación 3D y la personalización del progreso físico se unan para crear una experiencia inmersiva, accesible y motivadora para todos los niveles de usuarios.
      </p>
    </div>

    <div class="footer-section">
      <h2>Valores</h2>
      <ul>
        <li><strong>Innovación:</strong> aplicamos tecnología 3D y datos personalizados para revolucionar la forma de entrenar.</li>
        <li><strong>Salud integral:</strong> fomentamos el equilibrio entre cuerpo, mente y nutrición.</li>
        <li><strong>Accesibilidad:</strong> queremos que cualquier persona pueda mejorar su rendimiento.</li>
        <li><strong>Motivación:</strong> impulsamos hábitos sostenibles que transforman la disciplina en resultados.</li>
        <li><strong>Confianza:</strong> creamos un espacio educativo y colaborativo para el crecimiento personal.</li>
      </ul>
    </div>

    <div class="footer-section">
      <h2>Quiénes somos</h2>
      <p>
        <strong>Workout 3D</strong> nació de una idea simple: combinar salud, ciencia y tecnología 3D.  
        Todo comenzó con la curiosidad de entender el cuerpo humano y mejorar el rendimiento físico.  
        Hoy, <strong>Workout 3D</strong> representa pasión, innovación y aprendizaje, inspirando a las personas a transformar su bienestar mientras disfrutan del proceso.
      </p>
    </div>
  </div>

  <div class="footer-social">
    <h3>Síguenos y comparte tu progreso</h3>
    <div class="social-icons">
      <a href="#" title="Instagram">📸</a>
      <a href="#" title="Twitter">🐦</a>
      <a href="#" title="YouTube">▶️</a>
      <a href="#" title="TikTok">🎵</a>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Workout 3D — Todos los derechos reservados.</p>
  </div>
</footer>
</html>