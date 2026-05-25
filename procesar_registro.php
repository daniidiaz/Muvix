<?php
require_once "data.php";

// Recibir datos del formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];  // asegúrate que este input exista en el form
$email = $_POST['email'];
$password = $_POST['password'];
$password2 = $_POST['password2'];
$fechaNacimiento = $_POST['fecha_nacimiento'];


// Validaciones básicas
if ($password !== $password2) {
    die("Las contraseñas no coinciden.");
}

if (emailExiste($email)) {
    die("El correo ya está registrado.");
}

// Hashear contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Guardar en BD
if (crearUsuario($nombre, $apellido, $email, $passwordHash, $fechaNacimiento)) {
    echo "<script>
        alert('Usuario creado correctamente');
        window.location.href='index.php';
    </script>";
    exit();
} else {
    echo "Error al registrar el usuario.";
}

