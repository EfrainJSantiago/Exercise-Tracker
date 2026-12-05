<?php
// Kartanien
// ==== BASADO DEL PRODUCT_DB DEL EJERCICIO CH05 ==== // 
// Funciones para trabajar con la tabla exercises (y leer muscle_groups): agregar, consultar, actualizar y borrar ejercicios 

// Funcion igual que add_user de users_db
// Recibe grupo muscular, nombre, equipo, dificultad e instrucciones; los inserta como un nuevo ejercicio en la tabla exercises
function add_exercise($muscle_group_id, $exercise_name, $equipment, $difficulty, $instructions) {
    global $db;
    $query = 'INSERT INTO exercises
                 (muscle_group_id, exercise_name, equipment, difficulty, instructions)
              VALUES
                 (:muscle_group_id, :exercise_name, :equipment, :difficulty, :instructions)';
    $statement = $db->prepare($query);
    $statement->bindValue(':muscle_group_id', $muscle_group_id);
    $statement->bindValue(':exercise_name', $exercise_name);
    $statement->bindValue(':equipment', $equipment);
    $statement->bindValue(':difficulty', $difficulty);
    $statement->bindValue(':instructions', $instructions);
    $statement->execute();
    $statement->closeCursor();
}

// Funcion parecida a la de get_categories del ch05
// No recibe datos; devuelve todos los grupos musculares ordenados por muscle_group_id
function get_muscle_groups() {
    global $db;
    $query = 'SELECT * FROM muscle_groups
              ORDER BY muscle_group_id';
    $statement = $db->prepare($query);
    $statement->execute();
    $muscle_groups = $statement->fetchAll();
    $statement->closeCursor();
    return $muscle_groups;
}

function get_muscle_group($muscle_group_id) {
    global $db;
    $query = 'SELECT muscle_group_name FROM muscle_groups
              WHERE $muscle_group_id = :muscle_group_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':muscle_group_id', $muscle_group_id);
    $statement->execute();
    $muscle_groups = $statement->fetchAll();
    $statement->closeCursor();
    return $muscle_groups;
}


// Funcion lo mismo similar de get_product ch05
// Recibe el ID del ejercicio; devuelve sus datos o nada si no existe
function get_exercise($exercise_id) {
    global $db;
    $query = 'SELECT * FROM exercises WHERE exercise_id = :exercise_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':exercise_id', $exercise_id);
    $statement->execute();
    $exercise = $statement->fetch();
    $statement->closeCursor();
    return $exercise;
}

// Funcion parecido la de update_product del ch05
// Recibe el ID del ejercicio y sus nuevos datos; reemplaza los datos viejos de ese ejercicio en la tabla exercises
function update_exercise($exercise_id, $muscle_group_id, $exercise_name, $equipment, $difficulty, $instructions) {
    global $db;
    $query = 'UPDATE exercises
              SET muscle_group_id = :muscle_group_id,
                  exercise_name = :exercise_name,
                  equipment = :equipment,
                  difficulty = :difficulty,
                  instructions = :instructions
              WHERE exercise_id = :exercise_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':muscle_group_id', $muscle_group_id);
    $statement->bindValue(':exercise_name', $exercise_name);
    $statement->bindValue(':equipment', $equipment);
    $statement->bindValue(':difficulty', $difficulty);
    $statement->bindValue(':instructions', $instructions);
    $statement->bindValue(':exercise_id', $exercise_id);
    $statement->execute();
    $statement->closeCursor();
}

// Borra un ejercicio por su id (como delete_product del ch05)
function delete_exercise($exercise_id) {
    global $db;
    $query = 'DELETE FROM exercises WHERE exercise_id = :exercise_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':exercise_id', $exercise_id);
    $statement->execute();
    $statement->closeCursor();
}
?>
