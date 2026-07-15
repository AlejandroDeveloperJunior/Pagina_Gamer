<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Recuperar contraseña';

$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $validador = new Validator();
    $validador->validarEmail($email);

    if ($validador->esValido()) {
        // Simulación: en un caso real se enviaría un correo con token de recuperación
        $exito = true;
    } else {
        $errores = $validador->getErrores();
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5" style="max-width:450px;">
    <h2 class="brand-font mb-4 text-center">🔒 Recuperar contraseña</h2>

    <?php if ($exito): ?>
        <div class="alert alert-success">Si el correo existe en nuestro sistema, recibirás instrucciones para restablecer tu contraseña.</div>
    <?php else: ?>
    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger"><?php foreach ($errores as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>
    <form method="POST" action="recuperar_password.php" class="needs-validation necesita-validacion card-gamer p-4" novalidate>
        <div class="mb-3">
            <label class="form-label">Correo registrado</label>
            <input type="email" name="email" class="form-control" required>
            <div class="invalid-feedback">Ingresa un correo válido.</div>
        </div>
        <button type="submit" class="btn btn-neon w-100">Enviar enlace de recuperación</button>
    </form>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
