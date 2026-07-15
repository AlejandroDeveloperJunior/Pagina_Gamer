<?php
require_once __DIR__ . '/includes/config.php';
$tituloPagina = 'Ayuda';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<div class="container py-5">
    <h2 class="brand-font mb-4">❓ Centro de ayuda</h2>
    <div class="accordion" id="faq">
        <?php
        $preguntas = [
            '¿Cómo me registro?' => 'Ve a la sección "Registrar" en el menú y completa el formulario con tus datos.',
            '¿Cómo recupero mi contraseña?' => 'Usa la opción "Recuperar contraseña" e ingresa tu correo registrado.',
            '¿Cómo participo en un torneo?' => 'Inicia sesión y visita la sección de Torneos en la página de inicio.',
            '¿Cómo contacto al soporte?' => 'Utiliza el formulario en la sección "Contáctanos" o el Chat en vivo.',
        ];
        $i = 0;
        foreach ($preguntas as $pregunta => $respuesta): $i++; ?>
        <div class="accordion-item card-gamer mb-2">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" style="background:#12121e;color:#fff;" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>">
                    <?php echo htmlspecialchars($pregunta); ?>
                </button>
            </h2>
            <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse" data-bs-parent="#faq">
                <div class="accordion-body"><?php echo htmlspecialchars($respuesta); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
