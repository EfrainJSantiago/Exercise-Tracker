<?php
    require('model/database.php');
    class Routine {
        public static function getExercise($exercise_id){
            $query = "SELECT exercises.exercise_name,
                            muscle_groups.muscle_group_name,
                            exercises.equipment
                    FROM exercises
                    INNER JOIN muscle_groups
                    ON exercises.muscle_group_id = muscle_groups.muscle_group_id
                    WHERE exercises.exercise_id = :exercise_id";

            $statement = $db->prepare($query);
            $statement->bindValue(':exercise_id', $exercise_id);
            $statement->execute();

            $exercise = $statement->fetch();
            $statement->closeCursor();

            return $exercise;
        }

        public static function addExercise($exercise_id, $exercise, $sets, $reps, $weight){
            if(isset($_SESSION['routine'][$exercise_id])){

            } else {
                $newExercise = [
                    'exercise_id' => $exercise_id,
                    'exercise_name' => $exercise['exercise_name'],
                    'muscle_group_name' => $exercise['muscle_group_name'],
                    'equipment' => $exercise['equipment'],
                    'sets' => $sets,
                    'reps' => $reps,
                    'weight' => $weight
                ];

                // Guardar el ejercicio en la sesión
                $_SESSION['routine'][$exercise_id] = $newExercise;
            }
        }

        public static function updateExercise($exercise_id, $sets, $reps, $weight){
            if(isset($_SESSION['routine'][$exercise_id])){
                $_SESSION['routine'][$exercise_id]['sets'] = $sets;
                $_SESSION['routine'][$exercise_id]['reps'] = $reps;
                $_SESSION['routine'][$exercise_id]['weight'] = $weight;
            }
        }

        public static function removeExercise($exercise_id){
            if(isset($_SESSION['routine'][$exercise_id]))
                unset($_SESSION['routine'][$exercise_id]);
        }

        public static function clearRoutine(){
            if(isset($_SESSION['routine']))
                unset($_SESSION['routine']);
        }

        public static function getTotalSets(){
            $total = 0;
            foreach($_SESSION['routine'] as $exercise){
                $total += number_format($exercise['sets']);
            }
            return $total;
        }

        public static function getEstimatedVolume(){
            $total = 0;
            foreach($_SESSION['routine'] as $exercise){
                $total += number_format($exercise['sets']) * number_format($exercise['reps']) * number_format($exercise['weight'], 1);
            }
            return $total;
        }
    };
?>