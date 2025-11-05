<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// ===== ELIMINAR PROGRESO =====
if(isset($_GET['eliminar'])){
    $id = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM progreso WHERE id=? AND usuario_id=?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();

    echo "<script>
        alert('🗑️ Registro de progreso eliminado correctamente');
        window.location='progreso.php';
    </script>";
    exit;
}

// ===== INSERTAR NUEVO PROGRESO =====
if(isset($_POST['guardar_progreso'])){
    $peso = $_POST['peso'] ?? null;
    $grasa = $_POST['grasa'] ?? null;
    $musculo = $_POST['musculo'] ?? null;
    $imc = $_POST['imc'] ?? null;
    $observaciones = $_POST['observaciones'] ?? '';

    $stmt = $conn->prepare("INSERT INTO progreso (usuario_id, peso, grasa, musculo, imc, observaciones) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("idddds", $usuario_id, $peso, $grasa, $musculo, $imc, $observaciones);
    $stmt->execute();

    echo "<script>
        alert('✅ Progreso guardado correctamente');
        window.location='progreso.php';
    </script>";
    exit;
}

// ===== CONSULTAR PROGRESOS =====
$stmt = $conn->prepare("SELECT * FROM progreso WHERE usuario_id=? ORDER BY fecha DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Lato:wght@400;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<title>Mi Progreso</title>
<style>
:root {
    --bg: #0d1b2a;
    --card: #1a1a1a;
    --accent: #00b4d8;
    --accent-2: #0096c7;
    --danger: #e63946;
    --text: #f1f1f1;
}

/* ======== ESTILO GENERAL ======== */
body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Lato', 'Segoe UI', Arial, sans-serif;
    text-align: center;
    margin: 0;
    padding: 20px;
    line-height: 1.5;
}

h2 {
    font-family: 'Oswald', sans-serif;
    color: var(--accent);
    font-size: 1.8rem;
    letter-spacing: 0.5px;
    margin-top: 10px;
}

/* ======== FORMULARIO ======== */
form {
    background: var(--card);
    padding: 25px;
    border-radius: 12px;
    width: 80%;
    max-width: 600px;
    margin: 25px auto;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,255,255,0.05);
}

input,
textarea {
    width: 100%;
    padding: 10px 12px;
    margin: 8px 0 14px;
    border-radius: 8px;
    border: 1px solid #333;
    background: #111;
    color: #fff;
    font-family: 'Roboto', sans-serif;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

input:focus,
textarea:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 8px rgba(0,180,216,0.5);
}

/* ======== BOTONES ======== */
button {
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    color: #000;
    font-family: 'Lato', sans-serif;
    font-weight: 700;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,180,216,0.3);
}

/* ======== TABLAS ======== */
table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    font-family: 'Roboto', sans-serif;
    box-shadow: 0 8px 25px rgba(0,0,0,0.5);
}

th, td {
    padding: 12px;
    border: 1px solid #444;
}

th {
    background: var(--accent-2);
    color: #000;
    font-family: 'Oswald', sans-serif;
    font-size: 1.05rem;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

tr:nth-child(even) {
    background: #1e1e1e;
}

td {
    font-size: 0.95rem;
    color: var(--text);
}

/* ======== BOTÓN ELIMINAR ======== */
.btn-eliminar {
    background: var(--danger);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 6px 10px;
    cursor: pointer;
    font-weight: 700;
    font-family: 'Lato', sans-serif;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-eliminar:hover {
    background: #c62828;
    transform: scale(1.05);
}

/* ======== BOTÓN VOLVER ======== */
.btn-volver {
    position: fixed;
    top: 20px;
    left: 20px;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    color: #000;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-family: 'Lato', sans-serif;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 15px rgba(0,0,0,0.4);
}

.btn-volver:hover {
    background: linear-gradient(90deg, var(--accent-2), var(--accent));
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,180,216,0.3);
}

/* ======== RESPONSIVE ======== */
@media (max-width: 700px) {
    form {
        width: 95%;
        padding: 18px;
    }

    table {
        width: 100%;
        font-size: 0.85rem;
    }

    th, td {
        padding: 8px;
    }

    .btn-volver {
        top: 10px;
        left: 10px;
        padding: 8px 14px;
    }
}
</style>

</head>
<body>

<!-- Botón para volver al inicio -->
<a href="index.php"><button class="btn-volver">🏠 Volver al inicio</button></a>

<h2>📊 Registro de Progreso</h2>

<form method="post">
    <label>Peso (kg):</label>
    <input type="number" name="peso" step="0.1" required>

    <label>Grasa corporal (%):</label>
    <input type="number" name="grasa" step="0.1">

    <label>Masa muscular (%):</label>
    <input type="number" name="musculo" step="0.1">

    <label>IMC (opcional):</label>
    <input type="number" name="imc" step="0.1">

    <label>Observaciones:</label>
    <textarea name="observaciones" rows="2" placeholder="Ej: Semana intensa, dieta baja en calorías..."></textarea>

    <button type="submit" name="guardar_progreso">💾 Guardar Progreso</button>
</form>

<h3>Historial</h3>
<table>
<tr>
    <th>Fecha</th>
    <th>Peso</th>
    <th>Grasa (%)</th>
    <th>Músculo (%)</th>
    <th>IMC</th>
    <th>Notas</th>
    <th>Acciones</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['fecha']); ?></td>
    <td><?php echo htmlspecialchars($row['peso']); ?></td>
    <td><?php echo htmlspecialchars($row['grasa']); ?></td>
    <td><?php echo htmlspecialchars($row['musculo']); ?></td>
    <td><?php echo htmlspecialchars($row['imc']); ?></td>
    <td><?php echo htmlspecialchars($row['observaciones']); ?></td>
    <td>
        <form method="get" onsubmit="return confirm('¿Seguro que deseas eliminar este registro?');" style="display:inline;">
            <input type="hidden" name="eliminar" value="<?php echo $row['id']; ?>">
            <button type="submit" class="btn-eliminar">🗑️</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>