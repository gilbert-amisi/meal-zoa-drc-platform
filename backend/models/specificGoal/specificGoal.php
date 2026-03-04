<?php

class SpecificGoal
{
    function addSpecificGoal($code, $name, $projectId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO specificGoal(code, name, project_id) VALUES(?,?,?)");
            $query->execute([$code, $name, $projectId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateSpecificGoal($idSG, $code, $name)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE specificGoal SET code=?, name=? WHERE id=?");
            $query->execute([$code, $name, $idSG]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteSpecificGoal($idSG)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM specificGoal WHERE id=?");
            $query->execute([$idSG]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}