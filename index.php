<?php
    // Pagina principal: catalogo de ejercicios. Los usuarios con sesion iniciada ven ademas los botones para agregar, editar y borrar ejercicios.
    // Inicia la sesion para poder usar $_SESSION en esta pagina
    session_start(); // Para guardar quien inicio la sesion

    // Conexión a la base de datos
    require_once('model/database.php');
    require_once('model/exercise_db.php');

    // Recibir la acción del formulario
    $action = filter_input(INPUT_POST, 'action');
    // if ($action == 'add_exercise') {
    //     echo "<pre>";
    //     print_r($_POST);
    //     echo "</pre>";
    //     exit();
    // }

    if ($action == 'add_exercise') {
        echo "Enter Luis Mont";
        // Verificar que el usuario haya iniciado sesión
        if (empty($_SESSION['username'])) {
            header('Location: login.php');
            exit();
        }

        // Recibir los datos del formulario
        $exercise_name = trim(filter_input(INPUT_POST, 'exercise_name') ?? '');
        $muscle_group_id = filter_input(INPUT_POST, 'muscle_group_id', FILTER_VALIDATE_INT);
        $equipment = trim(filter_input(INPUT_POST, 'equipment') ?? '');
        $difficulty = filter_input(INPUT_POST, 'difficulty');
        $instructions = trim(filter_input(INPUT_POST, 'instructions') ?? '');

        // Validar los datos
        if ($exercise_name === '' || strlen($exercise_name) > 100 ||
            !$muscle_group_id || $muscle_group_id < 1 ||
            $equipment === '' || strlen($equipment) > 60 ||
            $instructions === '' ||
            !in_array($difficulty, ['Beginner', 'Intermediate', 'Advanced'], true)) {
            exit('Invalid exercise data.');
        }

        // Insertar ejercicio en MySQL
        add_exercise($muscle_group_id, $exercise_name, $equipment, $difficulty, $instructions);

        header('Location: saved_routine.html');
        echo "Exit Luis Mont";
        exit();
    }

    // Obtener el grupo muscular seleccionado
    // Agregar ejercicio a la rutina
    if ($action == 'add_to_routine') {
        echo "Enter Routine";
        // Recibir los datos
        $exercise_id = filter_input(INPUT_POST, 'exercise_id', FILTER_VALIDATE_INT);
        $sets = filter_input(INPUT_POST, 'sets', FILTER_VALIDATE_INT);
        $reps = filter_input(INPUT_POST, 'reps', FILTER_VALIDATE_INT);
        $weight = filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT);

        // Validar los datos
        if (!$exercise_id || $exercise_id < 1 ||
            $sets < 1 || $sets > 20 ||
            $reps < 1 || $reps > 100 ||
            $weight === false || $weight === null || $weight < 0) {
            exit('Invalid routine data.');
        }

        // Buscar el ejercicio en MySQL
        $query = "SELECT exercises.*,
                        muscle_groups.muscle_group_name
                FROM exercises
                INNER JOIN muscle_groups
                ON exercises.muscle_group_id = muscle_groups.muscle_group_id
                WHERE exercises.exercise_id = :exercise_id";

        $statement = $db->prepare($query);
        $statement->bindValue(':exercise_id', $exercise_id, PDO::PARAM_INT);
        $statement->execute();

        $exercise = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        if (!$exercise) {
            exit('Exercise not found.');
        }

        // Guardar el ejercicio en la sesión
        $_SESSION['routine'][$exercise_id] = [
            'exercise_id' => $exercise_id,
            'exercise_name' => $exercise['exercise_name'],
            'muscle_group_name' => $exercise['muscle_group_name'],
            'equipment' => $exercise['equipment'],
            'sets' => $sets,
            'reps' => $reps,
            'weight' => $weight
        ];

        header('Location: index.php');
        echo "Exit Routine";
        exit();
    }

    // Efrain Start
    if ($action == 'update_exercise') {
        echo "Enter Edit";
        header('Location: index.php');
        echo "Exit Edit";
        exit();
    }

    if ($action == 'delete_exercise') {
        echo "Enter Delete";
        $exercise_id = filter_input(INPUT_POST, 'exercise_id', FILTER_VALIDATE_INT);
        delete_exercise($exercise_id);

        header('Location: index.php');
        echo "Exit Delete";
        exit();
    }
    // Efrain End

    // Obtener el grupo muscular seleccionado
    $muscle_group_id = filter_input(
        INPUT_GET,
        'muscle_group_id',
        FILTER_VALIDATE_INT
    );
        // Consulta SQL
        $query = "SELECT exercises.exercise_id,
                        exercises.exercise_name,
                        muscle_groups.muscle_group_name,
                        exercises.equipment,
                        exercises.difficulty,
                        exercises.instructions
                FROM exercises
                INNER JOIN muscle_groups
                ON exercises.muscle_group_id = muscle_groups.muscle_group_id";

        // Filtrar por grupo muscular
    if ($muscle_group_id > 0) {
        $query .= " WHERE exercises.muscle_group_id = :muscle_group_id";
    }

    // Preparar la consulta
    $statement = $db->prepare($query);

    // Asignar el ID del grupo muscular
    if ($muscle_group_id > 0) {
        $statement->bindValue(':muscle_group_id', 
                            $muscle_group_id, 
                            PDO::PARAM_INT);
    }

    // Ejecutar la consulta
    $statement->execute();

    // Guardar todos los ejercicios
    $exercises = $statement->fetchAll(PDO::FETCH_ASSOC);

    $statement->closeCursor();

    // Obtener todos los grupos musculares
    $query_groups = "SELECT * FROM muscle_groups";

    $statement = $db->prepare($query_groups);
    $statement->execute();

    $muscle_groups = $statement->fetchAll(PDO::FETCH_ASSOC);

    $statement->closeCursor();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise Catalog | Workout Routine Manager</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="index.html" class="brand">
                FitTrack PHP
                <span>Exercise &amp; Workout Routine Manager</span>
            </a>
            <nav class="main-nav">
                <!-- PHP TODO: Dynamically show count from $_SESSION['routine'], and toggle "+ Add Exercise" / "Logout" based on $_SESSION['username'] -->
                <a href="index.html" class="active">Exercise Catalog</a>
                <a href="routine_builder.html">Active Routine (3)</a>
                <a href="saved_routine.html">Saved Routines</a>
                 <!-- Capitulo 12 del libro -->
                  <!-- Si hay sesion iniciada muestra + Add Exercise y Logout; si no, muestra Login / Register -->
                <?php if (isset($_SESSION['username'])) : ?>
                    <a href="exercise_form.php">+ Add Exercise</a>
                    <a href="logout.php">Logout</a>
                <?php else : ?>
                    <a href="login.php">Login / Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="dev-banner">
            <strong>Starter Front-End Template:</strong> The 15 exercises below are hardcoded from
            <code>exercise_tracker.sql</code>. Replace this static markup with a PHP <code>foreach</code>
            loop querying your MySQL <code>exercises</code> and <code>muscle_groups</code> tables via PDO.
        </div>

        <div class="page-header">
            <div>
                <h1>Exercise Catalog</h1>
                <p class="subtitle">Browse exercises by muscle group and add them to your active workout routine.</p>
            </div>
            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                <a href="routine_builder.html" class="btn btn-secondary">View Active Routine (3)</a>
                <!-- El boton de agregar ejercicio solo se muestra si hay un usuario con sesion iniciada -->
                <!-- Capitulo 12 del libro -->
                <?php if (isset($_SESSION['username'])) : ?>
                    <a href="exercise_form.php" class="btn btn-primary">+ Add New Exercise</a>
                <?php endif; ?>
            </div>
        </div>

  <!-- Muscle Group Filter Bar -->
