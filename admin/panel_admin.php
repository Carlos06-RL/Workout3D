<?php
require_once __DIR__ . '/../conexion.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}

// Determinar la página activa
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Procesar las acciones POST antes de incluir las páginas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear_usuario']) || isset($_POST['editar_usuario']) || isset($_POST['eliminar_usuario'])) {
        $page = 'usuarios';
    } elseif (isset($_POST['crear_producto']) || isset($_POST['editar_producto']) || isset($_POST['eliminar_producto'])) {
        $page = 'productos';
    }
}
// Crear usuario
if (isset($_POST['crear_usuario'])) {
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? intval($_POST['edad']) : null;
    $peso = isset($_POST['peso']) && $_POST['peso'] !== '' ? floatval($_POST['peso']) : null;
    $altura = isset($_POST['altura']) && $_POST['altura'] !== '' ? floatval($_POST['altura']) : null;
    if ($usuario !== '' && $email !== '' && $password !== '') {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        // Insertar incluyendo edad, peso y altura si se proporcionan
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, email, password, edad, peso, altura) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssidd", $usuario, $email, $password_hash, $edad, $peso, $altura);
        $stmt->execute();
    }
}

// Editar usuario
if (isset($_POST['editar_usuario'])) {
    $id = intval($_POST['usuario_id']);
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? intval($_POST['edad']) : null;
    $peso = isset($_POST['peso']) && $_POST['peso'] !== '' ? floatval($_POST['peso']) : null;
    $altura = isset($_POST['altura']) && $_POST['altura'] !== '' ? floatval($_POST['altura']) : null;
    if (!empty($_POST['password'])) {
        $password_hash = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, email = ?, password = ?, edad = ?, peso = ?, altura = ? WHERE id = ?");
        $stmt->bind_param("sssiddi", $usuario, $email, $password_hash, $edad, $peso, $altura, $id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, email = ?, edad = ?, peso = ?, altura = ? WHERE id = ?");
        $stmt->bind_param("ssiddi", $usuario, $email, $edad, $peso, $altura, $id);
    }
    $stmt->execute();
}

// Eliminar usuario
if (isset($_POST['eliminar_usuario'])) {
  $usuario_id = intval($_POST['usuario_id']);
  $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
  $stmt->bind_param("i", $usuario_id);
  $stmt->execute();
}

// Reset password handler removed; password edits are done via the editar_usuario flow

// Crear producto
if (isset($_POST['crear_producto'])) {
  $nombre = trim($_POST['nombre']);
  $descripcion = trim($_POST['descripcion']);
  $precio = floatval($_POST['precio']);
  $imagen = trim($_POST['imagen_url']);
  $categoria = trim($_POST['categoria']);
  if ($nombre !== '' && is_numeric($precio)) {
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen_url, categoria) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $nombre, $descripcion, $precio, $imagen, $categoria);
    $stmt->execute();
  }
}

// Editar producto
if (isset($_POST['editar_producto'])) {
  $id = intval($_POST['producto_id']);
  $nombre = trim($_POST['nombre']);
  $descripcion = trim($_POST['descripcion']);
  $precio = floatval($_POST['precio']);
  $imagen = trim($_POST['imagen_url']);
  $categoria = trim($_POST['categoria']);
  $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, imagen_url = ?, categoria = ? WHERE id = ?");
  $stmt->bind_param("ssdssi", $nombre, $descripcion, $precio, $imagen, $categoria, $id);
  $stmt->execute();
}

