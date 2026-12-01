<?php
    // Kartanien
    // ==== BASADO EN EL DATABASE DEL CH05 (Cambio: base de datos, usuario y contraseña) ==== //
    // Este archivo conecta la pagina con la base de datos MySQL.
    // Guarda en $db la conexion (PDO) que usan las funciones de exercise_db.php y users_db.php.
    // Si la conexion falla, muestra la pagina database_error.php con el mensaje y detiene todo.

    $dsn = 'mysql:host=localhost;dbname=exercise_tracker';
    $username = 'exercise_user';
    $password = 'pa55word';

    try {
        $db = new PDO($dsn, $username, $password);
    } catch (PDOException $e) {
        $error_message = $e->getMessage();
        include('database_error.php');
        exit();
    }
?>