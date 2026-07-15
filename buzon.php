<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Buzón';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$mensajes = [
    ['de' => 'ShadowFox', 'texto' => 'Te invitaron al torneo Valorant Nexus 2026.', 'fecha' => '2026-07-10'],
    ['de' => 'Sistema', 'texto' => 'Tu contraseña fue actualizada correctamente.', 'fecha' => '2026-07-08'],
    ['de' => 'NightWolf', 'texto' => '¿Jugamos ranked hoy en la noche?', 'fecha' => '2026-07-05'],
];
?>
<div class="container py-5">
    <h2 class="brand-font mb-4">📥 Buzón de mensajes</h2>
    <div class="list-group">
        <?php foreach ($mensajes as $m): ?>
            <div class="list-group-item card-gamer mb-2 p-3">
                <div class="d-flex justify-content-between">
                    <strong><?php echo htmlspecialchars($m['de']); ?></strong>
                    <small class="text-muted"><?php echo $m['fecha']; ?></small>
                </div>
                <p class="mb-0"><?php echo htmlspecialchars($m['texto']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
