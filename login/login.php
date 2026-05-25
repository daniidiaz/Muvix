<?php
session_start();
require_once "../data.php"; // conexión y funciones

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Buscar usuario
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario["password"])) {

        // Guardar datos en sesión
        $_SESSION["id"] = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["apellido"] = $usuario["apellido"];
        $_SESSION["admin"] = $usuario["admin"];


        // Redirigir al index
        echo "<script>alert('Bienvenido, inicio de sesión correcto'); window.location='../index.php';</script>";
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="../footer/footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-container">

    <!-- Logo MUVIX -->
    <h1 class="logo-text">
        <span>M</span><span>U</span><span>V</span><span>I</span><span>X</span>
    </h1>

    <div class="login-box">
        <h2>Iniciar sesión</h2>

        <?php if(isset($error)): ?>
            <p style="color:red; font-size:14px; margin-bottom:10px;">
            <?php echo $error; ?>
            </p>
        <?php endif; ?>


        <form action="login.php" method="POST">

            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="usuario@correo.com" required>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Contraseña" required>
            </div>

            <!-- Checkbox "recordarme" -->
            <div class="checkbox-group">
                <input type="checkbox" id="recordar" name="recordar">
                <label for="recordar">Mantener sesión iniciada</label>
            </div>

            <button type="submit" class="btn-login">Enviar</button>
        </form>

        <p class="register-text">
            ¿No tienes cuenta?
            <a href="../registro/registro.php">Crear cuenta</a>
        </p>
    </div>
</div>

<?php include '../footer/footer.html'; ?>

</body>
</html>
