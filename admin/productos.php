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
    $where = "WHERE nombre LIKE ? OR categoria LIKE ?";
}

// Preparar consulta
$query = "SELECT id, nombre, categoria, precio, descripcion FROM productos $where ORDER BY nombre";
$stmt = $conn->prepare($query);

// Ejecutar consulta
if (!empty($search)) {
    $stmt->bind_param("ss", $search, $search);
}
$stmt->execute();
$productos = $stmt->get_result();
?>

<div class="section-header">
    <h2>Gestión de Productos</h2>
    <button class="btn-new" onclick="showProductModal()">+ Nuevo Producto</button>
</div>

<div class="search-bar">
    <input type="text" id="searchProducts" placeholder="Buscar por nombre o categoría...">
    <button class="btn-new" type="button" onclick="searchProducts(document.getElementById('searchProducts').value)">Buscar</button>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($prod = $productos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $prod['id']; ?></td>
                <td>
                    <?php echo htmlspecialchars($prod['nombre']); ?>
                    <?php if ($prod['descripcion']): ?>
                        <br><small style="color: #666;"><?php echo htmlspecialchars(substr($prod['descripcion'], 0, 50)) . '...'; ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                <td>€<?php echo number_format($prod['precio'], 2); ?></td>
                <td>
                    <span class="status-badge active">Disponible</span>
                </td>
                <td class="actions">
                    <button class="btn-icon edit" onclick="window.location.href='?page=productos&edit_product=<?php echo $prod['id']; ?>'">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-icon delete" onclick="deleteProduct(<?php echo $prod['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal para crear/editar producto -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Nuevo Producto</h2>
        <form id="productForm" method="POST">
        <input type="hidden" name="producto_id" id="productId">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Categoría:</label>
                <select name="categoria">
                    <option value="Suplementos">Suplementos</option>
                    <option value="Equipamiento">Equipamiento</option>
                    <option value="Ropa">Ropa</option>
                    <option value="Accesorios">Accesorios</option>
                </select>
            </div>
            <div class="form-group">
                <label>Precio:</label>
                <input type="number" name="precio" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Imagen URL:</label>
                <input type="text" name="imagen_url" placeholder="https://...">
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('productModal')">Cancelar</button>
                <button type="submit" name="crear_producto" class="btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php
// Mostrar formulario de edición si se solicita via GET
if (isset($_GET['edit_product'])):
    $edit_pid = intval($_GET['edit_product']);
    $stmt2 = $conn->prepare("SELECT id, nombre, descripcion, precio, imagen_url, categoria FROM productos WHERE id = ?");
    $stmt2->bind_param("i", $edit_pid);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    if ($res2 && $res2->num_rows === 1) {
        $ep = $res2->fetch_assoc();
?>
<div class="section">
    <h3>Editar producto #<?php echo $ep['id']; ?></h3>
    <form method="POST" style="display:grid; gap:8px; max-width:700px;">
        <input type="hidden" name="producto_id" value="<?php echo $ep['id']; ?>">
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($ep['nombre']); ?>" required>
        <input type="text" name="categoria" value="<?php echo htmlspecialchars($ep['categoria']); ?>" required>
        <input type="text" name="precio" value="<?php echo htmlspecialchars($ep['precio']); ?>" required>
        <input type="text" name="imagen_url" value="<?php echo htmlspecialchars($ep['imagen_url']); ?>">
        <textarea name="descripcion" rows="4"><?php echo htmlspecialchars($ep['descripcion']); ?></textarea>
        <div>
            <button class="btn-new" name="editar_producto" type="submit">Guardar cambios</button>
            <a class="btn" href="?page=productos">Cancelar</a>
        </div>
    </form>
</div>
<?php }
endif;
?>

<script>
function showProductModal(){
    var form = document.getElementById('productForm');
    if(form) form.reset();
    var pid = document.getElementById('productId');
    if(pid) pid.value = '';
    var title = document.getElementById('modalTitle');
    if(title) title.innerText = 'Nuevo Producto';
    if (typeof showModal === 'function') {
        showModal('productModal');
    } else {
        // fallback: display modal directly
        var m = document.getElementById('productModal');
        if(m) m.style.display = 'block';
    }
}
</script>

<!-- usamos la función searchProducts() definida en panel_admin.php -->

<!-- Formulario oculto para eliminar producto -->
<form id="deleteProductForm" method="POST" style="display:none;">
    <input type="hidden" name="producto_id" id="deleteProductId">
    <input type="hidden" name="eliminar_producto" value="1">
</form>