<?php
// Kartanien
// Formulario para agregar y editar ejercicios (solo con sesion iniciada).
// Segun la accion que reciba, agrega, actualiza, borra o carga un ejercicio para editarlo, y despues muestra el formulario.

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require('model/database.php');
require('model/exercise_db.php');

// Capitulo 12 ($_SESSION e isset) y capitulo 5 (header):
// si no hay sesion iniciada, manda al usuario a login.php y detiene la pagina
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$muscle_groups = get_muscle_groups();       // Trae los grupos musculares de la base de datos para llenar el select del formulario

// filter_input igual de ch05 de product manager y login.php
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'show_form';
    }
}

// Switch del capitulo 12 del libro
// Segun el valor de $action decide que hacer: agregar, actualizar, borrar o cargar un ejercicio para editarlo
switch($action) {
    
    // Agrega un ejercicio nuevo: valida los campos del formulario y lo inserta en la base de datos
    case 'add_exercise':
        $exercise_name   = filter_input(INPUT_POST, 'exercise_name');
        $muscle_group_id = filter_input(INPUT_POST, 'muscle_group_id', FILTER_VALIDATE_INT);
        $equipment       = filter_input(INPUT_POST, 'equipment');
        $difficulty      = filter_input(INPUT_POST, 'difficulty');
        $instructions    = filter_input(INPUT_POST, 'instructions');

        // Codigo similar al de ch05/product_manager/index.php
        // Si falta algun campo (o el grupo muscular no es un numero valido), guarda un mensaje de error;
        // si todo esta completo, pasa al else para guardar el ejercicio
        if ($exercise_name == NULL || $muscle_group_id == NULL || $muscle_group_id == FALSE ||
            $equipment == NULL || $difficulty == NULL || $instructions == NULL) {
            $error_message = 'Por favor completa todos los campos.';
        } else {
            // Capitulo 15 (try/catch)
            // try/catch igual que el de model/database.php (ch05): PDOException atrapa errores de la base de datos
            // Intenta guardar el ejercicio y volver al catalogo; si la base de datos falla, se queda aqui y guarda un mensaje de error
            try {
                // Validar los datos
                if ($exercise_name === '' || strlen($exercise_name) > 100 ||
                    !$muscle_group_id || $muscle_group_id < 1 ||
                    $equipment === '' || strlen($equipment) > 60 ||
                    $instructions === '' ||
                    !in_array($difficulty, ['Beginner', 'Intermediate', 'Advanced'], true)) {
                    exit('Invalid exercise data.');
                }
                add_exercise($muscle_group_id, $exercise_name, $equipment, $difficulty, $instructions);
                header("Location: index.php");
                exit();
            } catch (PDOException $e) {
                $error_message = 'No se pudo guardar el ejercicio.';
            }
        }
        break;

    // Actualiza un ejercicio existente: valida los campos (incluido el id) y guarda los cambios
    case 'update_exercise':
        $exercise_id     = filter_input(INPUT_POST, 'exercise_id', FILTER_VALIDATE_INT);
        $exercise_name   = filter_input(INPUT_POST, 'exercise_name');
        $muscle_group_id = filter_input(INPUT_POST, 'muscle_group_id', FILTER_VALIDATE_INT);
        $equipment       = filter_input(INPUT_POST, 'equipment');
        $difficulty      = filter_input(INPUT_POST, 'difficulty');
        $instructions    = filter_input(INPUT_POST, 'instructions');

        // Si falta el id o algun campo, guarda un mensaje de error;
        // si todo esta completo, pasa al else para actualizar el ejercicio
        if ($exercise_id == NULL || $exercise_id == FALSE ||
            $exercise_name == NULL || $muscle_group_id == NULL || $muscle_group_id == FALSE ||
            $equipment == NULL || $difficulty == NULL || $instructions == NULL) {
            $error_message = 'Por favor completa todos los campos.';
        } else {
            // try/catch igual que el de model/database.php (ch05): PDOException atrapa errores de la base de datos
            // Intenta actualizar el ejercicio y volver al catalogo; si la base de datos falla, se queda aqui y guarda un mensaje de error
            try {
                // Validar los datos
                if ($exercise_name === '' || strlen($exercise_name) > 100 ||
                    !$muscle_group_id || $muscle_group_id < 1 ||
                    $equipment === '' || strlen($equipment) > 60 ||
                    $instructions === '' ||
                    !in_array($difficulty, ['Beginner', 'Intermediate', 'Advanced'], true)) {
                    exit('Invalid exercise data.');
                }
                update_exercise($exercise_id, $muscle_group_id, $exercise_name, $equipment, $difficulty, $instructions);
                header("Location: index.php");
                exit();
            } catch (PDOException $e) {
                $error_message = 'No se pudo actualizar el ejercicio.';
            }
        }
        // Si hubo error, recargar el ejercicio para seguir en modo Edit
        $exercise = get_exercise($exercise_id);
        break;
    
    // Muestra el formulario en modo Edit: carga por GET los datos del ejercicio para rellenar los campos
    case 'show_edit_form':
        $exercise_id = filter_input(INPUT_POST, 'exercise_id', FILTER_VALIDATE_INT);
        $exercise = get_exercise($exercise_id);
        
        // Si no se encontro ningun ejercicio con ese id, guarda un mensaje de error y deja el formulario vacio (modo Add)
        if ($exercise == FALSE) {
            $error_message = 'El ejercicio no existe.';
            $exercise = NULL; 
        }
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add / Edit Exercise | Workout Routine Manager</title>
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
                    <a href="exercise_form.php" class="active">+ Add Exercise</a>
                    <a href="logout.php">Logout</a>
                <?php else : ?>
                    <a href="login.php">Login / Register</a>
                <?php endif; ?>

            </nav>
        </div>
    </header>

    <main class="container" style="max-width: 760px;">

        <div class="page-header">

            <!-- Si existe $exercise (modo Edit) el titulo dice Edit Exercise; si no (modo Add) dice Add New Exercise -->
            <h1><?php if (isset($exercise)) { echo 'Edit Exercise'; } else { echo 'Add New Exercise'; } ?></h1>
            <a href="index.php" class="btn btn-secondary">&larr; Back to Catalog</a>
        </div>

        <section class="card">
            <!-- Capitulo 12 del libro -->
            <!-- Si hay un mensaje de error, lo muestra (con htmlspecialchars para que sea seguro) -->
            <?php if (isset($error_message)) : ?>
                <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>


            <!-- Note: enctype="multipart/form-data" is required for the 4-person team's optional image upload -->
            <form action="exercise_form.php" method="post" enctype="multipart/form-data">
                <!-- Campos ocultos: action indica que hacer al enviar (update_exercise en modo Edit, add_exercise en modo Add) y exercise_id lleva el id del ejercicio que se edita -->
                <input type="hidden" name="action" value="<?php if (isset($exercise)) { echo 'update_exercise'; } else { echo 'add_exercise'; } ?>">
                <input type="hidden" name="exercise_id" value="<?php if (isset($exercise)) { echo htmlspecialchars($exercise['exercise_id']); } ?>">
                <!-- Advisory client-side limit (2 MB = 2,097,152 bytes); always enforce server-side in PHP -->
                <input type="hidden" name="MAX_FILE_SIZE" value="2097152">

                <div class="form-group">
                    <label for="exercise_name">Exercise Name</label>
                    <!-- En modo Edit rellena el campo con el nombre guardado; en modo Add queda vacio -->
                    <input type="text" id="exercise_name" name="exercise_name" class="form-control"
                           value="<?php if (isset($exercise)) { echo htmlspecialchars($exercise['exercise_name']); } ?>">
                </div>

                <div class="form-group">
                    <label for="muscle_group_id">Primary Muscle Group</label>
                    <select id="muscle_group_id" name="muscle_group_id" class="form-control" required>
                        <option value="">-- Select a Muscle Group --</option>
                        
                        <!-- Capitulo 12 del libro sobre foreach-->
                        <!-- Recorre los grupos musculares de la base de datos y crea un <option> por cada uno -->
                        <?php foreach ($muscle_groups as $muscle_group) : ?>
                            <option value="<?php echo htmlspecialchars($muscle_group['muscle_group_id']); ?>"
                                <?php if (isset($exercise) && $exercise['muscle_group_id'] == $muscle_group['muscle_group_id']) { echo 'selected'; } ?>>
                                <?php echo htmlspecialchars($muscle_group['muscle_group_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="equipment">Equipment</label>
                    <!-- En modo Edit rellena el campo con el equipo guardado; en modo Add queda vacio -->
                    <input type="text" id="equipment" name="equipment" class="form-control"
                           value="<?php if (isset($exercise)) { echo htmlspecialchars($exercise['equipment']); } ?>">
                </div>

                <div class="form-group">
                    <label>Difficulty Level</label>
                    <div class="radio-group">
                        <label>
                            <!-- En modo Edit marca este radio (checked) si la dificultad guardada es Beginner -->
                            <input type="radio" name="difficulty" value="Beginner"
                            <?php if (isset($exercise) && $exercise['difficulty'] == 'Beginner') { echo 'checked'; } ?>> Beginner
                        </label>
                        <label>
                            <!-- En modo Edit marca este radio (checked) si la dificultad guardada es Intermediate -->
                            <input type="radio" name="difficulty" value="Intermediate"
                            <?php if (isset($exercise) && $exercise['difficulty'] == 'Intermediate') { echo 'checked'; } ?>> Intermediate
                        </label>
                        <label>
                            <!-- En modo Edit marca este radio (checked) si la dificultad guardada es Advanced -->
                            <input type="radio" name="difficulty" value="Advanced"
                            <?php if (isset($exercise) && $exercise['difficulty'] == 'Advanced') { echo 'checked'; } ?>> Advanced
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="instructions">Form &amp; Execution Instructions</label>
                    <!-- En modo Edit rellena el textarea con las instrucciones guardadas; en modo Add queda vacio -->
                    <textarea id="instructions" name="instructions" rows="4" class="form-control" required><?php if (isset($exercise)) { echo htmlspecialchars($exercise['instructions']); } ?></textarea>
                </div>

                <!-- PHP TODO (4-Person Team - Section 4.6):
                     1. Check $_FILES['exercise_image']['error'] (UPLOAD_ERR_NO_FILE is OK; catch UPLOAD_ERR_INI_SIZE / UPLOAD_ERR_FORM_SIZE).
                     2. Enforce $_FILES['exercise_image']['size'] <= 2097152 (2 MB).
                     3. Validate real image type via exif_imagetype() / getimagesize() (IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF).
                     4. Rename file deterministically to exercise_{id}.{ext} (e.g., exercise_1.jpg) using the validated extension.
                     5. Save original to /images/originals/exercise_{id}.{ext}, generate 150px thumbnail in /images/thumbnails/exercise_{id}.{ext},
                        and store "exercise_{id}.{ext}" in exercises.image_filename. -->
                <div class="form-group" style="background: #f8fafc; padding: 0.9rem; border-radius: 6px; border: 1px dashed var(--border);">
                    <label for="exercise_image">Exercise Photo (Optional — Required for 4-Person Team)</label>
                    <input type="file" id="exercise_image" name="exercise_image" accept="image/jpeg,image/png,image/gif">
                    <span class="help-text">
                        Accepted formats: JPEG, PNG, GIF &bull; Max file size: <strong>2 MB (2,097,152 bytes)</strong>.<br>
                        Server validates image type, renames the file to <code>exercise_{id}.{ext}</code>
                        (e.g., <code>exercise_1.jpg</code>), saves the original to <code>/images/originals/</code>,
                        and generates a 150px thumbnail in <code>/images/thumbnails/</code>.
                    </span>
                </div>

                <div style="display: flex; gap: 0.65rem; margin-top: 1.25rem;">
                    <button type="submit" class="btn btn-primary">Save Exercise</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        PHP &amp; MySQL Capstone Project &bull; Starter Front-End Template
    </footer>
</body>
</html>
