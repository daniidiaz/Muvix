<?php
// Solo visual por ahora
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="registro.css">
    <link rel="stylesheet" href="../footer/footer.css">
</head>
<body>

<div class="register-container">

    <!-- LOGO MOVIX ANIMADO -->
    <div class="logo-text">
        <span>M</span><span>U</span><span>V</span><span>I</span><span>X</span>
    </div>

    <div class="register-box">
        <h2>Crear cuenta</h2>

        <!-- Aviso de campos obligatorios -->
        <p class="required-note">Los campos marcados con <span class="required">*</span> son obligatorios</p>

        <form action="../procesar_registro.php" method="POST" class="registro-form">

            <div class="form-grid">

                <div class="input-group">
                    <label for="nombre">Nombre <span class="required">*</span></label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="input-group">
                    <label for="apellido">Apellidos</label>
                    <input type="text" id="apellidos" name="apellido">
                </div>

                <div class="input-group">
                    <label for="password">Contraseña <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label for="password2">Repetir contraseña <span class="required">*</span></label>
                    <input type="password" id="password2" name="password2" required>
                </div>

                <div class="input-group full-width">
                    <label for="email">Correo electrónico <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="usuario@email.com" required>
                </div>

                <div class="input-group full-width">
                    <label for="fecha_nacimiento">Fecha de nacimiento <span class="required">*</span></label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>

            </div>

            <button type="submit" class="btn-register">Crear cuenta</button>

        </form>

        <p class="login-text">
            ¿Ya tienes cuenta?
            <a href="../login/login.php">Iniciar sesión</a>
        </p>
    </div>
</div>

<?php include '../footer/footer.html'; ?>

</body>
</html>
