<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 | Workout 3D</title>
<style>
  :root {
    --bg-dark: #000000;
    --bg-gradient: #0d1b2a;
    --accent: #00b4d8;
    --accent-2: #0077b6;
    --text: #f1f1f1;
  }

  body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, var(--bg-dark), var(--bg-gradient));
    color: var(--text);
    font-family: 'Segoe UI', Arial, sans-serif;
    overflow: hidden;
  }

  .error-container {
    text-align: center;
    padding: 40px;
    background: rgba(15, 15, 15, 0.9);
    border-radius: 20px;
    box-shadow: 0 0 40px rgba(0, 180, 216, 0.4);
    animation: fadeIn 1s ease-in;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
  }

  .error-code {
    font-size: 120px;
    font-weight: bold;
    color: var(--accent);
    text-shadow: 0 0 25px var(--accent-2);
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 15px;
    position: relative;
  }

  /* ===== PESA OLÍMPICA MEJORADA ===== */
  .barbell {
    position: relative;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #00b4d8, #023e8a);
    box-shadow: inset -10px -10px 25px rgba(0, 0, 0, 0.6),
                0 0 25px rgba(0,180,216,0.7),
                0 0 80px rgba(0,180,216,0.3);
    animation: fall 1.4s ease-out forwards, spin 8s linear infinite;
  }

  .barbell::after {
    /* Anillos interiores */
    content: "";
    position: absolute;
    inset: 15px;
    border: 5px solid rgba(255,255,255,0.2);
    border-radius: 50%;
    box-shadow: inset 0 0 10px rgba(0,180,216,0.6);
  }

  .inner {
    position: absolute;
    width: 35px;
    height: 35px;
    background: #0a192f;
    border-radius: 50%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    box-shadow: inset 0 0 8px rgba(0,180,216,0.6);
  }

  /* ===== Animaciones ===== */
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  @keyframes fall {
    0% {
      transform: translateY(-300px) scale(1.2) rotate(0deg);
      opacity: 0;
    }
    70% {
      transform: translateY(20px) scale(1) rotate(10deg);
      opacity: 1;
    }
    85% {
      transform: translateY(-15px) rotate(-5deg);
    }
    100% {
      transform: translateY(0) rotate(0deg);
    }
  }

  .error-text {
    font-size: 20px;
    color: #b0bec5;
    margin-top: 25px;
  }

  a.button {
    display: inline-block;
    margin-top: 30px;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: bold;
    color: #000;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 0 15px rgba(0,180,216,0.5);
    transition: all 0.3s;
  }

  a.button:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, var(--accent-2), var(--accent));
  }

  .footer {
    font-size: 14px;
    color: #6c757d;
    margin-top: 25px;
  }
</style>
</head>
<body>

<div class="error-container">
  <div class="error-code">
    <span>4</span>
    <div class="barbell">
      <div class="inner"></div>
    </div>
    <span>4</span>
  </div>

  <p class="error-text">
    💪 ¡Oops! Parece que esta página no ha terminado su entrenamiento.<br>
    Prueba volver al inicio y sigue levantando tu progreso.
  </p>

  <a href="index.php" class="button">🏠 Volver al gimnasio</a>

  <div class="footer">
    Workout 3D © 2025 — Fuerza, foco y constancia
  </div>
</div>

</body>
</html>