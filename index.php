<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Inicio';

// Búsqueda simple simulada dentro del sitio
$resultadosBusqueda = [];
if (!empty($_GET['buscar'])) {
    $termino = strtolower(trim($_GET['buscar']));
    $contenidoSitio = [
        'Torneo Valorant Nexus 2026' => 'index.php#torneos',
        'Guía para principiantes' => 'ayuda.php',
        'Recuperar contraseña' => 'recuperar_password.php',
        'Chat en vivo de la comunidad' => 'chat.php',
        'Registro de nuevos jugadores' => 'registro.php',
    ];
    foreach ($contenidoSitio as $titulo => $enlace) {
        if (str_contains(strtolower($titulo), $termino)) {
            $resultadosBusqueda[$titulo] = $enlace;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<section class="hero-gamer">
    <div class="container">
        <h1>BIENVENIDO A NEXUS GAMER</h1>
        <p class="lead">La comunidad definitiva de videojuegos, torneos y esports.</p>
        <a href="registro.php" class="btn btn-neon btn-lg me-2">Únete ahora</a>
        <a href="index.php#torneos" class="btn btn-neon-purple btn-lg">Ver torneos</a>
    </div>
</section>

<?php if (!empty($_GET['buscar'])): ?>
<div class="container mb-5">
    <h3 class="brand-font">Resultados para: "<?php echo htmlspecialchars($_GET['buscar']); ?>"</h3>
    <?php if ($resultadosBusqueda): ?>
        <ul class="list-group">
            <?php foreach ($resultadosBusqueda as $titulo => $enlace): ?>
                <li class="list-group-item card-gamer mb-2"><a href="<?php echo $enlace; ?>"><?php echo htmlspecialchars($titulo); ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No se encontraron resultados.</p>
    <?php endif; ?>
</div>
<?php endif; ?>

<section id="juegos" class="container py-5">
    <h2 class="brand-font mb-4">🎮 Juegos destacados</h2>
    <div class="row g-4">
        <?php foreach (['Valorant', 'League of Legends', 'Fortnite'] as $juego): ?>
        <div class="col-md-4">
            <div class="card-gamer p-4 text-center h-100">
                <h4><?php echo $juego; ?></h4>
                <p>Compite, sube de rango y forma parte del ranking global.</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="torneos" class="container py-5">
    <h2 class="brand-font mb-4">🏆 Próximos torneos</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card-gamer p-4">
                <h5>Torneo Valorant Nexus 2026</h5>
                <p>Inscripciones abiertas. Premio: $500 USD en créditos de juego.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-gamer p-4">
                <h5>Copa LoL Comunidad</h5>
                <p>Formato 5v5. Cupos limitados a 16 equipos.</p>
            </div>
        </div>
    </div>
</section>

<section id="comunidad" class="container py-5">
    <h2 class="brand-font mb-4">👥 Comunidad</h2>
    <p>Únete al <a href="chat.php">chat en vivo</a> o revisa tu <a href="buzon.php">buzón</a> para mensajes de otros jugadores.</p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
