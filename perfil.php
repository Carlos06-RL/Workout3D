<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: auth.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT usuario, email, edad, peso, altura FROM usuarios WHERE id=?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

// Actualizar datos del usuario
if(isset($_POST['actualizar'])){
    $nuevo_usuario = $_POST['usuario'];
    $nuevo_email = $_POST['email'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $altura = $_POST['altura'];

    $update = $conn->prepare("UPDATE usuarios SET usuario=?, email=?, edad=?, peso=?, altura=? WHERE id=?");
    $update->bind_param("ssdddi", $nuevo_usuario, $nuevo_email, $edad, $peso, $altura, $usuario_id);
    $update->execute();

    echo "<script>
        alert('✅ Perfil actualizado correctamente');
        window.location='perfil.php';
    </script>";
    exit;
}

// Obtener último progreso
$prog = $conn->prepare("SELECT fecha, peso, grasa, musculo, imc FROM progreso WHERE usuario_id=? ORDER BY fecha DESC LIMIT 1");
$prog->bind_param("i", $usuario_id);
$prog->execute();
$progreso = $prog->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Perfil</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Lato:wght@400;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #000000;
  --bg-2: #0d1b2a;
  --card: rgba(15,15,15,0.9);
  --accent: #00b4d8;
  --accent-2: #0096c7;
  --text: #f1f1f1;
  --muted: #9aa7b0;
  --border: #333;
}

/* ======== ESTILO GENERAL ======== */
body {
  background: linear-gradient(135deg, var(--bg), var(--bg-2));
  color: var(--text);
  font-family: 'Lato', 'Segoe UI', Arial, sans-serif;
  margin: 0;
  padding: 0;
  text-align: center;
  line-height: 1.5;
}

/* ======== CONTENEDOR PRINCIPAL ======== */
.perfil-container {
  max-width: 700px;
  margin: 60px auto;
  background: var(--card);
  border-radius: 14px;
  padding: 35px;
  box-shadow: 0 0 25px rgba(0,180,216,0.25);
  border: 1px solid rgba(255,255,255,0.05);
  animation: fadeIn 0.7s ease forwards;
}

/* ======== TITULOS ======== */
h2 {
  font-family: 'Oswald', sans-serif;
  color: var(--accent);
  margin-bottom: 25px;
  font-size: 1.8rem;
  letter-spacing: 0.6px;
}

/* ======== FORMULARIO ======== */
form {
  text-align: left;
  margin-top: 20px;
}

label {
  display: block;
  font-weight: 600;
  font-family: 'Lato', sans-serif;
  color: var(--muted);
  margin-bottom: 6px;
}

input {
  width: 100%;
  padding: 12px 14px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: #111;
  color: #fff;
  margin-bottom: 14px;
  font-family: 'Roboto', sans-serif;
  font-size: 0.95rem;
  transition: border-color 0.3s, box-shadow 0.3s;
}

input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 8px rgba(0,180,216,0.4);
}

/* ======== BOTONES ======== */
button {
  background: linear-gradient(90deg, var(--accent), var(--accent-2));
  border: none;
  padding: 12px 20px;
  color: #000;
  border-radius: 10px;
  font-family: 'Lato', sans-serif;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  letter-spacing: 0.4px;
}

button:hover {
  background: linear-gradient(90deg, var(--accent-2), var(--accent));
  transform: scale(1.05);
  box-shadow: 0 6px 15px rgba(0,180,216,0.3);
}

/* ======== INFORMACIÓN DE PERFIL ======== */
.perfil-info {
  margin-top: 30px;
  background: rgba(0,0,0,0.35);
  border-radius: 10px;
  padding: 18px;
  border: 1px solid rgba(255,255,255,0.04);
  box-shadow: inset 0 0 10px rgba(0,180,216,0.05);
}

.perfil-info h3 {
  font-family: 'Oswald', sans-serif;
  color: var(--accent);
  margin-bottom: 14px;
}

/* ======== ENLACE VOLVER ======== */
.volver {
  display: inline-block;
  margin-top: 25px;
  color: var(--accent);
  text-decoration: none;
  font-family: 'Lato', sans-serif;
  font-weight: 700;
  transition: color 0.3s, transform 0.3s;
}

.volver:hover {
  text-decoration: underline;
  color: var(--accent-2);
  transform: scale(1.05);
}

/* ======== TABLA ======== */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 18px;
  font-family: 'Roboto', sans-serif;
  font-size: 0.95rem;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0,0,0,0.4);
}

th, td {
  padding: 10px;
  border-bottom: 1px solid var(--border);
}

th {
  background: var(--accent-2);
  color: #000;
  font-family: 'Oswald', sans-serif;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

td {
  color: var(--text);
}

/* ======== ANIMACIÓN ======== */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ======== RESPONSIVE ======== */
@media (max-width: 700px) {
  .perfil-container {
    margin: 30px 15px;
    padding: 24px;
  }

  h2 {
    font-size: 1.5rem;
  }

  table {
    font-size: 0.85rem;
  }
}
</style>
</head>
<body>

<div class="perfil-container fade-in">
  <h2>👤 Mi Perfil</h2>

  <form method="post">
    <label>Nombre de usuario:</label>
    <input type="text" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

    <label>Edad:</label>
    <input type="number" name="edad" value="<?php echo htmlspecialchars($usuario['edad']); ?>" min="10" max="120">

    <label>Peso (kg):</label>
    <input type="number" name="peso" value="<?php echo htmlspecialchars($usuario['peso']); ?>" step="0.1">

    <label>Altura (cm):</label>
    <input type="number" name="altura" value="<?php echo htmlspecialchars($usuario['altura']); ?>" step="0.1">

    <button type="submit" name="actualizar">💾 Guardar cambios</button>
  </form>

  <?php if($progreso): ?>
  <div class="perfil-info">
    <h3>📈 Último progreso registrado</h3>
    <table>
      <tr><th>Fecha</th><td><?php echo htmlspecialchars($progreso['fecha']); ?></td></tr>
      <tr><th>Peso</th><td><?php echo htmlspecialchars($progreso['peso']); ?> kg</td></tr>
      <tr><th>Grasa corporal</th><td><?php echo htmlspecialchars($progreso['grasa']); ?> %</td></tr>
      <tr><th>Masa muscular</th><td><?php echo htmlspecialchars($progreso['musculo']); ?> %</td></tr>
      <tr><th>IMC</th><td><?php echo htmlspecialchars($progreso['imc']); ?></td></tr>
    </table>
  </div>
  <?php endif; ?>

  <a href="index.php" class="volver">⬅️ Volver al inicio</a>
</div>

</body>
</html>