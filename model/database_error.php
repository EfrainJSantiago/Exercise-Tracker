<!DOCTYPE html>
<html lang="en">

<!-- Kartanien & Efrain -->
<!-- ==== BASADO EN DATABASE_ERROR DEL EJERCICIO CH04 ==== -->
<!-- Pagina que se muestra cuando database.php no puede conectarse a MySQL: avisa del problema y muestra el mensaje de error -->
<!-- Cambios: linea 8, 14, 17-20, 23, 28 -->

<!-- the head section -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack PHP | Workout Routine Manager</title>
    <link rel="stylesheet" href="styles/main.css"/> <!-- Treat as if database error was outside of model -->
    <style>
        .footer-error-page {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<!-- the body section -->
<body>
    <header class="site-header">
        <div class="header-inner">
            <p class="brand">
                FitTrack PHP
                <span>Exercise &amp; Workout Routine Manager</span>
            </p>
        </div>
    </header>

    <main class="container">
         <div class="page-header">
            <div>
                <h1>Database Error</h1>
                <p class="subtitle">There was an error connecting to the database.</p>
                <p class="subtitle">No se pudo conectar a la base de datos.</p>
                <p class="subtitle">Verifica que MySQL esté encendido.</p>
            </div>
        </div>
        <div class="dev-banner">
            <!-- htmlspecialchars protege el mensaje de error para que nadie ponga codigo malicioso ahi -->
            <strong style="text-align: center;">Error message: </strong> <code><?php echo htmlspecialchars($error_message); ?></code>
            <p>&nbsp;</p>
        </div>
    </main>

    <footer class="site-footer footer-error-page">
        <p>&copy; <?php echo date("Y"); ?> FitTrack PHP.</p>
    </footer>
</body>
</html>