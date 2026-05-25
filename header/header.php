<?php 
$logado = isset($_SESSION["id"]);
$esAdmin = $_SESSION["admin"] ?? false;

$base = "/muvix/";
$seccion = $_GET["page"] ?? "home";
?>

<nav id="main-nav" class="<?php echo $seccion; ?>">
  <div class="nav-left">
    
    <!-- LOGO -->
    <a href="<?= $base ?>index.php?page=home">
      <img src="<?= $base ?>assets/logoMuvix.png" alt="Logo">
    </a>

    <div class="nav-links" id="nav-links">

      <!-- 🏠 HOME (SIEMPRE VISIBLE) -->
      <a href="<?= $base ?>index.php?page=home"
         class="<?= ($seccion === 'home') ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
      </a>

      <?php if ($logado): ?>

        <a href="<?= $base ?>index.php?page=peliculas"
           class="<?= ($seccion === 'peliculas') ? 'active' : '' ?>">
           Películas
        </a>

        <a href="<?= $base ?>index.php?page=series"
           class="<?= ($seccion === 'series') ? 'active' : '' ?>">
           Series
        </a>

        <a href="<?= $base ?>index.php?page=videojuegos"
           class="<?= ($seccion === 'videojuegos') ? 'active' : '' ?>">
           Videojuegos
        </a>

        <a href="<?= $base ?>index.php?page=musica"
           class="<?= ($seccion === 'musica') ? 'active' : '' ?>">
           Música
        </a>

        <a href="<?= $base ?>index.php?page=libros"
           class="<?= ($seccion === 'libros') ? 'active' : '' ?>">
           Libros
        </a>

        <?php if ($esAdmin): ?>
          <a href="<?= $base ?>admin/admin.php" class="admin-btn">
            <i class="fa-solid fa-tools"></i> Editar
          </a>
        <?php endif; ?>

        <div class="underline" id="underline"></div>

      <?php endif; ?>

    </div>
  </div>

  <div class="nav-right">
    <?php if ($logado): ?>
      <?php 
        $nombreCompleto = $_SESSION["nombre"];
        if (!empty($_SESSION["apellido"])) {
            $nombreCompleto .= " " . $_SESSION["apellido"];
        }
      ?>
      <div class="perfil-container">
        <span class="perfil-nombre"><?= $nombreCompleto ?></span>
        <a class="logout-btn" href="<?= $base ?>login/logout.php">Cerrar sesión</a>
      </div>
    <?php else: ?>
      <a href="<?= $base ?>login/login.php" class="perfil-link">Mi perfil</a>
    <?php endif; ?>
  </div>
</nav>

<script src="<?= $base ?>header/header.js" defer></script>