<?php
// ============================================================
//  enviar.php  —  Recibe la encuesta y guarda en MySQL
//  EDITA los 4 valores de configuración de abajo
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ── CONFIGURACIÓN ── Cámbiala por tus datos de cPanel ──────
define('DB_HOST', 'localhost');
define('DB_NAME', 'aplicacion');       // ej: u123456789_entrevista
define('DB_USER', 'root');  // ej: u123456789_admin
define('DB_PASS', '');
// ────────────────────────────────────────────────────────────

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

// Leer y sanitizar datos
$nombre       = trim(strip_tags($_POST['nombre']       ?? ''));
$cedula       = trim(strip_tags($_POST['cedula']       ?? ''));
$calificacion = intval($_POST['calificacion']          ?? 0);

// Validaciones básicas
if (empty($nombre) || empty($cedula)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Nombre y cédula son obligatorios']);
    exit;
}

if ($calificacion < 1 || $calificacion > 5) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Calificación inválida']);
    exit;
}

// Solo dígitos en cédula
if (!preg_match('/^\d{5,12}$/', $cedula)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Cédula inválida (solo números, 5-12 dígitos)']);
    exit;
}

// Conectar a MySQL
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Error de conexión a la base de datos']);
    exit;
}

// Insertar registro
try {
    $stmt = $pdo->prepare(
        "INSERT INTO respuestas_encuesta (nombre, cedula, calificacion) VALUES (:nombre, :cedula, :calificacion)"
    );
    $stmt->execute([
        ':nombre'       => $nombre,
        ':cedula'       => $cedula,
        ':calificacion' => $calificacion,
    ]);

    echo json_encode(['ok' => true, 'msg' => '¡Respuesta guardada correctamente!']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Error al guardar la respuesta']);
}
