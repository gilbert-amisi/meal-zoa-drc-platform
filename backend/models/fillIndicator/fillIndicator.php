<?php

class FillIndicator
{
    function addFillIndicator($value, $dataSource, $date, $comment, $evidence, $assignIndicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO fillindicator(value, dataSource, date, `comment`, evidence, assignindicator_id) VALUES(?,?,?,?,?,?)");
            $query->execute([$value, $dataSource, $date, $comment, $evidence, $assignIndicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addWithoutFillIndicator($value, $dataSource, $date, $comment, $assignIndicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO fillindicator(value, dataSource, date, `comment`, assignindicator_id) VALUES(?,?,?,?,?)");
            $query->execute([$value, $dataSource, $date, $comment, $assignIndicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateFillIndicator($fillIndicatorId, $value, $dataSource, $date, $comment, $evidence)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillindicator SET value=?, dataSource=?, date=?, `comment`=?, evidence=? WHERE id=?");
            $query->execute([$value, $dataSource, $date, $comment, $evidence, $fillIndicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateFillIndicatorWithoutEvidence($fillIndicatorId, $value, $dataSource, $date, $comment)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillindicator SET value=?, dataSource=?, date=?, `comment`=? WHERE id=?");
            $query->execute([$value, $dataSource, $date, $comment, $fillIndicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteFillIndicator($fillIndicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM fillindicator WHERE id=?");
            $query->execute([$fillIndicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateNote($note, $fillId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillindicator SET note = ? WHERE id = ?");
            $query->execute([$note, $fillId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}