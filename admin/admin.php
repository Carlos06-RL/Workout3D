<?php
require_once __DIR__ . '/../conexion.php';
session_start();

$mensaje = "";

// Si ya inició sesión como admin, redirigir al panel
if (isset($_SESSION['usuario']) && $_SESSION['usuario'] === 'admin') {
    header("Location: panel_admin.php");
    exit();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    // Buscar en la tabla administradores
    $stmt = $conn->prepare("SELECT id, usuario, password FROM administradores WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows === 1) {
        $admin = $resultado->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            // Guardar sesión
            $_SESSION['usuario'] = $admin['usuario'];
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: panel_admin.php");
            exit();
        } else {
            $mensaje = "❌ Contraseña incorrecta.";
        }
    } else {
        $mensaje = "❌ Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acceso Administrador - Workout 3D</title>
<style>
body {
  margin: 0;
  font-family: 'Lato', sans-serif;
  background: linear-gradient(135deg, #000000, #0d1b2a);
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  background: rgba(20, 20, 20, 0.95);
  padding: 40px 35px;
  border-radius: 16px;
  box-shadow: 0 0 30px rgba(0, 180, 216, 0.5);
  width: 400px;
  text-align: center;
}

h1 {
  font-family: 'Oswald', sans-serif;
  color: #00b4d8;
  margin-bottom: 20px;
}

label {
  display: block;
  text-align: left;
  margin: 10px 0 6px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 12px;
  margin-bottom: 18px;
  border-radius: 8px;
  border: 1px solid #555;
  background-color: #222;
  color: #fff;
  transition: all 0.3s;
}

input:focus {
  outline: none;
  border-color: #00b4d8;
  box-shadow: 0 0 8px #00b4d8;
}

button {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(90deg, #00b4d8, #0091c2);
  color: #000;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
  margin-top: 10px;
}

button:hover {
  background: linear-gradient(90deg, #0091c2, #00b4d8);
  transform: scale(1.03);
}

.mensaje {
  color: #E63946;
  margin-bottom: 10px;
  font-weight: bold;
}
</style>
</head>
<body>
  <div class="container">
    <h1>Acceso Administrador</h1>
    <?php if(!empty($mensaje)) echo "<div class='mensaje'>$mensaje</div>"; ?>
    <form method="POST" action="">
      <label>Usuario:</label>
      <input type="text" name="usuario" required>

      <label>Contraseña:</label>
      <input type="password" name="password" required>

      <button type="submit">Iniciar sesión</button>
    </form>
  </div>
</body>
</html>