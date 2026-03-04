<?php

class Project
{
    function addProject($code, $title, $goal, $description, $start, $end, $budget, $sector, $programId, $mangerId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO project(code, title, goal, description, `start`, `end`, budget, sectors, program_id, projectmanager_id) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $query->execute([$code, $title, $goal, $description, $start, $end, $budget, $sector, $programId, $mangerId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateProject($projectId, $code, $title, $goal, $description, $start, $end, $budget, $sector, $managerId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE project SET code=?, title=?, goal=?, description=?, `start`=?, `end`=?, budget=?, sectors=?, projectmanager_id=? WHERE id=?");
            $query->execute([$code, $title, $goal, $description, $start, $end, $budget, $sector, $managerId, $projectId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function chageStatusProject($projectId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE project SET `status`=? WHERE id=?");
            $query->execute([$status, $projectId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteProject($projectId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM project WHERE id=?");
            $query->execute([$projectId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}