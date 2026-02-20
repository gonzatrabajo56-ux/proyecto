<?php
// Helpers mínimos: CSRF token y utilidades
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_input() {
    $t = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '">';
}

function validate_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Envío de correo con fallback a mail() si PHPMailer no está instalado
function send_mail($to, $subject, $body, $from = null) {
    if (class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            if ($from) {
                $mail->setFrom($from);
            }
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    } else {
        $headers = '';
        if ($from) $headers = "From: {$from}\r\n";
        return mail($to, $subject, $body, $headers);
    }
}

// Construye una URL base al front controller (`index.php`) usando DOCUMENT_ROOT
function base_url($path = '') {
    // Ruta absoluta al directorio del proyecto (asumiendo estructura config/ helpers.php)
    $projectRoot = realpath(__DIR__ . '/..');
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
    $webPath = '';
    if ($docRoot && $projectRoot && strpos($projectRoot, $docRoot) === 0) {
        $webPath = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));
    }
    $webPath = '/' . trim($webPath, '/');
    if ($webPath === '/') $webPath = '';
    $path = ltrim($path, '/');
    return $webPath . '/' . $path;
}
