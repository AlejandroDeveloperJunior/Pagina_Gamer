# NEXUS GAMER — Sitio Web PHP + Bootstrap (Temática Gamer)

## 📁 ¿Qué incluye este proyecto?

- **Mapa del sitio** → `mapa_sitio.php` (secciones principales, secundarias y elementos adicionales)
- **Página de error** → `error.php` (404/403/500, personalizada con estilo gamer)
- **Menú de navegación** → `includes/nav.php` (ID del sitio, secciones, registrar, buzón,
  inicio de sesión, ayuda, contáctanos, mapa del sitio, recuperar contraseña, chat, buscador)
- **Validación de datos en 3 niveles**:
  1. **Frontend**: HTML5 (`required`, `pattern`, `minlength`) + `js/validacion.js`
  2. **Backend**: clase `Validator` (POO) en `classes/Validator.php`
  3. **Usuario humano**: captcha matemático + campo honeypot (anti-bots)
- **Programación orientada a objetos**: clases `Validator` y `Usuario` en `/classes`

## ▶️ Cómo ejecutarlo (la forma más sencilla)

### Opción 1: XAMPP / WAMP / MAMP (recomendado, sin instalar nada extra)
1. Descarga e instala **XAMPP** (https://www.apachefriends.org)
2. Copia la carpeta `gamer-site` dentro de `htdocs` (XAMPP) o `www` (WAMP)
3. Inicia Apache desde el panel de control de XAMPP
4. Abre tu navegador en: `http://localhost/gamer-site/index.php`

### Opción 2: Servidor embebido de PHP (si ya tienes PHP instalado)
Abre una terminal dentro de la carpeta `gamer-site` y ejecuta:

```bash
php -S localhost:8000
```

Luego visita: `http://localhost:8000/index.php`

## 📂 Estructura del proyecto

```
gamer-site/
├── index.php              (Inicio + búsqueda)
├── registro.php            (Registro con validación completa)
├── login.php                (Inicio de sesión)
├── recuperar_password.php  (Recuperación de contraseña)
├── buzon.php                (Buzón de mensajes)
├── chat.php                  (Chat de la comunidad)
├── ayuda.php                 (Preguntas frecuentes)
├── contacto.php             (Formulario de contacto)
├── mapa_sitio.php          (Mapa del sitio)
├── error.php                 (Página de error)
├── .htaccess                  (Redirección automática de errores)
├── includes/
│   ├── config.php           (Configuración global, ID del sitio)
│   ├── header.php            (Head HTML + Bootstrap)
│   ├── nav.php                 (Menú de navegación)
│   └── footer.php             (Pie de página + scripts)
├── classes/
│   ├── Validator.php        (Validación backend + captcha, POO)
│   └── Usuario.php            (Modelo de usuario, POO)
├── css/style.css             (Diseño gamer: neón + oscuro)
├── js/validacion.js         (Validación frontend)
└── data/                        (Se crea automáticamente: usuarios.json, chat.json)
```

## 💡 Notas
- No requiere base de datos: los usuarios y mensajes de chat se guardan en archivos
  JSON dentro de `/data` (se crea sola al usar el sitio). Ideal para fines académicos.
- Si más adelante quieres usar MySQL, solo hay que editar los métodos `guardar()`
  de la clase `Usuario` para usar PDO en lugar de archivos JSON.
