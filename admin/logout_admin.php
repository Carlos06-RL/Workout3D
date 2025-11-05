<?php
session_start();
// Sólo cerrar sesión del admin y redirigir
if (isset($_SESSION['usuario']) || isset($_SESSION['admin_id'])) {
    unset($_SESSION['usuario']);
    unset($_SESSION['admin_id']);
}
// destruir resto de sesión si existe
session_destroy();
header('Location: admin.php');
exit();
?>
