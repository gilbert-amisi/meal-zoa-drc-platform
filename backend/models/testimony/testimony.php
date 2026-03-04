<?php

class Testimony
{
    function addTestimony($type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO testimony(type, comment, area, type_evidence, evidence, date, project_id, province_id, user_id) VALUES (?,?,?,?,?,?,?,?,?)");
            $query->execute([$type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addTestimonyWithoutEvidence($type, $comment, $area, $date, $projectId, $provinceId, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO testimony(type, comment, area, date, project_id, province_id, user_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$type, $comment, $area, $date, $projectId, $provinceId, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateTestimony($testimonyId, $type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE testimony SET `type`=?, `comment`=?, area=?, type_evidence=?, evidence=?, date=?, project_id=?, province_id=?, user_id=? WHERE id=?");
            $query->execute([$type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId, $testimonyId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteTestimony($testimonyId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM testimony WHERE id=?");
            $query->execute([$testimonyId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}