// Eliminar producto
if (isset($_POST['eliminar_producto'])) {
  $producto_id = intval($_POST['producto_id']);
  $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
  $stmt->bind_param("i", $producto_id);
  $stmt->execute();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Workout 3D</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00b4d8;
            --secondary-color: #0091c2;
            --dark-bg: #0f1416;
            --card-bg: rgba(20,20,20,0.95);
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --text-light: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            font-family: 'Lato', sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header & Navigation */
        .top-bar {
            background: rgba(0,0,0,0.2);
            padding: 15px 0;
            margin-bottom: 30px;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-tabs {
            display: flex;
            gap: 20px;
        }

        .nav-tab {
            color: var(--text-light);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-tab:hover {
            background: rgba(0,180,216,0.1);
        }

        .nav-tab.active {
            background: var(--primary-color);
            color: #000;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,180,216,0.1);
            border-radius: 50%;
        }

        .stat-info h3 {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
            background: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: rgba(0,180,216,0.1);
            color: var(--primary-color);
            font-weight: bold;
            text-align: left;
            padding: 12px;
        }

        .data-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .data-table tr:hover {
            background: rgba(0,180,216,0.05);
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.85rem;
        }

        .status-badge.active {
            background: rgba(40,167,69,0.2);
            color: #28a745;
        }

        .status-badge.inactive {
            background: rgba(220,53,69,0.2);
            color: #dc3545;
        }

        /* Buttons */
        .btn-new {
            background: var(--success);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 4px;
        }

        /* Botón amarillo (editar) un poco más grande */
        .btn-icon.edit {
            background: var(--warning);
            color: #000;
            width: 44px;
            height: 40px;
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-icon.delete {
            background: var(--danger);
            color: white;
        }

        /* Search Bar */
        .search-bar {
            margin: 20px 0;
        }

        .search-bar input {
            width: 100%;
            padding: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 5px;
            background: rgba(255,255,255,0.05);
            color: white;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Modals */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
        }

        .modal-content {
            background: var(--card-bg);
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        /* Forms */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 4px;
            background: rgba(255,255,255,0.05);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-tabs {
                flex-wrap: wrap;
            }

            .nav-tab {
                width: 100%;
                text-align: center;
            }

            .stat-card {
                flex-direction: column;
                text-align: center;
            }

            .actions {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .btn-icon {
                width: 100%;
                margin: 2px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <div class="top-bar">
        <div class="nav-container">
            <a href="#" class="logo">Workout 3D</a>
            <div class="nav-tabs">
                <a href="?page=dashboard" class="nav-tab <?php echo $page === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                <a href="?page=usuarios" class="nav-tab <?php echo $page === 'usuarios' ? 'active' : ''; ?>">Usuarios</a>
                <a href="?page=productos" class="nav-tab <?php echo $page === 'productos' ? 'active' : ''; ?>">Productos</a>
                <a href="logout_admin.php" class="nav-tab">Cerrar sesión</a>
            </div>
        </div>
    </div>

    <div class="container">
        <?php
        // Definir constante para control de acceso
        define('ACCESO_PERMITIDO', true);

        // Incluir la página correspondiente
        switch($page) {
            case 'dashboard':
                include 'dashboard.php';
                break;
            case 'usuarios':
                include 'usuarios.php';
                break;
            case 'productos':
                include 'productos.php';
                break;
            default:
                include 'dashboard.php';
        }
        ?>
    </div>

    <script>
    // Funciones de búsqueda
    function searchUsers(query) {
        window.location.href = '?page=usuarios&search=' + encodeURIComponent(query);
    }

    function searchProducts(query) {
        window.location.href = '?page=productos&search=' + encodeURIComponent(query);
    }

    // Funciones de modal
    function showModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    // Edición
    function editUser(id) {
        showModal('userModal');
        // Aquí iría el código para cargar los datos del usuario
    }

    function editProduct(id) {
        showModal('productModal');
        // Aquí iría el código para cargar los datos del producto
    }

    // Eliminación
    function deleteUser(id) {
        if (confirm('¿Estás seguro de que quieres eliminar este usuario?')) {
            document.getElementById('deleteUserId').value = id;
            document.getElementById('deleteUserForm').submit();
        }
    }

    function deleteProduct(id) {
        if (confirm('¿Estás seguro de que quieres eliminar este producto?')) {
            document.getElementById('deleteProductId').value = id;
            document.getElementById('deleteProductForm').submit();
        }
    }

    // Cerrar modales con la X
    document.querySelectorAll('.close').forEach(function(closeBtn) {
        closeBtn.onclick = function() {
            this.closest('.modal').style.display = 'none';
        }
    });

    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
    </script>
</body>
</html>