<div class="filter-bar">

    <a href="index.php"
       class="filter-pill <?= !$muscle_group_id ? 'active' : '' ?>">
        All Groups
    </a>

    <?php foreach ($muscle_groups as $group): ?>

        <a href="?muscle_group_id=<?= (int)$group['muscle_group_id'] ?>"
           class="filter-pill <?= $muscle_group_id == $group['muscle_group_id'] ? 'active' : '' ?>">

            <?= htmlspecialchars($group['muscle_group_name']) ?>

        </a>

    <?php endforeach; ?>

</div>

<!-- Exercise Cards Grid -->
<section class="exercise-grid">

    <?php foreach ($exercises as $exercise): ?>

        <article class="exercise-card">
            <div>
                <h3><?= htmlspecialchars($exercise['exercise_name']) ?></h3>

                <div class="meta-row">
                    <span class="badge badge-group">
                        <?= htmlspecialchars($exercise['muscle_group_name']) ?>
                    </span>

                    <span class="badge badge-<?= htmlspecialchars(strtolower($exercise['difficulty'])) ?>">
                        <?= htmlspecialchars($exercise['difficulty']) ?>
                    </span>

                    <span>Equipment:
                        <strong><?= htmlspecialchars($exercise['equipment']) ?></strong>
                    </span>
                </div>

                <p class="instructions-text">
                    <?= htmlspecialchars($exercise['instructions']) ?>
                </p>
            </div>

            <div class="card-actions">

                <form action="index.php" method="post" class="routine-quick-form">

                    <input type="hidden" name="action" value="add_to_routine">

                    <input type="hidden" name="exercise_id"
                           value="<?= (int)$exercise['exercise_id'] ?>">

                    <input type="number" name="sets" value="3"
                           min="1" max="20" aria-label="Sets" required>

                    <input type="number" name="reps" value="10"
                           min="1" max="100" aria-label="Reps" required>

                    <input type="number" name="weight" value="0"
                           min="0" step="0.5" aria-label="Weight" required>

                    <button type="submit" class="btn btn-primary btn-sm">
                        + Routine
                    </button>

                </form>

                <?php if (!empty($_SESSION['username'])): ?>

                    <div class="admin-actions">

                        <!-- <a href="exercise_form.html?exercise_id=<?= (int)$exercise['exercise_id'] ?>"
                           class="btn btn-secondary btn-sm">Edit</a> -->
                        
                        <form action="exercise_form.php" method="post" style="display:inline;">
                            
                            <input type="hidden" name="action" value="update_exercise">

                            <input type="hidden" name="exercise_id"
                                   value="<?= (int)$exercise['exercise_id'] ?>">

                            <button type="submit" class="btn btn-secondary btn-sm">
                                Edit
                            </button>

                        </form>

                        <form action="index.php" method="post" style="display:inline;">
                            
                            <input type="hidden" name="action" value="delete_exercise">

                            <input type="hidden" name="exercise_id"
                                   value="<?= (int)$exercise['exercise_id'] ?>">

                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </div>

                <?php endif; ?>

            </div>
        </article>

    <?php endforeach; ?>

</section>

    </main>

    <footer class="site-footer">
        PHP &amp; MySQL Final Project &bull; Starter Front-End Template
    </footer>
</body>
</html>
