<?php
include("conexion.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicios para Bíceps</title>
  <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
<style>
/* ======== FUENTES CORPORATIVAS ======== */
@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Lato:wght@400;700&family=Roboto:wght@300;400;500&display=swap');

/* ======== VARIABLES DE COLOR ======== */
:root {
  --bg: #121212;
  --panel: #1e1e1e;
  --accent: #00b4d8;
  --accent-2: #00C896;
  --text: #f1f1f1;
  --muted: #9aa7b0;
  --danger: #E63946;
}

/* ======== ESTILO GENERAL ======== */
body {
  font-family: 'Lato', 'Segoe UI', Arial, sans-serif;
  background: var(--bg);
  color: var(--text);
  margin: 0;
  padding: 0;
  line-height: 1.6;
  overflow-x: hidden;
}

/* ======== HEADER ======== */
header {
  background: linear-gradient(90deg, var(--accent), var(--accent-2));
  padding: 1.8em;
  text-align: center;
  box-shadow: 0 2px 15px rgba(0,0,0,0.6);
}

header h1 {
  margin: 0;
  font-family: 'Oswald', sans-serif;
  font-size: 2.2em;
  letter-spacing: 0.5px;
  color: #fff;
  text-transform: uppercase;
  text-shadow: 0 2px 10px rgba(0,0,0,0.5);
}

/* ======== MODELO 3D EMBED ======== */
.embed-3d {
  width: 100%;
  height: 70vh;
  background: #181818;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px 0;
}

.embed-3d iframe {
  width: 90%;
  height: 90%;
  border: none;
  border-radius: 14px;
  box-shadow: 0px 10px 30px rgba(0,0,0,0.8);
  transition: all 0.4s ease;
}

/* ✨ Efecto hover iluminado sobre los modelos 3D */
.embed-3d iframe:hover {
  box-shadow: 0 0 40px rgba(0,180,216,0.7), 0 0 80px rgba(0,200,150,0.5);
  transform: scale(1.03);
}

/* ======== CONTENEDOR GENERAL ======== */
.container {
  max-width: 1100px;
  margin: 3em auto;
  padding: 0 1.5em;
}

/* ======== BLOQUE DE EJERCICIO ======== */
.exercise {
  background: var(--panel);
  padding: 1.8em;
  margin-bottom: 2.5em;
  border-radius: 14px;
  box-shadow: 0 6px 25px rgba(0,0,0,0.6);
  border: 1px solid rgba(255,255,255,0.05);
  animation: fadeIn 0.7s ease forwards;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.exercise:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 35px rgba(0,180,216,0.3);
}

.exercise h2 {
  font-family: 'Oswald', sans-serif;
  color: var(--accent);
  margin-bottom: 0.6em;
  font-size: 1.6rem;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

.exercise iframe {
  width: 100%;
  height: 320px;
  border-radius: 10px;
  margin-bottom: 1em;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 4px 20px rgba(0,180,216,0.25);
  transition: all 0.4s ease;
}

/* ✨ Iluminación al pasar por encima del vídeo */
.exercise iframe:hover {
  box-shadow: 0 0 25px rgba(0,180,216,0.8), 0 0 50px rgba(0,200,150,0.5);
  transform: scale(1.02);
}

.exercise p {
  text-align: justify;
  max-width: 750px;
  margin: 0 auto;
  font-family: 'Roboto', sans-serif;
  font-size: 1rem;
  color: var(--muted);
  line-height: 1.7;
}

/* ======== PAGINACIÓN ======== */
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 2.5em;
  gap: 6px;
}

.pagination a {
  color: var(--accent);
  padding: 8px 14px;
  text-decoration: none;
  border: 1px solid var(--accent);
  border-radius: 6px;
  font-family: 'Lato', sans-serif;
  font-weight: 600;
  transition: all 0.3s ease;
}

.pagination a.active {
  background: var(--accent);
  color: #000;
  font-weight: bold;
}

.pagination a:hover {
  background: var(--accent-2);
  color: #000;
  transform: scale(1.05);
  box-shadow: 0 0 10px rgba(0,180,216,0.5);
}

/* ======== BOTÓN VOLVER ======== */
a.volver {
  display: inline-block;
  margin: 2em auto;
  padding: 0.9em 1.7em;
  background: linear-gradient(90deg, var(--accent), var(--accent-2));
  color: #000;
  text-decoration: none;
  border-radius: 10px;
  font-family: 'Lato', sans-serif;
  font-weight: 700;
  transition: 0.3s ease;
  box-shadow: 0 4px 15px rgba(0,180,216,0.25);
}

a.volver:hover {
  background: linear-gradient(90deg, var(--accent-2), var(--accent));
  transform: scale(1.07);
  box-shadow: 0 6px 20px rgba(0,180,216,0.35);
}

/* ======== ANIMACIONES ======== */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ======== RESPONSIVO ======== */
@media (max-width: 768px) {
  header h1 { font-size: 1.7em; }
  .embed-3d iframe { width: 95%; height: 85%; }
  .exercise iframe { height: 240px; }
  .container { padding: 0 1em; }
  .exercise h2 { font-size: 1.3rem; }
}
</style>
</head>
<body>
  <header>
    <h1>Ejercicios para Bíceps</h1>
  </header>

  <!-- Modelo 3D -->
  <div class="embed-3d">
    <iframe 
      title="Biceps Brachii Ver2" 
      allowfullscreen 
      mozallowfullscreen="true" 
      webkitallowfullscreen="true" 
      allow="autoplay; fullscreen; xr-spatial-tracking"
      src="https://sketchfab.com/models/91cf45e3cf8b490f96caa34d994c545b/embed">
    </iframe>
  </div>

  <div class="container">
    <h2 style="text-align:center; margin-bottom:1em;">Aprende cómo entrenar bíceps con estos ejercicios</h2>

    <?php
    // musculo_id = 1 → bíceps
    $result = $conn->query("SELECT nombre, descripcion, video_url FROM ejercicios WHERE musculo_id = 1");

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
      <a href="biceps.php" class="active">1</a>
      <a href="biceps2.php">2</a>
      <a href="biceps3.php">3</a>
      <a href="#">&raquo;</a>
    </div>

    <div style="text-align:center;">
      <a href="index.php" class="volver">← Volver a la pagina principal</a>
    </div>
  </div>
</body>
</html>
