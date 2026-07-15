<?php
/**
 * Clase Usuario
 * Representa el modelo de un jugador registrado en NEXUS GAMER.
 * (En una versión con base de datos real, aquí iría el CRUD contra MySQL)
 */
class Usuario
{
    private string $nombre;
    private string $usuario;
    private string $email;
    private string $passwordHash;

    public function __construct(string $nombre, string $usuario, string $email, string $password)
    {
        $this->nombre = trim($nombre);
        $this->usuario = trim($usuario);
        $this->email = trim($email);
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function guardar(): bool
    {
        // Simulación simple: guarda usuarios en un archivo JSON local
        $archivo = __DIR__ . '/../data/usuarios.json';
        if (!is_dir(dirname($archivo))) {
            mkdir(dirname($archivo), 0755, true);
        }
        $usuarios = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

        foreach ($usuarios as $u) {
            if ($u['usuario'] === $this->usuario || $u['email'] === $this->email) {
                return false; // ya existe
            }
        }

        $usuarios[] = [
            'nombre' => $this->nombre,
            'usuario' => $this->usuario,
            'email' => $this->email,
            'password' => $this->passwordHash,
            'fecha' => date('Y-m-d H:i:s'),
        ];

        return file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT)) !== false;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
