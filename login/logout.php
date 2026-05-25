<?php
session_start();
session_unset();   // Borra variables de sesión
session_destroy(); // Elimina la sesión

// Volver al inicio
header("Location: ../index.php");
exit;
