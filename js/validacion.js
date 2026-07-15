// ============================================
// VALIDACIÓN FRONTEND (lado del cliente)
// ============================================
(function () {
    'use strict';

    const formularios = document.querySelectorAll('.necesita-validacion');

    Array.from(formularios).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            let esValido = true;

            // Validación extra de contraseñas iguales (si existen los campos)
            const pass = form.querySelector('[name="password"]');
            const confirmar = form.querySelector('[name="confirmar"]');
            if (pass && confirmar && pass.value !== confirmar.value) {
                confirmar.setCustomValidity('Las contraseñas no coinciden');
                esValido = false;
            } else if (confirmar) {
                confirmar.setCustomValidity('');
            }

            // Validación HTML5 nativa de Bootstrap
            if (!form.checkValidity() || !esValido) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });

    // Contador de caracteres en textareas (ej: contacto/chat)
    document.querySelectorAll('textarea[data-max]').forEach(function (area) {
        const max = parseInt(area.dataset.max, 10);
        const contador = document.createElement('div');
        contador.className = 'form-text text-end';
        area.parentNode.appendChild(contador);
        const actualizar = () => {
            contador.textContent = `${area.value.length} / ${max}`;
        };
        area.addEventListener('input', actualizar);
        actualizar();
    });
})();
