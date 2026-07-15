<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Mapa del sitio';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5">
    <h2 class="brand-font mb-4 text-center">🗺️ Mapa del sitio</h2>
    <p class="text-center mb-5">ID del sitio: <strong><?php echo SITE_ID; ?></strong></p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-gamer p-4 h-100">
                <h4 class="text-center mb-3">Secciones principales</h4>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="index.php#juegos">Juegos</a></li>
                    <li><a href="index.php#torneos">Torneos</a></li>
                    <li><a href="index.php#comunidad">Comunidad</a></li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-gamer p-4 h-100">
                <h4 class="text-center mb-3">Secciones secundarias</h4>
                <ul>
                    <li>Juegos → Valorant, LoL, Fortnite</li>
                    <li>Torneos → Inscripción, Reglamento, Ranking</li>
                    <li>Comunidad → Chat, Buzón, Foros</li>
                    <li><a href="ayuda.php">Ayuda / Preguntas frecuentes</a></li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-gamer p-4 h-100">
                <h4 class="text-center mb-3">Elementos adicionales</h4>
                <ul>
                    <li><a href="registro.php">Registrar</a></li>
                    <li><a href="login.php">Inicio de sesión</a></li>
                    <li><a href="recuperar_password.php">Recuperar contraseña</a></li>
                    <li><a href="buzon.php">Buzón</a></li>
                    <li><a href="chat.php">Chat</a></li>
                    <li><a href="contacto.php">Contáctanos</a></li>
                    <li>Buscador del sitio (barra superior)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
