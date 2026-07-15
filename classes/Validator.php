<?php
/**
 * Clase Validator
 * Se encarga de TODA la validación del lado del servidor (backend)
 * y de la validación de "usuario humano" (captcha matemático).
 */
class Validator
{
    private array $errores = [];

    // ---------- Validaciones de datos ----------

    public function validarTexto(string $valor, string $campo, int $min = 2, int $max = 50): self
    {
        $valor = trim($valor);
        if (strlen($valor) < $min || strlen($valor) > $max) {
            $this->errores[$campo] = "El campo $campo debe tener entre $min y $max caracteres.";
        } elseif (!preg_match('/^[\p{L}\s]+$/u', $valor)) {
            $this->errores[$campo] = "El campo $campo solo puede contener letras.";
        }
        return $this;
    }

    public function validarUsuario(string $valor, string $campo = 'usuario'): self
    {
        $valor = trim($valor);
        if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $valor)) {
            $this->errores[$campo] = "El usuario debe tener 4-20 caracteres (letras, números, guion bajo).";
        }
        return $this;
    }

    public function validarEmail(string $valor, string $campo = 'email'): self
    {
        if (!filter_var(trim($valor), FILTER_VALIDATE_EMAIL)) {
            $this->errores[$campo] = "El correo electrónico no es válido.";
        }
        return $this;
    }

    public function validarPassword(string $valor, string $campo = 'password'): self
    {
        // Mínimo 8 caracteres, una mayúscula, un número
        if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $valor)) {
            $this->errores[$campo] = "La contraseña debe tener 8+ caracteres, una mayúscula y un número.";
        }
        return $this;
    }

    public function validarConfirmacion(string $valor, string $confirmacion, string $campo = 'confirmar'): self
    {
        if ($valor !== $confirmacion) {
            $this->errores[$campo] = "Las contraseñas no coinciden.";
        }
        return $this;
    }

    public function validarRequerido($valor, string $campo): self
    {
        if (trim((string)$valor) === '') {
            $this->errores[$campo] = "El campo $campo es obligatorio.";
        }
        return $this;
    }

    // ---------- Validación de usuario humano (anti-bot) ----------

    public static function generarCaptcha(): array
    {
        $a = rand(1, 10);
        $b = rand(1, 10);
        $_SESSION['captcha_resultado'] = $a + $b;
        return [$a, $b];
    }

    public function validarCaptcha(?string $respuesta): self
    {
        if (!isset($_SESSION['captcha_resultado']) || (int)$respuesta !== (int)$_SESSION['captcha_resultado']) {
            $this->errores['captcha'] = "Verificación humana incorrecta. Intenta de nuevo.";
        }
        unset($_SESSION['captcha_resultado']);
        return $this;
    }

    public function validarHoneypot(?string $valorTrampa): self
    {
        // Campo oculto que un humano jamás llena; si viene relleno, es un bot
        if (!empty($valorTrampa)) {
            $this->errores['bot'] = "Actividad sospechosa detectada.";
        }
        return $this;
    }

    // ---------- Resultado ----------

    public function esValido(): bool
    {
        return empty($this->errores);
    }

    public function getErrores(): array
    {
        return $this->errores;
    }
}
