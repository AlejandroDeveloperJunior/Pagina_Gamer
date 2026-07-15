<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Inicio de sesión';

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $validador = new Validator();
    $validador->validarRequerido($usuario, 'usuario')
              ->validarRequerido($password, 'password');

    if ($validador->esValido()) {
        $archivo = __DIR__ . '/data/usuarios.json';
        $usuarios = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];
        $encontrado = null;
        foreach ($usuarios as $u) {
            if ($u['usuario'] === $usuario && password_verify($password, $u['password'])) {
                $encontrado = $u;
                break;
            }
        }
        if ($encontrado) {
            $_SESSION['usuario_activo'] = $encontrado['usuario'];
            header('Location: index.php');
            exit;
        }
        $errores['login'] = 'Usuario o contraseña incorrectos.';
    } else {
        $errores = $validador->getErrores();
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5" style="max-width:450px;">
    <h2 class="brand-font mb-4 text-center">🔑 Iniciar sesión</h2>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger"><?php foreach ($errores as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="needs-validation necesita-validacion card-gamer p-4" novalidate>
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" class="form-control" required>
            <div class="invalid-feedback">Ingresa tu usuario.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
            <div class="invalid-feedback">Ingresa tu contraseña.</div>
        </div>
        <button type="submit" class="btn btn-neon w-100">Entrar</button>
        <p class="text-center mt-3 mb-0">
            <a href="recuperar_password.php">¿Olvidaste tu contraseña?</a> ·
            <a href="registro.php">Crear cuenta</a>
        </p>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
