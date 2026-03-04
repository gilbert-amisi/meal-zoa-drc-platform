<?php

class Result
{
    function addResult($code, $name, $specificGoal_id)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO result(code,name,specificGoal_id) VALUES (?,?,?)");
            $query->execute([$code, $name, $specificGoal_id]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateResult($resultId, $code, $name)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE result SET code=?, name=? WHERE id=?");
            $query->execute([$code, $name, $resultId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteResult($resultId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM result WHERE id=?");
            $query->execute([$resultId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}