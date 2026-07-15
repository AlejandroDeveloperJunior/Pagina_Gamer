<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Error';

$mensaje = $_SESSION['error_msg'] ?? 'La página que buscas no existe o fue movida a otra dimensión.';
$codigo = $_SESSION['error_cod'] ?? 404;
unset($_SESSION['error_msg'], $_SESSION['error_cod']);

http_response_code($codigo);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container text-center py-5">
    <div class="error-code"><?php echo (int) $codigo; ?></div>
    <h2 class="brand-font mb-3">GAME OVER</h2>
    <p class="lead mb-4"><?php echo htmlspecialchars($mensaje); ?></p>
    <a href="index.php" class="btn btn-neon btn-lg">Volver al inicio</a>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
