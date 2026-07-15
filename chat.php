<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Chat';

$archivoChat = __DIR__ . '/data/chat.json';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? 'Invitado';
    $texto = $_POST['mensaje'] ?? '';
    $honeypot = $_POST['sitio_web'] ?? '';

    $validador = new Validator();
    $validador->validarRequerido($texto, 'mensaje')->validarHoneypot($honeypot);

    if ($validador->esValido()) {
        if (!is_dir(dirname($archivoChat))) mkdir(dirname($archivoChat), 0755, true);
        $mensajes = file_exists($archivoChat) ? json_decode(file_get_contents($archivoChat), true) : [];
        $mensajes[] = ['nombre' => htmlspecialchars($nombre), 'texto' => htmlspecialchars($texto), 'hora' => date('H:i')];
        $mensajes = array_slice($mensajes, -30); // conserva los últimos 30
        file_put_contents($archivoChat, json_encode($mensajes, JSON_PRETTY_PRINT));
        header('Location: chat.php');
        exit;
    } else {
        $errores = $validador->getErrores();
    }
}

$mensajes = file_exists($archivoChat) ? json_decode(file_get_contents($archivoChat), true) : [];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5" style="max-width:600px;">
    <h2 class="brand-font mb-4 text-center">💬 Chat de la comunidad</h2>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger"><?php foreach ($errores as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>

    <div class="chat-box mb-3">
        <?php if (empty($mensajes)): ?>
            <p class="text-muted">Aún no hay mensajes. ¡Sé el primero en escribir!</p>
        <?php else: foreach ($mensajes as $m): ?>
            <div class="mb-2"><span class="chat-msg-own"><?php echo $m['nombre']; ?></span> <small class="text-muted"><?php echo $m['hora']; ?></small><br><?php echo $m['texto']; ?></div>
        <?php endforeach; endif; ?>
    </div>

    <form method="POST" action="chat.php" class="needs-validation necesita-validacion" novalidate>
        <input type="text" name="sitio_web" style="display:none" tabindex="-1" autocomplete="off">
        <div class="row g-2">
            <div class="col-4">
                <input type="text" name="nombre" class="form-control" placeholder="Tu gamertag" maxlength="20">
            </div>
            <div class="col-6">
                <input type="text" name="mensaje" class="form-control" placeholder="Escribe un mensaje..." required maxlength="200">
                <div class="invalid-feedback">Escribe un mensaje.</div>
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-neon w-100">Enviar</button>
            </div>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
