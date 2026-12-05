<?php
// Kartanien
// Pagina de Login / Registro: inicia sesion con un usuario existente o registra un usuario nuevo, segun la accion recibida
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require('model/database.php');
require('model/users_db.php');

// filter_input de ch05 de product manager
// Lee la accion que llega por POST; si no hay, la busca en GET; si tampoco, usa 'show_login' (solo mostrar la pagina)
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'show_login';
    }
}

// Lee de la URL (GET) si el usuario acaba de registrarse
$registered = filter_input(INPUT_GET, 'registered', FILTER_VALIDATE_INT);

// Switch del capitulo 12 del libro
// Segun el valor de $action decide que hacer: iniciar sesion (login) o registrar un usuario (register)
switch($action) {
    // Inicia sesion: busca al usuario y comprueba su contraseña
    case 'login':
        $username = filter_input(INPUT_POST, 'username');
        $password = filter_input(INPUT_POST, 'password');
        $user = get_user($username);

        // Capitulo 21 se usan password_verify y el hash
        // Capitulo 12 o 21 se usa $_SESSION['']
        // Capitulo 5 se sua el header() y el exit()
        // Si el usuario existe y la contraseña coincide con el hash, guarda el usuario en la sesion y va al catalogo;
        // si no, guarda un mensaje de error
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        }
        else {
            $login_message = 'Usuario o contraseña incorrectos.';
        }
        break;

    // Registra un usuario nuevo: valida usuario, correo y contraseña, y lo guarda con la contraseña encriptada
    case 'register':
        $username = filter_input(INPUT_POST, 'username');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = filter_input(INPUT_POST, 'password');
        $confirmation = filter_input(INPUT_POST, 'confirm_password');

        // Capitulo 15 del libro ejemplo de ch15 validate
        // Patrones de validacion: usuario de 3 a 50 letras, numeros o guion bajo;
        // contraseña de 8+ caracteres con al menos un digito, un simbolo y una mayuscula
        $username_pattern = '/^[a-zA-Z0-9_]{3,50}$/';
        $password_pattern = '/^(?=.*[[:digit:]])(?=.*[[:punct:]])(?=.*[[:upper:]])[[:print:]]{8,}$/';
        
        // Capitulo 15 del libro contiene el preg_match
        // Valida que el usuario cumpla el patron
        if (!preg_match($username_pattern, $username)) {
            $register_message = 'El usuario debe tener de 3 a 50 letras, numeros o guion bajo.';
        }
        // Valida que el correo sea valido
        else if ($email === false || $email === null) {
            $register_message = 'El correo electronico no es valido.';
        }
        // Valida que la contraseña y su confirmacion sean iguales
        else if ($password !== $confirmation) {
            $register_message = 'La contraseña y la confirmación no coinciden.';
        }
        // Valida que la contraseña cumpla el patron
        else if (!preg_match($password_pattern, $password)) {
            $register_message = 'La contraseña debe tener al menos 8 caracteres, un digito, un simbolo y una mayuscula.';
        }
        // Si todo es valido, revisa si el usuario ya existe y, si no, lo registra
        else {
            $existing_user = get_user($username);
            // Si ya hay un usuario con ese nombre, guarda un mensaje de error
            if ($existing_user) {
                $register_message = 'Ese usuario ya existe.';
            }
            // Capitulo 21 del libro contiene el password_hash
            // Si no existe, encripta la contraseña, guarda al usuario y regresa a login.php
            else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                // Cap. 15 (excepciones): intenta guardar al usuario; si la base de datos falla, atrapa el error y muestra un mensaje
                try {
                    add_user($username, $email, $password_hash);
                    header("Location: login.php?registered=1");     // ?registered=1 avisa a login.php que el registro fue exitoso (para mostrar un mensaje)
                    exit();
                } catch (PDOException $e) {
                    $register_message = 'No se pudo crear la cuenta.';
                }
            }
        }
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &amp; Register | Workout Routine Manager</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="brand">
                FitTrack PHP
                <span>Exercise &amp; Workout Routine Manager</span>
            </a>
            <nav class="main-nav">
                <a href="index.php">Exercise Catalog</a>
                <a href="routine_builder.php">Active Routine (<?= !isset($_SESSION['routine']) ? 0 : count($_SESSION['routine']) ?>)</a>
                <a href="saved_routine.html">Saved Routines</a>

                <!-- Capitulo 12 del libro -->
                <!-- Si hay sesion iniciada muestra + Add Exercise y Logout; si no, muestra Login / Register -->
                <?php if (isset($_SESSION['username'])) : ?> 
                    <a href="exercise_form.php">+ Add Exercise</a>
                    <a href="logout.php">Logout</a>
                <?php else : ?>
                    <a href="login.php" class="active">Login / Register</a>
                <?php endif; ?>
                
            </nav>
        </div>
    </header>

    <main class="container">

        <div class="two-col-grid">
            <!-- Login Card -->
            <section class="card">
                <h2 style="color: var(--navy); margin-bottom: 0.35rem;">Sign In</h2>
                <p class="subtitle" style="margin-bottom: 1.1rem;">Log in to manage exercises in the database.</p>

                <!-- Si llego con ?registered=1 (recien registrado), muestra un aviso de exito -->
                <?php if ($registered == 1) : ?>
                    <p class="success">Cuenta creada con éxito. Ya puedes iniciar sesión.</p>
                <?php endif; ?>

                <!-- Capitulo 12 del libro y 7 del htmlspecialchars() -->
                <!-- Si hay un mensaje de error de login, lo muestra (con htmlspecialchars para que sea seguro) -->
                <?php if (isset($login_message)) : ?>
                    <p class="error"><?php echo htmlspecialchars($login_message); ?></p>
                <?php endif; ?>

                <form action="login.php" method="post">
                    <input type="hidden" name="action" value="login">

                    <div class="form-group">
                        <label for="login_username">Username</label>
                        <input type="text" id="login_username" name="username" class="form-control"
                                placeholder="e.g., admin" required>
                    </div>

                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <input type="password" id="login_password" name="password" class="form-control"
                               placeholder="Enter password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Log In</button>
                </form>
            </section>

            <!-- Registration Card -->
            <section class="card">
                <h2 style="color: var(--navy); margin-bottom: 0.35rem;">Create an Account</h2>
                <p class="subtitle" style="margin-bottom: 1.1rem;">Register a new authorized editor account.</p>

                
                <!-- Capitulo 12 del libro y 7 del htmlspecialchars() -->
                <!-- Si hay un mensaje de error de registro, lo muestra (con htmlspecialchars para que sea seguro) -->
                <?php if (isset($register_message)) : ?>
                    <p class="error"><?php echo htmlspecialchars($register_message); ?></p>
                <?php endif; ?>

                <form action="login.php" method="post">
                    <input type="hidden" name="action" value="register">

                    <div class="form-group">
                        <label for="reg_username">Username (Primary Key)</label>
                        <input type="text" id="reg_username" name="username" class="form-control"
                               placeholder="Letters, numbers, underscores (3–50 chars)" required>
                    </div>

                    <div class="form-group">
                        <label for="reg_email">Email Address</label>
                        <input type="email" id="reg_email" name="email" class="form-control"
                               placeholder="coach@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="reg_password">Password</label>
                        <input type="password" id="reg_password" name="password" class="form-control"
                               placeholder="Create a strong password" required>
                    </div>

                    <div class="form-group">
                        <label for="reg_confirm">Confirm Password</label>
                        <input type="password" id="reg_confirm" name="confirm_password" class="form-control"
                               placeholder="Re-enter password" required>
                    </div>

                    <button type="submit" class="btn btn-secondary">Register Account</button>
                </form>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        PHP &amp; MySQL Capstone Project &bull; Starter Front-End Template
    </footer>
</body>
</html>
