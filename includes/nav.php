<nav class="navbar navbar-expand-lg navbar-gamer sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">⚡ <?php echo SITE_NAME; ?></a>
    <span class="site-id-badge d-none d-md-inline">ID SITIO: <?php echo SITE_ID; ?></span>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navGamer">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navGamer">
      <!-- Secciones principales -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#juegos">Juegos</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#torneos">Torneos</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#comunidad">Comunidad</a></li>
        <li class="nav-item"><a class="nav-link" href="mapa_sitio.php">Mapa del sitio</a></li>
      </ul>

      <!-- Buscador del sitio -->
      <form class="d-flex me-3" role="search" method="get" action="index.php">
        <input class="form-control form-control-gamer me-2" type="search" name="buscar"
               placeholder="Buscar en el sitio..." aria-label="Buscar"
               value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>">
        <button class="btn btn-neon" type="submit">🔍</button>
      </form>

      <!-- Elementos adicionales -->
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="registro.php">Registrar</a></li>
        <li class="nav-item"><a class="nav-link" href="buzon.php">Buzón</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Inicio de sesión</a></li>
        <li class="nav-item"><a class="nav-link" href="recuperar_password.php">Recuperar contraseña</a></li>
        <li class="nav-item"><a class="nav-link" href="chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="ayuda.php">Ayuda</a></li>
        <li class="nav-item"><a class="nav-link" href="contacto.php">Contáctanos</a></li>
      </ul>
    </div>
  </div>
</nav>
