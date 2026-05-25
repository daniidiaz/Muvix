<?php
include __DIR__ . '/data.php';

$q = trim($_GET['q'] ?? '');
$resultados = [];

if ($q !== '') {
    $like = "%$q%";

    // Tablas y rutas de detalle
    $tablas = [
        'peliculas' => 'detalle.php?tipo=pelicula&id=',
        'series' => 'detalle.php?tipo=serie&id=',
        'videojuegos' => 'detalle.php?tipo=videojuego&id=',
        'canciones' => 'detalle.php?tipo=cancion&id=',
        'libros' => 'detalle.php?tipo=libro&id='
    ];

    // 🔥 BUSCAR EN CONTENIDO (pelis, series, etc.)
    foreach ($tablas as $tabla => $urlBase) {
        $stmt = $pdo->prepare("SELECT id, titulo FROM $tabla WHERE titulo LIKE :like ORDER BY titulo LIMIT 10");
        $stmt->execute([':like' => $like]);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($filas as $fila) {
            $resultados[] = [
                'nombre' => $fila['titulo'],
                'tipo' => $tabla,
                'url' => $urlBase . $fila['id']
            ];
        }
    }

    // ⭐ NUEVO: BUSCAR ACTORES
    $stmt = $pdo->prepare("
        SELECT id, nombre_artistico
        FROM actores
        WHERE nombre_artistico LIKE :like
           OR nombre LIKE :like
           OR apellido1 LIKE :like
           OR apellido2 LIKE :like
        ORDER BY nombre_artistico
        LIMIT 10
    ");

    $stmt->execute([':like' => $like]);
    $actores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($actores as $actor) {
        $resultados[] = [
            'nombre' => $actor['nombre_artistico'],
            'tipo' => 'actor',
            'url' => 'actor.php?id=' . $actor['id']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($resultados);