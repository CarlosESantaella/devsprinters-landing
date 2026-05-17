<?php
/**
 * DevSprinters Lead Capture Endpoint
 *
 * Captura leads del hero form y formulario de contacto
 * Guarda en base de datos MySQL y envía notificación por email
 *
 * @version 1.0.0
 * @author DevSprinters
 */

// Headers de seguridad
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// CORS (opcional - ajustar según necesidades)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar OPTIONS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

// ========== CONFIGURACIÓN DE BASE DE DATOS ==========
// IMPORTANTE: Ajustar estas credenciales según tu entorno
define('DB_HOST', 'localhost');
define('DB_NAME', 'devsprinters_leads');  // Nombre de tu BD
define('DB_USER', 'root');                 // Usuario MySQL
define('DB_PASS', '');                     // Contraseña MySQL (vacío en Laragon por defecto)
define('DB_CHARSET', 'utf8mb4');

// ========== CONFIGURACIÓN DE EMAIL ==========
define('NOTIFICATION_EMAIL', 'ventas@devsprinters.site');  // Email donde recibirás notificaciones
define('FROM_EMAIL', 'noreply@devsprinters.site');
define('FROM_NAME', 'DevSprinters Landing');

// ========== RATE LIMITING BÁSICO ==========
session_start();
$currentTime = time();
$lastSubmit = $_SESSION['last_lead_submit'] ?? 0;

// Evitar spam: 1 envío cada 30 segundos por sesión
if ($currentTime - $lastSubmit < 30) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'error' => 'Por favor espera unos segundos antes de enviar otro formulario'
    ]);
    exit;
}

// ========== PROCESAR DATOS DEL FORMULARIO ==========
try {
    // Obtener JSON del body
    $jsonInput = file_get_contents('php://input');
    $data = json_decode($jsonInput, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido');
    }

    // Validar y sanitizar datos
    $name = isset($data['name']) ? trim(strip_tags($data['name'])) : '';
    $email = isset($data['email']) ? trim(filter_var($data['email'], FILTER_SANITIZE_EMAIL)) : '';
    $company = isset($data['company']) ? trim(strip_tags($data['company'])) : 'No especificado';
    $source = isset($data['source']) ? trim(strip_tags($data['source'])) : 'unknown';
    $message = isset($data['message']) ? trim(strip_tags($data['message'])) : '';

    // Validaciones obligatorias
    $errors = [];

    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Nombre inválido';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email inválido';
    }

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Datos inválidos',
            'details' => $errors
        ]);
        exit;
    }

    // ========== CONECTAR A BASE DE DATOS ==========
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    } catch (PDOException $e) {
        // Si falla la conexión, logear el error e intentar crear la BD
        error_log('Error de conexión a BD: ' . $e->getMessage());

        // Crear la base de datos si no existe
        createDatabaseAndTable();

        // Reintentar conexión
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    // ========== VERIFICAR SI LA TABLA EXISTE, SI NO, CREARLA ==========
    $tableExists = $pdo->query("SHOW TABLES LIKE 'leads'")->rowCount() > 0;

    if (!$tableExists) {
        createLeadsTable($pdo);
    }

    // ========== INSERTAR LEAD EN BASE DE DATOS ==========
    $stmt = $pdo->prepare("
        INSERT INTO leads
        (name, email, company, source, message, ip_address, user_agent, created_at)
        VALUES
        (:name, :email, :company, :source, :message, :ip, :user_agent, NOW())
    ");

    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':company' => $company,
        ':source' => $source,
        ':message' => $message,
        ':ip' => $ipAddress,
        ':user_agent' => $userAgent
    ]);

    $leadId = $pdo->lastInsertId();

    // ========== ENVIAR NOTIFICACIÓN POR EMAIL ==========
    sendEmailNotification($name, $email, $company, $source, $message, $leadId);

    // ========== ACTUALIZAR SESSION ==========
    $_SESSION['last_lead_submit'] = $currentTime;

    // ========== RESPUESTA EXITOSA ==========
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Lead capturado exitosamente',
        'lead_id' => $leadId
    ]);

} catch (Exception $e) {
    error_log('Error al procesar lead: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error interno del servidor'
    ]);
}

// ========== FUNCIONES AUXILIARES ==========

/**
 * Crear base de datos y tabla si no existen
 */
function createDatabaseAndTable() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $pdo->exec("USE " . DB_NAME);

        createLeadsTable($pdo);

    } catch (PDOException $e) {
        error_log('Error al crear BD: ' . $e->getMessage());
    }
}

/**
 * Crear tabla de leads
 */
function createLeadsTable($pdo) {
    $sql = "
    CREATE TABLE IF NOT EXISTS leads (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        company VARCHAR(255) DEFAULT 'No especificado',
        source VARCHAR(100) DEFAULT 'unknown',
        message TEXT NULL,
        ip_address VARCHAR(45) NULL,
        user_agent TEXT NULL,
        status ENUM('new', 'contacted', 'qualified', 'converted', 'lost') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_created_at (created_at),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
}

/**
 * Enviar notificación por email
 */
function sendEmailNotification($name, $email, $company, $source, $message, $leadId) {
    $subject = "Nuevo Lead #$leadId - DevSprinters Landing";

    $body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #1d3645, #2d4a5f); color: white; padding: 20px; border-radius: 8px 8px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #1d3645; }
            .value { color: #555; }
            .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #888; }
            .badge { display: inline-block; padding: 5px 10px; background: #ed6e13; color: white; border-radius: 4px; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2 style='margin:0;'>Nuevo Lead Capturado</h2>
                <p style='margin:5px 0 0;'>ID: #$leadId | Fuente: <span class='badge'>$source</span></p>
            </div>
            <div class='content'>
                <div class='field'>
                    <span class='label'>Nombre:</span><br>
                    <span class='value'>$name</span>
                </div>
                <div class='field'>
                    <span class='label'>Email:</span><br>
                    <span class='value'><a href='mailto:$email'>$email</a></span>
                </div>
                <div class='field'>
                    <span class='label'>Empresa:</span><br>
                    <span class='value'>$company</span>
                </div>
                " . (!empty($message) ? "
                <div class='field'>
                    <span class='label'>Mensaje:</span><br>
                    <span class='value'>$message</span>
                </div>
                " : "") . "
                <div class='footer'>
                    <p>Lead recibido: " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>Acción requerida:</strong> Responder en 24 horas para maximizar conversión.</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=utf-8',
        'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>',
        'Reply-To: ' . $email,
        'X-Mailer: PHP/' . phpversion()
    ];

    // Intentar enviar email
    $emailSent = mail(NOTIFICATION_EMAIL, $subject, $body, implode("\r\n", $headers));

    if (!$emailSent) {
        error_log('Error al enviar email de notificación para lead #' . $leadId);
    }

    return $emailSent;
}

?>
