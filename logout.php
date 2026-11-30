<?php
session_start();

// Capitulo 21 del libro
$_SESSION = [];     // Vacia todos los datos guardados en la sesion
session_destroy();  // Destruye la sesion en el servidor

header("Location: login.php");
exit();
?>