<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Contáctanos';

$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';
    $captchaRespuesta = $_POST['captcha'] ?? '';
    $honeypot = $_POST['sitio_web'] ?? '';

    $validador = new Validator();
    $validador->validarTexto($nombre, 'nombre')
              ->validarEmail($email)
              ->validarRequerido($mensaje, 'mensaje')
              ->validarCaptcha($captchaRespuesta)
              ->validarHoneypot($honeypot);

    if ($validador->esValido()) {
        $exito = true; // aquí normalmente se enviaría el correo o se guardaría en BD
    } else {
        $errores = $validador->getErrores();
    }
}

$captcha = Validator::generarCaptcha();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5" style="max-width:600px;">
    <h2 class="brand-font mb-4 text-center">✉️ Contáctanos</h2>

    <?php if ($exito): ?>
        <div class="alert alert-success">¡Mensaje enviado! Te responderemos pronto.</div>
    <?php else: ?>
    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger"><?php foreach ($errores as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>

    <form method="POST" action="contacto.php" class="needs-validation necesita-validacion card-gamer p-4" novalidate>
        <input type="text" name="sitio_web" style="display:none" tabindex="-1" autocomplete="off">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required minlength="2">
            <div class="invalid-feedback">Ingresa tu nombre.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
            <div class="invalid-feedback">Correo inválido.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Mensaje</label>
            <textarea name="mensaje" class="form-control" rows="4" required data-max="300" maxlength="300"></textarea>
            <div class="invalid-feedback">Escribe tu mensaje.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Verificación humana: ¿Cuánto es <?php echo $captcha[0]; ?> + <?php echo $captcha[1]; ?>?</label>
            <input type="number" name="captcha" class="form-control" required>
            <div class="invalid-feedback">Resuelve la operación.</div>
        </div>
        <button type="submit" class="btn btn-neon w-100">Enviar mensaje</button>
    </form>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
