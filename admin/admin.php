<?php
session_start();

/* ====== PROTECCIÓN ADMIN ====== */
if (!isset($_SESSION["id"]) || empty($_SESSION["admin"])) {
    header("Location: /muvix/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h1>Panel de Administración</h1>

<p>Selecciona qué contenido deseas gestionar:</p>

<div class="admin-grid">

    <a href="gestionar.php?tabla=peliculas" class="admin-card">
        🎬 Películas
    </a>

    <a href="gestionar.php?tabla=series" class="admin-card">
        📺 Series
    </a>

    <a href="gestionar.php?tabla=videojuegos" class="admin-card">
        🎮 Videojuegos
    </a>

    <a href="gestionar.php?tabla=libros" class="admin-card">
        📚 Libros
    </a>

    <a href="gestionar.php?tabla=musica" class="admin-card">
        🎵 Música
    </a>

</div>

<br>

<a href="/muvix/index.php">⬅ Volver a Muvix</a>

</body>
</html>
