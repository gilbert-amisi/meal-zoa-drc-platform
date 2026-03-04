<?php

class Assignindicator
{
    function addAssignIndicator($indicatorId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO assignindicator(indicator_id, performer_id, province_id, phase_id, areatype, area, `start`, `end`, instruction, target) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $query->execute([$indicatorId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateAssignIndicator($assigmentId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE assignindicator SET performer_id=?, province_id=?, phase_id=?, areatype=?, area=?, `start`=?, `end`=?, instruction=?, target=? WHERE id=?");
            $query->execute([$performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target, $assigmentId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteAssignIndicator($assigmentId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM assignindicator WHERE id = ? ");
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
                                                        FROM fillindicator fill LEFT JOIN assignindicator ass ON fill.assignindicator_id = ass.id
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