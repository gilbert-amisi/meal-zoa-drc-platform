<?php

class Program
{
    function addProgram($code, $title, $description, $start, $end, $donor)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO program(code, title, description, start, end, donor) VALUES (?,?,?,?,?,?)");
            $query->execute([$code, $title, $description, $start, $end, $donor]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateProgram($programId,$code, $title, $description, $start, $end, $donor)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE program SET code=?, title=?, description=?, start=?, end=?, donor=? WHERE id=?");
            $query->execute([$code, $title, $description, $start, $end, $donor, $programId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteProgram($programId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM program WHERE id=?");
            $query->execute([$programId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function changeProgramStatus($programId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE  program SET status=? WHERE id=?");
            $query->execute([$status, $programId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}