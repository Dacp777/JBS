<?php
// ============================================================
//  guardar_participante.php
//  Recibe nombre, cedula y edad — guarda en MySQL
//  EDITA los 4 valores de configuración
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ── CONFIGURACIÓN ────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'test_vocacional');  // el nombre que pusiste
define('DB_USER', 'root');             // en XAMPP siempre es root
define('DB_PASS', '');                 // en XAMPP la contraseña es vacía
// ─────────────────────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

$nombre = trim(strip_tags($_POST['nombre'] ?? ''));
$cedula = trim(strip_tags($_POST['cedula'] ?? ''));
$edad   = intval($_POST['edad'] ?? 0);

if (empty($nombre) || empty($cedula)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Nombre y cédula son obligatorios']);
    exit;
}

if (!preg_match('/^\d{5,12}$/', $cedula)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Cédula inválida']);
    exit;
}

if ($edad < 14 || $edad > 99) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Edad inválida']);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $stmt = $pdo->prepare(
        "INSERT INTO participantes_test (nombre, cedula, edad) VALUES (:nombre, :cedula, :edad)"
    );
    $stmt->execute([':nombre' => $nombre, ':cedula' => $cedula, ':edad' => $edad]);
    echo json_encode(['ok' => true, 'msg' => 'Datos guardados']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Error de base de datos']);
}
