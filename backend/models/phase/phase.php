<?php

class Phase
{
    function addPhase($name, $start, $end, $project_id)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO phase(name, `start`, `end`, project_id) VALUES(?,?,?,?)");
            $query->execute([$name, $start, $end, $project_id]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updatePhase($phaseId, $name, $start, $end)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE phase SET name=?, `start`=?, `end`=? WHERE id=?");
            $query->execute([$name, $start, $end, $phaseId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deletePhase($phaseId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM phase WHERE id=?");
            $query->execute([$phaseId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function chagePhaseStatus($phaseId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE phase SET `status`=? WHERE id=?");
            $query->execute([$status, $phaseId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}