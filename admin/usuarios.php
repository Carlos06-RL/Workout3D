<?php
if (!defined('ACCESO_PERMITIDO')) {
    // Prevenir acceso directo al archivo
    header("HTTP/1.0 403 Forbidden");
    exit;
}

// No necesitamos require 'conexion.php' aquí porque ya está incluido en panel_admin.php

// Procesar búsqueda
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
if (!empty($search)) {
    $search = '%' . $search . '%';
    $where = "WHERE usuario LIKE ? OR email LIKE ?";
}

// Preparar consulta (incluimos password hashed para mostrar/revelar)
$query = "SELECT id, usuario, email, fecha_registro, password FROM usuarios $where ORDER BY fecha_registro DESC";
$stmt = $conn->prepare($query);

// Ejecutar consulta
if (!empty($search)) {
    $stmt->bind_param("ss", $search, $search);
}
$stmt->execute();
$usuarios = $stmt->get_result();
?>

<div class="section-header">
    <h2>Gestión de Usuarios</h2>
    <button class="btn-new" onclick="showUserModal()">+ Nuevo Usuario</button>
</div>

<div class="search-bar">
    <input type="text" id="searchUsers" placeholder="Buscar por nombre o email...">
    <button class="btn-new" type="button" onclick="searchUsers(document.getElementById('searchUsers').value)">Buscar</button>
</div>

<!-- Modal para crear usuario (se abre con el botón "+ Nuevo Usuario") -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="userModalTitle">Nuevo Usuario</h2>
        <form id="userForm" method="POST">
            <input type="hidden" name="usuario_id" id="usuarioId">
            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="usuario" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Edad:</label>
                <input type="number" name="edad">
            </div>
            <div class="form-group">
                <label>Peso (kg):</label>
                <input type="number" step="0.1" name="peso">
            </div>
            <div class="form-group">
                <label>Altura (cm):</label>
                <input type="number" step="0.1" name="altura">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('userModal')">Cancelar</button>
                <button type="submit" name="crear_usuario" class="btn-primary">Crear usuario</button>
            </div>
        </form>
    </div>
</div>

<script>
function showUserModal(){
    var form = document.getElementById('userForm');
    if(form) form.reset();
    var uid = document.getElementById('usuarioId');
    if(uid) uid.value = '';
    var title = document.getElementById('userModalTitle');
    if(title) title.innerText = 'Nuevo Usuario';
    if (typeof showModal === 'function') {
        showModal('userModal');
    } else {
        var m = document.getElementById('userModal');
        if(m) m.style.display = 'block';
    }
}
</script>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Contraseña</th>
                <th>Fecha Registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['usuario']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['password']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($user['fecha_registro'])); ?></td>
                <td>
                    <span class="status-badge active">Activo</span>
                </td>
                <td class="actions">
                    <a class="btn-icon edit" href="?page=usuarios&edit_user=<?php echo $user['id']; ?>">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button class="btn-icon delete" onclick="if(confirm('¿Eliminar usuario?')){ document.getElementById('deleteUserId').value=<?php echo $user['id']; ?>; document.getElementById('deleteUserForm').submit(); }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- No JS local; usamos searchUsers() definido en panel_admin.php -->



<!-- Formulario edición (cuando se solicita) -->
<?php if (isset($_GET['edit_user'])):
    $edit_id = intval($_GET['edit_user']);
    $stmt = $conn->prepare("SELECT id, usuario, email, edad, peso, altura FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $eu = $res->fetch_assoc();
?>
<div class="section">
    <h3>Editar usuario #<?php echo $eu['id']; ?></h3>
    <form method="POST" style="display:grid; gap:8px; max-width:600px;">
        <input type="hidden" name="usuario_id" value="<?php echo $eu['id']; ?>">
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($eu['usuario']); ?>" required>
        <input type="email" name="email" value="<?php echo htmlspecialchars($eu['email']); ?>" required>
        <input type="password" name="password" placeholder="Nueva contraseña (dejar vacío para mantener)">
        <input type="number" name="edad" value="<?php echo htmlspecialchars($eu['edad']); ?>" placeholder="Edad">
        <input type="number" step="0.1" name="peso" value="<?php echo htmlspecialchars($eu['peso']); ?>" placeholder="Peso (kg)">
        <input type="number" step="0.1" name="altura" value="<?php echo htmlspecialchars($eu['altura']); ?>" placeholder="Altura (cm)">
        <div>
            <button class="btn-new" name="editar_usuario" type="submit">Guardar cambios</button>
            <a class="btn" href="?page=usuarios">Cancelar</a>
        </div>
    </form>
</div>
<?php }
endif; ?>

<!-- Reset password UI removed per request; use editar usuario -->

<!-- Formulario oculto para eliminar -->
<form id="deleteUserForm" method="POST" style="display: none;">
    <input type="hidden" name="usuario_id" id="deleteUserId">
    <input type="hidden" name="eliminar_usuario" value="1">
</form>