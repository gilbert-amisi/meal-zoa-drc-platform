<?php

class Assignment
{
    function addAssignment($activityId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO assignment(activity_id, performer_id, province_id, phase_id, ariatype, aria, `start`, `end`, instruction, budget) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $query->execute([$activityId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateAssignment($assigmentId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE assignment SET performer_id=?, province_id=?, phase_id=?, ariatype=?, aria=?, `start`=?, `end`=?, instruction=?, budget=? WHERE id=?");
            $query->execute([$performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget, $assigmentId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteAssignment($assigmentId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM assignment WHERE id = ? ");
            $query->execute([$assigmentId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function getEmailProjectManager($assigmentId)
    {
        try {
            $data = MealConnection::connect()->query("SELECT DISTINCT us.email
                                                        FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id = ass.id
                                                                                    LEFT JOIN phase ph ON ass.phase_id = ph.id
                                                                                    LEFT JOIN project proj ON ph.project_id = proj.id
                                                                                    LEFT JOIN projectmanager pm ON proj.projectmanager_id = pm.id
                                                                                    LEFT JOIN user us ON pm.user_id = us.id
                                                        WHERE ass.id = '{$assigmentId}'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }
}