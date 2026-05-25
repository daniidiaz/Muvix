<?php
/* ==========================================================================
   1. CONEXIÓN PDO
   ========================================================================== */

$host = "localhost";
$user = "muvixdb";
$pass = "Passw0rd";
$dbname = "muvixdb";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}


/* ==========================================================================
   2. USUARIOS
   ========================================================================== */

function crearUsuario($nombre, $apellido, $email, $passwordHash, $fechaNacimiento) {
    global $pdo;

    $sql = "INSERT INTO usuarios (nombre, apellido, email, password, fecha_nacimiento)
            VALUES (:nombre, :apellido, :email, :password, :fecha_nacimiento)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':nombre' => $nombre,
        ':apellido' => $apellido,
        ':email' => $email,
        ':password' => $passwordHash,
        ':fecha_nacimiento'=> $fechaNacimiento
    ]);
}

function emailExiste($email) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
}


/* ==========================================================================
   3. VIDEOJUEGOS
   ========================================================================== */

function obtenerVideojuegosRecientes() {
    global $pdo;
    return $pdo->query("SELECT * FROM videojuegos ORDER BY fecha_lanzamiento DESC LIMIT 5")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerTodosLosVideojuegos() {
    global $pdo;
    return $pdo->query("SELECT * FROM videojuegos ORDER BY fecha_lanzamiento DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerVideojuegoPorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM videojuegos WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


/* ==========================================================================
   4. PELÍCULAS
   ========================================================================== */

function obtenerPeliculasRecientes() {
    global $pdo;
    return $pdo->query("SELECT * FROM peliculas ORDER BY fecha_lanzamiento DESC LIMIT 5")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerTodasLasPeliculas() {
    global $pdo;
    return $pdo->query("SELECT * FROM peliculas ORDER BY fecha_lanzamiento DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerPeliculaPorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM peliculas WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


/* ==========================================================================
   5. SERIES
   ========================================================================== */

function obtenerSeriesRecientes() {
    global $pdo;
    return $pdo->query("SELECT * FROM series ORDER BY fecha_lanzamiento DESC LIMIT 5")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerTodasLasSeries() {
    global $pdo;
    return $pdo->query("SELECT * FROM series ORDER BY fecha_lanzamiento DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerSeriePorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM series WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


/* ==========================================================================
   6. LIBROS
   ========================================================================== */

function obtenerLibrosRecientes() {
    global $pdo;
    return $pdo->query("SELECT * FROM libros ORDER BY fecha_lanzamiento DESC LIMIT 5")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerTodosLosLibros() {
    global $pdo;
    return $pdo->query("SELECT * FROM libros ORDER BY fecha_lanzamiento DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
}

/* 🔥 CORREGIDO (ANTES ESTABA MAL EL NOMBRE) */
function obtenerLibroPorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


/* ==========================================================================
   7. CANCIONES
   ========================================================================== */

function obtenerCancionesRecientes() {
    global $pdo;
    return $pdo->query("SELECT * FROM canciones ORDER BY fecha_lanzamiento DESC LIMIT 5")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerTodosLasCanciones() {
    global $pdo;
    return $pdo->query("SELECT * FROM canciones ORDER BY fecha_lanzamiento DESC")
               ->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerCancionPorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM canciones WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ==========================================
   PAGINACIÓN GENÉRICA
========================================== */

// Obtener con límite + offset
function obtenerConPaginacion($tabla, $limit, $offset) {
    global $pdo;

    $sql = "SELECT * FROM $tabla ORDER BY fecha_lanzamiento DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Contar total registros
function contarTotal($tabla) {
    global $pdo;

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

/* =========================
   GUARDAR RESEÑA
========================= */
function guardarResena($tipo, $usuarioId, $itemId, $comentario)
{
    global $pdo;

    $tablas = [
        'pelicula'   => 'usuarios_peliculas',
        'serie'      => 'usuarios_series',
        'videojuego' => 'usuarios_videojuegos',
        'libro'      => 'usuarios_libros',
        'cancion'    => 'usuarios_canciones'
    ];

    $campos = [
        'pelicula'   => 'pelicula_id',
        'serie'      => 'serie_id',
        'videojuego' => 'videojuego_id',
        'libro'      => 'libro_id',
        'cancion'    => 'cancion_id'
    ];

    $tabla = $tablas[$tipo];
    $campo = $campos[$tipo];

    $stmt = $pdo->prepare("
        INSERT INTO $tabla
        (
            usuario_id,
            $campo,
            comentario,
            fecha_creacion,
            estado,
            likes,
            dislikes
        )
        VALUES
        (
            ?,
            ?,
            ?,
            NOW(),
            1,
            0,
            0
        )
    ");

    $stmt->execute([
        $usuarioId,
        $itemId,
        $comentario
    ]);
}



/* =========================
   OBTENER RESEÑAS
========================= */
function obtenerResenas($tipo, $itemId)
{
    global $pdo;

    $tablas = [
        'pelicula'   => 'usuarios_peliculas',
        'serie'      => 'usuarios_series',
        'videojuego' => 'usuarios_videojuegos',
        'libro'      => 'usuarios_libros',
        'cancion'    => 'usuarios_canciones'
    ];

    $campos = [
        'pelicula'   => 'pelicula_id',
        'serie'      => 'serie_id',
        'videojuego' => 'videojuego_id',
        'libro'      => 'libro_id',
        'cancion'    => 'cancion_id'
    ];

    $tabla = $tablas[$tipo];
    $campo = $campos[$tipo];

    $stmt = $pdo->prepare("
        SELECT 
            u.nombre,
            r.comentario,
            r.fecha_creacion
        FROM $tabla r

        JOIN usuarios u
        ON u.id = r.usuario_id

        WHERE r.$campo = ?

        ORDER BY r.fecha_creacion DESC
    ");

    $stmt->execute([$itemId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}