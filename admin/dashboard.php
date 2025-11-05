<?php
require_once __DIR__ . '/../conexion.php';

// Protección mínima: asegúrate de que el admin está logueado en tu flujo real
// if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin.php'); exit; }

// 1) Unidades vendidas (suma de cantidades en compra_detalles)
$unidades_vendidas = 0;
$res = $conn->query("SELECT SUM(cantidad) as total_unidades FROM compra_detalles");
if ($res) {
    $r = $res->fetch_assoc();
    $unidades_vendidas = (int)($r['total_unidades'] ?? 0);
}

// 2) AOV (Average Order Value) últimos 30 días
$aov = 0.0;
$res = $conn->query("SELECT AVG(total) as aov FROM compras WHERE fecha_compra >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
if ($res) {
    $r = $res->fetch_assoc();
    $aov = (float)($r['aov'] ?? 0.0);
}

// 3) Top 5 productos por unidades + ingresos
$top_products = [];
$sql = "SELECT p.id, p.nombre, p.categoria, SUM(cd.cantidad) as unidades, SUM(cd.subtotal) as ingresos
        FROM compra_detalles cd
        JOIN productos p ON cd.producto_id = p.id
        GROUP BY p.id
        ORDER BY unidades DESC
        LIMIT 5";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $top_products[] = $row;
    }
}

// 4) Valor del catálogo (suma de precios de productos)
$valor_inventario = 0.0;
$res = $conn->query("SELECT SUM(precio) as valor FROM productos");
if ($res) {
    $r = $res->fetch_assoc();
    $valor_inventario = (float)($r['valor'] ?? 0.0);
}

// 5) Actividad reciente (últimas 5 compras)
$actividad = $conn->query(
    "SELECT u.usuario, c.fecha_compra as fecha, c.total as total
     FROM compras c
     JOIN usuarios u ON c.usuario_id = u.id
     ORDER BY c.fecha_compra DESC
     LIMIT 5"
);
?>

<div class="dashboard-grid" style="margin-top:20px">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="stat-info">
            <h3>Unidades Vendidas</h3>
            <div class="stat-number"><?php echo number_format($unidades_vendidas); ?></div>
            <small>Total unidades vendidas</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <h3>Ticket Medio (30d)</h3>
            <div class="stat-number">€<?php echo number_format($aov, 2); ?></div>
            <small>Average Order Value últimos 30 días</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-tags"></i></div>
        <div class="stat-info">
            <h3>Valor catálogo</h3>
            <div class="stat-number">€<?php echo number_format($valor_inventario, 2); ?></div>
            <small>Precio total catálogo</small>
        </div>
    </div>
</div>

<!-- Tabla Top 5 productos -->
<div class="table-responsive" style="margin-top:18px">
    <div class="section-header"><h2>Top 5 productos (unidades)</h2></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Unidades</th>
                <th>Ingresos</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($top_products) === 0): ?>
                <tr><td colspan="4">No hay datos de ventas</td></tr>
            <?php else: foreach ($top_products as $tp): ?>
                <tr>
                    <td><?php echo htmlspecialchars($tp['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($tp['categoria']); ?></td>
                    <td><?php echo number_format($tp['unidades']); ?></td>
                    <td>€<?php echo number_format($tp['ingresos'], 2); ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Actividad Reciente -->
<div class="table-responsive" style="margin-top:18px">
    <div class="section-header"><h2>Actividad Reciente</h2></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Acción</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($actividad) {
                while ($row = $actividad->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                <td>Realizó una compra por €<?php echo number_format($row['total'], 2); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?></td>
                <td><span class="status-badge active">Completada</span></td>
            </tr>
            <?php
                endwhile;
            } else {
                echo "<tr><td colspan='4'>No hay actividad reciente</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
