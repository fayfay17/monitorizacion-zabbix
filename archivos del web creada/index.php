<?php
// Conexión a la base de datos MySQL en Docker
$mysqli = new mysqli('127.0.0.1', 'usuario_php', '17072001', 'websegura', 3306);
if ($mysqli->connect_errno) {
    die("❌ Error al conectar con MySQL: " . $mysqli->connect_error);
}

// Contador de visitas con MySQL
$visitas = 1;
$res = $mysqli->query("SELECT valor FROM visitas WHERE nombre='contador'");
if ($res && $row = $res->fetch_assoc()) {
    $visitas = $row['valor'] + 1;
    $mysqli->query("UPDATE visitas SET valor=$visitas WHERE nombre='contador'");
} else {
    $mysqli->query("INSERT INTO visitas (nombre, valor) VALUES ('contador', 1)");
}

$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['comentario'])) {
    $nombre = $mysqli->real_escape_string(strip_tags($_POST['nombre']));
    $comentario = $mysqli->real_escape_string(strip_tags($_POST['comentario']));
    $ip = $_SERVER['REMOTE_ADDR'];
    $agente = $_SERVER['HTTP_USER_AGENT'];

    $sql = "INSERT INTO accesos (nombre, comentario, ip, agente) 
            VALUES ('$nombre', '$comentario', '$ip', '$agente')";
    if ($mysqli->query($sql)) {
        $mensaje = "✅ Formulario recibido correctamente.";
    } else {
        $mensaje = "❌ Error al guardar: " . $mysqli->error;
    }
}

// Leer últimos accesos
$resultado = $mysqli->query("SELECT * FROM accesos ORDER BY fecha DESC LIMIT 5");
$ultimos_accesos = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Centro de Monitorización y Seguridad</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        header {
            background-color: #1c1c1c;
            width: 100%;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        h1 {
            margin: 0;
            font-size: 2.5rem;
        }
        main {
            max-width: 800px;
            text-align: center;
            padding: 40px 20px;
        }
        .alerta {
            margin-top: 30px;
            background-color: #d63031;
            padding: 20px;
            border-radius: 10px;
            font-size: 1.2rem;
            animation: parpadeo 1s infinite alternate;
        }
        @keyframes parpadeo {
            from { opacity: 1; }
            to { opacity: 0.5; }
        }
        .visitas {
            margin-top: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            font-size: 1rem;
        }
        form {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }
        input, textarea {
            padding: 10px;
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 5px;
        }
        button {
            padding: 10px 20px;
            border: none;
            background-color: #0984e3;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .mensaje {
            margin-top: 20px;
            background-color: #00b894;
            padding: 10px;
            border-radius: 5px;
        }
        .ultimos {
            margin-top: 40px;
            text-align: left;
            background-color: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
        }
        footer {
            margin-top: auto;
            padding: 10px;
            font-size: 0.8rem;
            background-color: #141414;
            width: 100%;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1>Centro de Monitorización y Seguridad</h1>
    </header>
    <main>
        <p>Bienvenido al sistema de pruebas del proyecto ASIR.</p>
        <p>Este servidor está siendo monitorizado por <strong>Zabbix</strong>, y protegido por <strong>Snort</strong>, <strong>Fail2Ban</strong> y <strong>ClamAV</strong>.</p>
        <div class="alerta">
            🔒 Actividad sospechosa será detectada y bloqueada automáticamente.
        </div>
        <div class="visitas">
            Número de visitas a esta página: <strong><?php echo $visitas; ?></strong><br>
            Tu IP es: <?php echo $_SERVER['REMOTE_ADDR']; ?> - Hora actual: <?php echo date('H:i:s'); ?>
        </div>

        <form method="POST">
            <h3>Formulario de registro de acceso</h3>
            <input type="text" name="nombre" placeholder="Tu nombre" required>
            <textarea name="comentario" placeholder="Comentario o motivo de visita" rows="4" required></textarea>
            <button type="submit">Enviar</button>
        </form>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <div class="ultimos">
            <h4>Últimos accesos registrados:</h4>
            <?php foreach ($ultimos_accesos as $linea) echo "<p>$linea</p>"; ?>
        </div>
    </main>
    <footer>
        &copy; 2025 Proyecto de Administración de Sistemas. Autor: Fayssal Khouyi
    </footer>
</body>
</html>
