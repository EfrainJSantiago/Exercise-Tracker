<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Capitulo 21 del libro
// $_SESSION = [];     // Vacia todos los datos guardados en la sesion
// session_destroy();  // Destruye la sesion en el servidor
unset($_SESSION['username']);

header("Location: login.php");
exit();
?>