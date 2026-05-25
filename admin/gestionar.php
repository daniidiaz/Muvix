<?php
session_start();
require_once __DIR__ . '/../data.php';
require_once __DIR__ . '/config.php';

// 🔐 Seguridad: solo admin
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    die("Acceso denegado");
}

// Sección seleccionada
$seccion = $_GET['tabla'] ?? 'peliculas';

if (!isset($CRUD_CONFIG[$seccion])) {
    die("Sección no válida");
}

$config = $CRUD_CONFIG[$seccion];
$tabla  = $config['tabla'];
$campos = $config['campos'];

$idEditar = $_GET['id'] ?? null;
$editar = null;

/* ===========================
   EDITAR: cargar datos
   =========================== */
if ($idEditar) {
    $stmt = $pdo->prepare("SELECT * FROM $tabla WHERE id = ?");
    $stmt->execute([$idEditar]);
    $editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ===========================
   BORRAR
   =========================== */
if (isset($_GET['borrar'])) {
    $id = (int)$_GET['borrar'];
    $stmt = $pdo->prepare("DELETE FROM $tabla WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: gestionar.php?tabla=$seccion");
    exit;
}

/* ===========================
   GUARDAR (INSERT / UPDATE)
   =========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [];

    foreach ($campos as $campo => $info) {
        if ($info['tipo'] !== 'file') {
            $datos[$campo] = $_POST[$campo] ?? null;
        }
    }

    // INSERT
    if (empty($_POST['id'])) {

        $cols = implode(',', array_keys($datos));
        $vals = implode(',', array_fill(0, count($datos), '?'));

        $stmt = $pdo->prepare("INSERT INTO $tabla ($cols) VALUES ($vals)");
        $stmt->execute(array_values($datos));

        $idRegistro = $pdo->lastInsertId();

    } 
    // UPDATE
    else {

        $idRegistro = (int)$_POST['id'];

        $sets = [];
        foreach ($datos as $campo => $v) {
            $sets[] = "$campo = ?";
        }

        $sql = "UPDATE $tabla SET " . implode(',', $sets) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([...array_values($datos), $idRegistro]);
    }

    /* ===========================
       SUBIDA DE ARCHIVOS
       =========================== */
    $ext  = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    foreach ($campos as $campo => $info) {

        if ($info['tipo'] === 'file' && !empty($_FILES[$campo]['name'])) {

        $archivo = $_FILES[$campo];

        $ext  = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        /* 🔒 VALIDACIÓN SOLO MP3 PARA AUDIO */
        if ($campo === 'audio' && $seccion === 'canciones' && $ext !== 'mp3') {
            die("Solo se permiten archivos MP3");
        }

        $base = pathinfo($archivo['name'], PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);

            $nombreFinal = $idRegistro . '_' . $base . '.' . $ext;

            // PORTADAS
            if ($campo === 'url_portada') {

                $rutaBase = "../assets/$seccion/portadas/";
                $rutaBD   = "assets/$seccion/portadas/" . $nombreFinal;

            }
            // AUDIO (solo para canciones)
            elseif ($campo === 'audio' && $seccion === 'canciones') {

                $rutaBase = "../assets/musica/audios/";
                $rutaBD   = "assets/musica/audios/" . $nombreFinal;

            }
            // Otros archivos
            else {

                $rutaBase = "../assets/$seccion/";
                $rutaBD   = "assets/$seccion/" . $nombreFinal;

            }

            if (!is_dir($rutaBase)) {
                mkdir($rutaBase, 0777, true);
            }

            $rutaDestino = $rutaBase . $nombreFinal;

            if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
                $stmt = $pdo->prepare("UPDATE $tabla SET $campo = ? WHERE id = ?");
                $stmt->execute([$rutaBD, $idRegistro]);
            }
        }
    }

    header("Location: gestionar.php?tabla=$seccion");
    exit;
}

/* ===========================
   LISTADO
   =========================== */
$stmt = $pdo->query("SELECT * FROM $tabla ORDER BY id DESC");
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestionar <?= ucfirst($seccion) ?></title>
<link rel="stylesheet" href="gestionar.css">
</head>
<body>

<h1>Gestión de <?= ucfirst($seccion) ?></h1>

<div class="botonera">
    <a href="../index.php">🏠 Menú principal</a>
    <a href="admin.php">📂 Elegir otra tabla</a>
</div>

<!-- FORMULARIO -->
<form method="POST" enctype="multipart/form-data">

<?php if ($editar): ?>
    <input type="hidden" name="id" value="<?= $editar['id'] ?>">
<?php endif; ?>

<?php foreach ($campos as $campo => $info): ?>

<div>
<label><?= $info['label'] ?></label><br>

<?php if ($info['tipo'] === 'file'): ?>

    <input type="file" name="<?= $campo ?>">

    <?php if (!empty($editar[$campo])): ?>
        <br>
        <img src="../<?= $editar[$campo] ?>">
    <?php endif; ?>

<?php else: ?>

    <input
        type="<?= $info['tipo'] ?>"
        name="<?= $campo ?>"
        value="<?= htmlspecialchars($editar[$campo] ?? '') ?>"
        <?= !empty($info['requerido']) ? 'required' : '' ?>
    >

<?php endif; ?>

</div>

<?php endforeach; ?>

<button type="submit">Guardar</button>

</form>

<!-- LISTADO -->
<table>
<tr>
<th>ID</th>
<?php foreach ($campos as $campo => $info): ?>
<th><?= $info['label'] ?></th>
<?php endforeach; ?>
<th>Acciones</th>
</tr>

<?php foreach ($registros as $r): ?>
<tr>

<td><?= $r['id'] ?></td>

<?php foreach ($campos as $campo => $info): ?>
<td>

<?php if ($info['tipo'] === 'file' && !empty($r[$campo])): ?>
    <img src="../<?= $r[$campo] ?>">
<?php else: ?>
    <?= htmlspecialchars($r[$campo] ?? '') ?>
<?php endif; ?>

</td>
<?php endforeach; ?>

<td>
<a href="?tabla=<?= $seccion ?>&id=<?= $r['id'] ?>">✏️</a>
<a href="?tabla=<?= $seccion ?>&borrar=<?= $r['id'] ?>"
onclick="return confirm('¿Seguro que quieres borrar?')">🗑️</a>
</td>

</tr>
<?php endforeach; ?>

</table>

</body>
</html>
