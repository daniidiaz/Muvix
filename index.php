<?php
require_once 'data.php';
session_start();

$logado = isset($_SESSION["id"]);
$page = $_GET['page'] ?? 'home';

// PAGINACIÓN
$porPagina = 20;
$paginaActual = $_GET['p'] ?? 1;
$offset = ($paginaActual - 1) * $porPagina;

$videojuegos = [];
$peliculas = [];
$series = [];
$libros = [];
$canciones = [];

if ($page === 'home') {
    $videojuegos = obtenerVideojuegosRecientes();
    $peliculas = obtenerPeliculasRecientes();
    $series = obtenerSeriesRecientes();
    $libros = obtenerLibrosRecientes();
    $canciones = obtenerCancionesRecientes();

} elseif ($page === 'videojuegos') {
    $videojuegos = obtenerConPaginacion('videojuegos', $porPagina, $offset);
    $total = contarTotal('videojuegos');

} elseif ($page === 'peliculas') {
    $peliculas = obtenerConPaginacion('peliculas', $porPagina, $offset);
    $total = contarTotal('peliculas');

} elseif ($page === 'series') {
    $series = obtenerConPaginacion('series', $porPagina, $offset);
    $total = contarTotal('series');

} elseif ($page === 'libros') {
    $libros = obtenerConPaginacion('libros', $porPagina, $offset);
    $total = contarTotal('libros');

} elseif ($page === 'musica') {
    $canciones = obtenerConPaginacion('canciones', $porPagina, $offset);
    $total = contarTotal('canciones');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Muvix</title>

 <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="header/header.css">
  <script src="header/header.js" defer></script>

  <link rel="stylesheet" href="search/searchbar.css">
  <script src="search/searchbar.js" defer></script>

  <link rel="stylesheet" href="logos/logos.css">
  <script src="logos/logos.js" defer></script>
  <link rel="stylesheet" href="footer/footer.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

<body>

<?php include 'header/header.php'; ?>
<?php include 'search/searchbar.html'; ?>


<?php if ($page === 'home'): ?>

  <h1>Últimos videojuegos lanzados</h1>
  <div class="contenedor-listado">
      <?php foreach ($videojuegos as $juego): ?>
        <div class="card">
              <img src="<?php echo $juego['url_portada']; ?>">
              <h3><?php echo $juego['titulo']; ?></h3>
              <p><?php echo $juego['fecha_lanzamiento']; ?></p>
        </div>
      <?php endforeach; ?>
  </div>
  

  <h1>Últimas películas lanzadas</h1>
  <div class="contenedor-listado">
      <?php foreach ($peliculas as $peli): ?>
          <div class="card">
              <img src="<?php echo $peli['url_portada']; ?>">
              <h3><?php echo $peli['titulo']; ?></h3>
              <p><?php echo $peli['fecha_lanzamiento']; ?></p>
          </div>
      <?php endforeach; ?>
  </div>
  

  <h1>Últimas series lanzadas</h1>
  <div class="contenedor-listado">
      <?php foreach ($series as $cap): ?>
          <div class="card">
              <img src="<?php echo $cap['url_portada']; ?>">
              <h3><?php echo $cap['titulo']; ?></h3>
              <p><?php echo $cap['fecha_lanzamiento']; ?></p>
          </div>
      <?php endforeach; ?>
  </div>

  <h1>Últimas canciones disponibles</h1>
  <div class="contenedor-listado">
      <?php foreach ($canciones as $tema): ?>
          <div class="card">
              <img src="<?php echo $tema['url_portada']; ?>">
              <h3><?php echo $tema['titulo']; ?></h3>
              <p><?php echo $tema['fecha_lanzamiento']; ?></p>
          </div>
      <?php endforeach; ?>
  </div>

  <h1>Últimos libros disponibles</h1>
  <div class="contenedor-listado">
      <?php foreach ($libros as $libro): ?>
          <div class="card">
              <img src="<?php echo $libro['url_portada']; ?>">
              <h3><?php echo $libro['titulo']; ?></h3>
              <p><?php echo $libro['fecha_lanzamiento']; ?></p>
          </div>
      <?php endforeach; ?>
  </div>


<?php elseif ($page === 'videojuegos'): ?>

  <h1>Todos los videojuegos</h1>
  <div class="contenedor-listado">
      <?php foreach ($videojuegos as $juego): ?>
          <a class="card" href="detalle.php?tipo=videojuego&id=<?php echo $juego['id']; ?>">
            <img src="<?php echo $juego['url_portada']; ?>">
            <h3><?php echo $juego['titulo']; ?></h3>
            <p><?php echo $juego['fecha_lanzamiento']; ?></p>
        </a>
      <?php endforeach; ?>
  </div>
<?php
$totalPaginas = ceil($total / $porPagina);
?>

<div class="paginacion">
    <?php if ($paginaActual > 1): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual - 1 ?>">⬅ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?page=<?= $page ?>&p=<?= $i ?>"
           class="<?= ($i == $paginaActual) ? 'activo' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual + 1 ?>">Siguiente ➡</a>
    <?php endif; ?>
</div>

<?php elseif ($page === 'peliculas'): ?>

  <h1>Plataformas de Streaming</h1>
  <?php include_once("logos/logos.html") ?>

  <h1>Todas las películas</h1>
  <div class="contenedor-listado">
      <?php foreach ($peliculas as $peli): ?>
        <a class="card" href="detalle.php?tipo=pelicula&id=<?php echo $peli['id']; ?>">
            <img src="<?php echo $peli['url_portada']; ?>">
            <h3><?php echo $peli['titulo']; ?></h3>
            <p><?php echo $peli['fecha_lanzamiento']; ?></p>
        </a>
      <?php endforeach; ?>
  </div>

  <?php
$totalPaginas = ceil($total / $porPagina);
?>

<div class="paginacion">
    <?php if ($paginaActual > 1): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual - 1 ?>">⬅ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?page=<?= $page ?>&p=<?= $i ?>"
           class="<?= ($i == $paginaActual) ? 'activo' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual + 1 ?>">Siguiente ➡</a>
    <?php endif; ?>
</div>


<?php elseif ($page === 'series'): ?>

  <h1>Plataformas de Streaming</h1>
  <?php include_once("logos/logos.html") ?>

  <h1>Todas las series</h1>
  <div class="contenedor-listado">
      <?php foreach ($series as $cap): ?>
        <a class="card" href="detalle.php?tipo=serie&id=<?php echo $cap['id']; ?>">
            <img src="<?php echo $cap['url_portada']; ?>">
            <h3><?php echo $cap['titulo']; ?></h3>
            <p><?php echo $cap['fecha_lanzamiento']; ?></p>
        </a>
      <?php endforeach; ?>
  </div>

  <?php
$totalPaginas = ceil($total / $porPagina);
?>

<div class="paginacion">
    <?php if ($paginaActual > 1): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual - 1 ?>">⬅ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?page=<?= $page ?>&p=<?= $i ?>"
           class="<?= ($i == $paginaActual) ? 'activo' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual + 1 ?>">Siguiente ➡</a>
    <?php endif; ?>
</div>


<?php elseif ($page === 'musica'): ?>

  <h1>Todas las canciones</h1>
  <div class="contenedor-listado">
      <?php foreach ($canciones as $tema): ?>
        <a class="card" href="detalle.php?tipo=cancion&id=<?php echo $tema['id']; ?>">
            <img src="<?php echo $tema['url_portada']; ?>">
            <h3><?php echo $tema['titulo']; ?></h3>
            <p><?php echo $tema['fecha_lanzamiento']; ?></p>
        </a>
      <?php endforeach; ?>
  </div>

  <?php
$totalPaginas = ceil($total / $porPagina);
?>

<div class="paginacion">
    <?php if ($paginaActual > 1): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual - 1 ?>">⬅ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?page=<?= $page ?>&p=<?= $i ?>"
           class="<?= ($i == $paginaActual) ? 'activo' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual + 1 ?>">Siguiente ➡</a>
    <?php endif; ?>
</div>


<?php elseif ($page === 'libros'): ?>

  <h1>Todos los libros</h1>
  <div class="contenedor-listado">
      <?php foreach ($libros as $libro): ?>
          <a class="card" href="detalle.php?tipo=libro&id=<?php echo $libro['id']; ?>">
            <img src="<?php echo $libro['url_portada']; ?>">
            <h3><?php echo $libro['titulo']; ?></h3>
            <p><?php echo $libro['fecha_lanzamiento']; ?></p>
        </a>
      <?php endforeach; ?>
  </div>

  <?php
$totalPaginas = ceil($total / $porPagina);
?>

<div class="paginacion">
    <?php if ($paginaActual > 1): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual - 1 ?>">⬅ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?page=<?= $page ?>&p=<?= $i ?>"
           class="<?= ($i == $paginaActual) ? 'activo' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($paginaActual < $totalPaginas): ?>
        <a href="?page=<?= $page ?>&p=<?= $paginaActual + 1 ?>">Siguiente ➡</a>
    <?php endif; ?>
</div>


<?php elseif ($page === 'buscar'): ?>

<?php
$q = trim($_GET['q'] ?? '');
$filtro = $_GET['tipo'] ?? 'todos';

$tablas = [
    'peliculas' => 'Películas',
    'series' => 'Series',
    'videojuegos' => 'Videojuegos',
    'canciones' => 'Música',
    'libros' => 'Libros'
];

if ($q === '') {
    echo "<h2 class='titulo-busqueda'>No has buscado nada</h2>";
} else {

    echo "<h2 class='titulo-busqueda'>Resultados para: <span>$q</span></h2>";

    // FILTROS
    echo "<div class='filtros'>";
    echo "<a href='?page=buscar&q=$q&tipo=todos' class='".($filtro=='todos'?'activo':'')."'>Todos</a>";

    foreach ($tablas as $key => $nombre) {
        echo "<a href='?page=buscar&q=$q&tipo=$key' class='".($filtro==$key?'activo':'')."'>$nombre</a>";
    }

    echo "</div>";

    echo "<div class='contenedor-listado'>";

    $like = "%$q%";
    $hayResultados = false;

    foreach ($tablas as $tabla => $nombre) {

        if ($filtro !== 'todos' && $filtro !== $tabla) continue;

        $stmt = $pdo->prepare("SELECT * FROM $tabla WHERE titulo LIKE :like");
        $stmt->execute([':like' => $like]);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultados as $item) {
            $hayResultados = true;

            echo "
            <a class='card' href='detalle.php?tipo=$tabla&id={$item['id']}'>
                <img src='{$item['url_portada']}'>
                <h3>{$item['titulo']}</h3>
                <p>{$item['fecha_lanzamiento']}</p>
            </a>
            ";
        }
    }

    if (!$hayResultados) {
        echo "<p class='sin-resultados'>No se encontraron resultados</p>";
    }

    echo "</div>";
}
?>

<?php endif; ?>


<?php include 'footer/footer.html'; ?>

</body>
</html>