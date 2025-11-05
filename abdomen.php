<?php
include("conexion.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicios para Abdomen</title>
  <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
  <style>
/* ======== FUENTES CORPORATIVAS ======== */
@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Lato:wght@300;400;700&family=Roboto:wght@300;400;500&display=swap');

/* ======== VARIABLES DE COLOR ======== */
:root {
  --accent: #1CAAD9;
  --accent-2: #00C896;
  --bg: #121212;
  --text: #f1f1f1;
  --muted: #b5b5b5;
}

/* ======== ESTILO GLOBAL ======== */
body {
  font-family: 'Lato', 'Segoe UI', Arial, sans-serif;
  background: var(--bg);
  color: var(--text);
  margin: 0;
  padding: 0;
  line-height: 1.6;
}

/* ======== ENCABEZADO ======== */
header {
  background: linear-gradient(90deg, var(--accent), var(--accent-2));
  padding: 1.6em;
  text-align: center;
  box-shadow: 0px 3px 12px rgba(0,0,0,0.6);
}

header h1 {
  margin: 0;
  font-family: 'Oswald', sans-serif;
  font-size: 2.2em;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* ======== SECCIÓN MODELO 3D ======== */
.embed-3d {
  width: 100%;
  height: 70vh;
  background: #181818;
  display: flex;
  justify-content: center;
  align-items: center;
}

.embed-3d iframe {
  width: 90%;
  height: 90%;
  border: none;
  border-radius: 12px;
  box-shadow: 0px 6px 20px rgba(0,0,0,0.7);
}

/* ======== CONTENEDOR PRINCIPAL ======== */
.container {
  max-width: 1000px;
  margin: 2.5em auto;
  padding: 1.2em;
}

/* ======== TARJETA DE EJERCICIO ======== */
.exercise {
  background: #1e1e1e;
  padding: 1.8em;
  margin-bottom: 2.2em;
  border-radius: 14px;
  box-shadow: 0px 4px 15px rgba(0,0,0,0.6);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.exercise:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 25px rgba(0,180,216,0.35);
}

.exercise h2 {
  color: var(--accent);
  font-family: 'Oswald', sans-serif;
  font-size: 1.6em;
  margin-bottom: 0.5em;
}

.exercise iframe {
  width: 100%;
  height: 300px;
  border-radius: 10px;
  margin-bottom: 1em;
  border: 1px solid rgba(255,255,255,0.1);
}

.exercise p {
  font-family: 'Roboto', sans-serif;
  color: var(--muted);
  text-align: justify;
  max-width: 700px;
  margin: 0 auto;
  font-size: 0.98rem;
  line-height: 1.7;
}

/* ======== PAGINACIÓN ======== */
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 2.4em;
  gap: 8px;
}

.pagination a {
  color: var(--accent);
  padding: 8px 14px;
  border: 1px solid var(--accent);
  border-radius: 8px;
  text-decoration: none;
  transition: all 0.3s ease;
  font-weight: 600;
  font-family: 'Lato', sans-serif;
}

.pagination a.active {
  background: var(--accent);
  color: #fff;
}

.pagination a:hover {
  background: var(--accent-2);
  color: #fff;
  transform: scale(1.05);
}

/* ======== BOTÓN VOLVER ======== */
a.volver {
  display: inline-block;
  margin: 2em auto;
  padding: 0.9em 1.6em;
  background: var(--accent);
  color: #fff;
  font-family: 'Oswald', sans-serif;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s ease;
}

a.volver:hover {
  background: var(--accent-2);
  transform: scale(1.05);
}
</style>

</head>
<body>
  <header>
    <h1>Ejercicios para Abdomen</h1>
  </header>

  <!-- Modelo 3D -->
  <div class="embed-3d"> 
    <iframe 
      title="Thorax and abdomen, a few important muscles" 
      frameborder="0" 
      allowfullscreen 
      mozallowfullscreen="true" 
      webkitallowfullscreen="true" 
      allow="autoplay; fullscreen; xr-spatial-tracking" 
      src="https://sketchfab.com/models/a6831716a15540d1889efb57305572f8/embed">
    </iframe>
  </div>

  <div class="container">
    <h2 style="text-align:center; margin-bottom:1em;">Aprende cómo entrenar abdomen con estos ejercicios</h2>

    <?php
    // musculo_id = 3 → abdomen
    $result = $conn->query("SELECT nombre, descripcion, video_url FROM ejercicios WHERE musculo_id = 3");

    $i = 1;
    while($row = $result->fetch_assoc()) {
        echo "<div class='exercise'>";
        echo "<h2>$i. " . htmlspecialchars($row['nombre']) . "</h2>";
        echo "<iframe src='" . htmlspecialchars($row['video_url']) . "' allowfullscreen></iframe>";
        echo "<p>" . nl2br(htmlspecialchars($row['descripcion'])) . "</p>";
        echo "</div>";
        $i++;
    }
    ?>

    <!-- Paginación -->
    <div class="pagination">
      <a href="#">&laquo;</a>
      <a href="abdomen.php" class="active">1</a>
      <a href="abdomen2.php">2</a>
      <a href="abdomen3.php">3</a>
      <a href="#">&raquo;</a>
    </div>

    <!-- Botón volver -->
    <div style="text-align:center;">
      <a href="index.php" class="volver">← Volver a la página principal</a>
    </div>
  </div>
</body>
</html>