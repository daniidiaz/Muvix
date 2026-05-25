<?php
require_once 'data.php';
session_start();

$logado = isset($_SESSION["id"]);

// Recibir ID del actor
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Actor no encontrado.");
}

// Obtener actor por ID
$stmt = $pdo->prepare("
    SELECT *
    FROM actores
    WHERE id = ?
");
$stmt->execute([$id]);
$actor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actor) {
    die("No se encontró información del actor.");
}

/* =========================
   PELÍCULAS DEL ACTOR
   ========================= */
$stmtPeliculas = $pdo->prepare("
    SELECT p.id, p.titulo, p.url_portada, ap.personaje
    FROM actor_pelicula ap
    JOIN peliculas p ON ap.pelicula_id = p.id
    WHERE ap.actor_id = ?
");
$stmtPeliculas->execute([$id]);
$peliculas = $stmtPeliculas->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $actor['nombre_artistico'] ?></title>

    <link rel="stylesheet" href="detalle.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="header/header.css">
    <link rel="stylesheet" href="footer/footer.css">
</head>
<body>

<?php include 'header/header.php'; ?>

<div class="detalle-container">

    <!-- PARTE SUPERIOR -->
    <div class="detalle-top">

        <!-- FOTO -->
        <img class="detalle-portada"
             src="<?= $actor['foto'] ?>"
             alt="<?= $actor['nombre_artistico'] ?>">

        <!-- INFO -->
        <div class="detalle-info">

            <h1><?= $actor['nombre_artistico'] ?></h1>

            <p><strong>Nombre:</strong> <?= $actor['nombre'] ?> <?= $actor['apellido1'] ?> <?= $actor['apellido2'] ?></p>

            <?php if (!empty($actor['fecha_nacimiento'])): ?>
                <p><strong>Fecha de nacimiento:</strong> <?= $actor['fecha_nacimiento'] ?></p>
            <?php endif; ?>

            <?php if (!empty($actor['fecha_fallecimiento'])): ?>
                <p><strong>Fallecimiento:</strong> <?= $actor['fecha_fallecimiento'] ?></p>
            <?php endif; ?>

            <?php if (!empty($actor['nacionalidad'])): ?>
                <p><strong>Nacionalidad:</strong> <?= $actor['nacionalidad'] ?></p>
            <?php endif; ?>

            <?php if (!empty($actor['altura'])): ?>
                <p><strong>Altura:</strong> <?= $actor['altura'] ?> m</p>
            <?php endif; ?>

            <?php if (!empty($actor['biografia'])): ?>
                <p><strong>Biografía:</strong> <?= $actor['biografia'] ?></p>
            <?php endif; ?>

        </div>
    </div>

    <!-- FILMOGRAFÍA -->
    <h2 style="margin-top:40px;">Filmografía</h2>

    <div class="actores-container">

        <?php if (count($peliculas) > 0): ?>
            <?php foreach ($peliculas as $peli): ?>
                
                <div class="actor-card"
                     onclick="window.location.href='detalle.php?tipo=pelicula&id=<?= $peli['id'] ?>'">

                    <img src="<?= $peli['url_portada'] ?>" alt="<?= $peli['titulo'] ?>">

                    <h4><?= $peli['titulo'] ?></h4>

                    <?php if (!empty($peli['personaje'])): ?>
                        <p><?= $peli['personaje'] ?></p>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p>Este actor no tiene películas registradas.</p>
        <?php endif; ?>

    </div>

</div>

<?php include 'footer/footer.html'; ?>

</body>
</html>