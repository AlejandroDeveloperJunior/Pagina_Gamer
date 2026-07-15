<?php
// ============================================
// CONFIGURACIÓN GLOBAL DEL SITIO
// ============================================
session_start();

// ID único del sitio (usado en el menú de navegación)
define('SITE_ID', 'GX-2026-NEXUS');
define('SITE_NAME', 'NEXUS GAMER');
define('BASE_URL', '/');

// Manejo simple de errores -> redirige a error.php
function manejarError($mensaje = 'Ha ocurrido un error inesperado.', $codigo = 404) {
    $_SESSION['error_msg'] = $mensaje;
    $_SESSION['error_cod'] = $codigo;
    header('Location: error.php');
    exit;
}

// Autoload sencillo de clases (POO)
spl_autoload_register(function ($clase) {
    $ruta = __DIR__ . '/../classes/' . $clase . '.php';
    if (file_exists($ruta)) {
        require_once $ruta;
    }
});
