<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recursos y Guías</title>
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">

<!-- ===== IMPORTAMOS LAS FUENTES ===== -->
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Lato:wght@400;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#071017;
    --card:#0f1315;
    --accent:#00b4d8;
    --accent-2:#0091c2;
    --text:#f1f5f8;
    --muted:#9aa7b0;
}

/* ======== ESTILO GENERAL ======== */
body {
    font-family: 'Lato', 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, var(--bg), #031216);
    color: var(--text);
    margin: 0;
    padding: 20px;
    text-align: center;
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ======== NAVBAR ======== */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255,255,255,0.03);
    padding: 14px 26px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
}

.navbar h1 {
    margin: 0;
    color: var(--accent);
    font-family: 'Oswald', sans-serif;
    font-weight: 700;
    letter-spacing: 0.5px;
    font-size: 1.6rem;
}

.navbar a {
    font-family: 'Lato', sans-serif;
    color: #000;
    text-decoration: none;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    padding: 9px 15px;
    border-radius: 8px;
    font-weight: 700;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.navbar a:hover {
    transform: scale(1.07);
    box-shadow: 0 0 15px rgba(0,180,216,0.5);
}

/* ======== CONTENEDOR DE TARJETAS ======== */
.container {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

/* ======== TARJETA ======== */
.card {
    background: var(--card);
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    position: relative;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,180,216,0.3);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
    background: #111;
}

.card-content {
    padding: 18px;
    flex: 1;
}

/* ======== TIPOGRAFÍA DE TARJETAS ======== */
.card h3 {
    font-family: 'Oswald', sans-serif;
    color: var(--accent);
    margin: 0 0 10px;
    font-size: 1.25rem;
    letter-spacing: 0.3px;
}

.card p {
    font-family: 'Roboto', sans-serif;
    color: var(--muted);
    font-size: 0.95rem;
    line-height: 1.6;
}

.card a {
    display: inline-block;
    margin-top: 12px;
    text-decoration: none;
    color: #000;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    padding: 9px 13px;
    border-radius: 8px;
    font-family: 'Lato', sans-serif;
    font-weight: 700;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card a:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(0,180,216,0.4);
}

/* ======== RESPONSIVE ======== */
@media (max-width: 600px) {
    .navbar {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    .navbar h1 {
        font-size: 1.3rem;
    }

    .card img {
        height: 160px;
    }
}
</style>

</head>
<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <h1>📚 Recursos y Guías</h1>
    <a href="index.php">⬅️ Volver al Inicio</a>
</div>

<!-- ===== CONTENIDO ===== -->
<div class="container">
    <div class="card">
        <img src="https://images.unsplash.com/photo-1605296867304-46d5465a13f1?auto=format&fit=crop&w=1200&q=80" alt="Entrenamiento fuerza">
        <div class="card-content">
            <h3>🏋️ Entrenamiento de fuerza</h3>
            <p>Aprende los fundamentos del entrenamiento de fuerza, cómo planificar tus rutinas y aumentar tu rendimiento progresivamente.</p>
            <a href="https://www.myprotein.es/thezone/entrenamiento/guia-entrenamiento-de-fuerza/" target="_blank">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="https://e-quironsalud.es/1630-large_default/programa-de-nutricion-deportiva.webp" alt="Nutrición deportiva">
        <div class="card-content">
            <h3>🥗 Nutrición deportiva</h3>
            <p>Descubre cómo estructurar tu alimentación para ganar músculo, perder grasa y mantener un equilibrio energético adecuado.</p>
            <a href="https://fisiopou.es/nutricion-deportiva-mejora-tu-rendimiento-guia/?utm_source=chatgpt.com" target="_blank">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="https://atopedegym.com/wp-content/uploads/2022/11/hombre-recuperandose-despues-del-gimnasio.jpg.webp" alt="Descanso muscular">
        <div class="card-content">
            <h3>😴 Recuperación y descanso</h3>
            <p>El descanso es esencial para el crecimiento muscular. Aprende cómo mejorar tu recuperación y calidad del sueño.</p>
            <a href="https://atopedegym.com/recuperacion-muscular-entrenamiento/" target="_blank">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="https://www.myprotein.es/images?url=https://blogscdn.thehut.net/app/uploads/sites/450/2023/03/proper-form-feature_1677597874_1677683667.jpg&auto=avif&width=1200&fit=crop" alt="Técnica correcta">
        <div class="card-content">
            <h3>💪 Técnica y seguridad</h3>
            <p>Ejecuta correctamente cada ejercicio para evitar lesiones y mejorar tus resultados durante los entrenamientos.</p>
            <a href="https://www.myprotein.es/thezone/entrenamiento/tecnica-de-los-ejercicios/" target="_blank">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="https://static01.nyt.com/images/2022/01/25/well/04exercise-motivation1-esp-1/04exercise-motivation1-superJumbo.jpg?quality=75&auto=webp" alt="Motivación deportiva">
        <div class="card-content">
            <h3>🔥 Motivación y constancia</h3>
            <p>Aprende a mantener la motivación y cómo superar los momentos de desánimo durante tus entrenamientos.</p>
            <a href="https://www.nytimes.com/es/2022/01/27/espanol/ejercicio-motivacion.html" target="_blank">Leer más</a>
        </div>
    </div>
</div>

</body>
</html>