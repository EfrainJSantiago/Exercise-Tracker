<!DOCTYPE html>
<html>
<!-- Kartanien -->
<!-- ==== BASADO EN DATABASE_ERROR DEL EJERCICIO CH04 ==== -->
<!-- Pagina que se muestra cuando database.php no puede conectarse a MySQL: avisa del problema y muestra el mensaje de error -->
<!-- Cambios: linea 8, 14, 17-20, 23, 28 -->

<!-- the head section -->
<head>
    <title>FitTrack PHP</title>
    <link rel="stylesheet" href="styles/main.css"/>
</head>

<!-- the body section -->
<body>
    <header><h1>FitTrack PHP</h1></header>

    <main>
        <h1>Database Error</h1>
        <p>There was an error connecting to the database.</p>
        <p>No se pudo conectar a la base de datos.</p>
        <p>Verifica que MySQL esté encendido.</p>
        
        <!-- htmlspecialchars protege el mensaje de error para que nadie ponga codigo malicioso ahi -->
        <p>Error message: <?php echo htmlspecialchars($error_message); ?></p>
        <p>&nbsp;</p>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> FitTrack PHP.</p>
    </footer>
</body>
</html>