<?php
require_once 'data.php';
session_start();

/* =========================
   RECIBIR PARÁMETROS
========================= */
$tipo = $_GET['tipo'] ?? null;
$id   = $_GET['id'] ?? null;

if(!$tipo || !$id){
    die("Elemento no encontrado.");
}

/* =========================
   NORMALIZAR TIPO
========================= */

$mapTipos = [
    'peliculas'=>'pelicula',
    'series'=>'serie',
    'videojuegos'=>'videojuego',
    'canciones'=>'cancion',
    'libros'=>'libro'
];

if(isset($mapTipos[$tipo])){
    $tipo=$mapTipos[$tipo];
}

/* =========================
   LOGIN
========================= */

$logado = isset($_SESSION['id']);


/* =========================
   GUARDAR RESEÑA
========================= */

if(
    isset($_POST['enviar_resena'])
    && $logado
){

    $resena=trim($_POST['resena']);

    if($resena!=""){

        guardarResena(
            $tipo,
            $_SESSION['id'],
            $id,
            $resena
        );

        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
    }
}


/* =========================
   CARGAR ELEMENTO
========================= */

$elemento=null;

switch($tipo){

    case 'videojuego':
        $elemento=obtenerVideojuegoPorId($id);
        break;

    case 'pelicula':
        $elemento=obtenerPeliculaPorId($id);
        break;

    case 'serie':
        $elemento=obtenerSeriePorId($id);
        break;

    case 'libro':
        $elemento=obtenerLibroPorId($id);
        break;

    case 'cancion':
        $elemento=obtenerCancionPorId($id);
        break;
}


if(!$elemento){
    die("No se encontró información.");
}


/* =========================
   CARGAR RESEÑAS
========================= */

$resenas=obtenerResenas($tipo,$id);


/* =========================
   ACTORES
========================= */

$actores=[];

if($tipo=="pelicula"){

$stmtActores=$pdo->prepare("
SELECT
a.id,
a.nombre_artistico,
a.foto,
ap.personaje

FROM actor_pelicula ap

JOIN actores a
ON ap.actor_id=a.id

WHERE ap.pelicula_id=?
");

$stmtActores->execute([$id]);

$actores=$stmtActores->fetchAll(PDO::FETCH_ASSOC);

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>
<?= $elemento['titulo'] ?>
</title>

<link rel="stylesheet" href="detalle.css">
<link rel="stylesheet" href="styles.css">

<link rel="stylesheet"
href="header/header.css">

<link rel="stylesheet"
href="footer/footer.css">

</head>

<body>

<?php include 'header/header.php'; ?>


<div class="detalle-container">

<div class="detalle-top">

<img
class="detalle-portada"
src="<?= $elemento['url_portada'] ?>"
>

<div class="detalle-info">

<h1>
<?= $elemento['titulo'] ?>
</h1>


<?php if(!empty($elemento['fecha_lanzamiento'])): ?>

<p>

<strong>Fecha:</strong>

<?= $elemento['fecha_lanzamiento'] ?>

</p>

<?php endif;?>


<?php if(!empty($elemento['duracion'])): ?>

<p>

<strong>Duración:</strong>

<?= $elemento['duracion'] ?>

</p>

<?php endif;?>


<?php if(!empty($elemento['isbn'])): ?>

<p>

<strong>ISBN:</strong>

<?= $elemento['isbn'] ?>

</p>

<?php endif;?>


<?php if(!empty($elemento['sinopsis'])): ?>

<p>

<strong>Sinopsis:</strong>

<?= $elemento['sinopsis'] ?>

</p>

<?php endif;?>


<?php if(!empty($elemento['audio'])): ?>

<audio controls>

<source
src="<?= $elemento['audio']?>"
type="audio/mpeg">

</audio>

<?php endif;?>

</div>

</div>



<?php

if(!empty($elemento['url_trailer'])):

$url=str_replace(
"watch?v=",
"embed/",
$elemento['url_trailer']
);

?>

<div class="detalle-trailer">

<iframe
src="<?= $url ?>"
allowfullscreen>
</iframe>

</div>

<?php endif;?>


<?php if($tipo=="pelicula"): ?>

<h2>Reparto</h2>

<div class="actores-container">

<?php foreach($actores as $actor): ?>

<div
class="actor-card"
onclick="window.location.href='actor.php?id=<?= $actor['id']?>'"
>

<img src="<?= $actor['foto']?>">

<h4>
<?= $actor['nombre_artistico'] ?>
</h4>

<p>
<?= $actor['personaje'] ?>
</p>

</div>

<?php endforeach;?>

</div>

<?php endif;?>

</div>



<div class="resenas">

<h2>Reseñas</h2>

<?php if($logado):?>

<form
method="POST"
class="form-resena">

<textarea
name="resena"
placeholder="¿Qué te ha parecido?"
required
></textarea>

<button
type="submit"
name="enviar_resena">

Enviar reseña

</button>

</form>

<?php else: ?>

<p>
Inicia sesión para escribir una reseña
</p>

<?php endif;?>



<?php foreach($resenas as $r):?>

<div class="resena-card">

<h4>

<?= htmlspecialchars($r['nombre']) ?>

</h4>

<p>

<?= htmlspecialchars($r['comentario']) ?>

</p>

<small>

<?= $r['fecha_creacion'] ?>

</small>

</div>

<?php endforeach;?>

</div>


<?php include 'footer/footer.html'; ?>

</body>
</html>