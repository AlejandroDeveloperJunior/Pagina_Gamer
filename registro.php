<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Registrar';

$errores = [];
$exito = false;
$valores = ['nombre' => '', 'usuario' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['nombre'] = $_POST['nombre'] ?? '';
    $valores['usuario'] = $_POST['usuario'] ?? '';
    $valores['email'] = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    $captchaRespuesta = $_POST['captcha'] ?? '';
    $honeypot = $_POST['sitio_web'] ?? ''; // campo trampa oculto

    // ---- VALIDACIÓN BACKEND (clase Validator, POO) ----
    $validador = new Validator();
    $validador->validarTexto($valores['nombre'], 'nombre')
              ->validarUsuario($valores['usuario'])
              ->validarEmail($valores['email'])
              ->validarPassword($password)
              ->validarConfirmacion($password, $confirmar)
              ->validarCaptcha($captchaRespuesta)
              ->validarHoneypot($honeypot);

    if ($validador->esValido()) {
        $usuario = new Usuario($valores['nombre'], $valores['usuario'], $valores['email'], $password);
        if ($usuario->guardar()) {
            $exito = true;
        } else {
            $errores['usuario'] = 'Ese usuario o correo ya está registrado.';
        }
    } else {
        $errores = $validador->getErrores();
    }
}

// Generar nuevo captcha para el formulario
$captcha = Validator::generarCaptcha();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<div class="container py-5" style="max-width:600px;">
    <h2 class="brand-font mb-4 text-center">🎮 Crear cuenta de jugador</h2>

    <?php if ($exito): ?>
        <div class="alert alert-success">¡Registro exitoso, <?php echo htmlspecialchars($valores['nombre']); ?>! Ya puedes <a href="login.php">iniciar sesión</a>.</div>
    <?php else: ?>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <strong>Corrige los siguientes errores:</strong>
            <ul class="mb-0">
                <?php foreach ($errores as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="registro.php" class="needs-validation necesita-validacion card-gamer p-4" novalidate>

        <!-- Campo trampa (honeypot) invisible para humanos -->
        <input type="text" name="sitio_web" style="display:none" tabindex="-1" autocomplete="off">

        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control" minlength="2" maxlength="50" required
                   value="<?php echo htmlspecialchars($valores['nombre']); ?>">
            <div class="invalid-feedback">Ingresa un nombre válido (solo letras).</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre de usuario (gamertag)</label>
            <input type="text" name="usuario" class="form-control" pattern="[a-zA-Z0-9_]{4,20}" required
                   value="<?php echo htmlspecialchars($valores['usuario']); ?>">
            <div class="invalid-feedback">4-20 caracteres: letras, números y guion bajo.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required
                   value="<?php echo htmlspecialchars($valores['email']); ?>">
            <div class="invalid-feedback">Ingresa un correo válido.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" minlength="8"
                   pattern="(?=.*[A-Z])(?=.*\d).{8,}" required>
            <div class="form-text">Mínimo 8 caracteres, una mayúscula y un número.</div>
            <div class="invalid-feedback">Contraseña muy débil.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="confirmar" class="form-control" required>
            <div class="invalid-feedback">Las contraseñas deben coincidir.</div>
        </div>

        <!-- VALIDACIÓN DE USUARIO HUMANO (captcha matemático) -->
        <div class="mb-3">
            <label class="form-label">Verificación humana: ¿Cuánto es <?php echo $captcha[0]; ?> + <?php echo $captcha[1]; ?>?</label>
            <input type="number" name="captcha" class="form-control" required>
            <div class="invalid-feedback">Resuelve la operación para continuar.</div>
        </div>

        <button type="submit" class="btn btn-neon w-100">Registrarme</button>
    </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
