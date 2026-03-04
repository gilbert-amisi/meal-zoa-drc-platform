<?php

class Activity
{
    function addActivity($code, $name, $start, $end, $budget, $productId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO activity(code, name, start, end, budget, product_id) VALUES(?,?,?,?,?,?)");
            $query->execute([$code, $name, $start, $end, $budget, $productId]);
        } catch (Exception $th) {
            return false;
        }
    }

    function updateActivity($activityId, $code, $name, $start, $end, $budget)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE activity SET code=?, name=?, start=?, end=?, budget=? WHERE id=?");
            $query->execute([$code, $name, $start, $end, $budget, $activityId]);
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteACtivity($activityId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM activity WHERE id=?");
            $query->execute([$activityId]);
        } catch (Exception $th) {
            return false;
        }
    }

    function chageStatusActivity($activityId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE activity SET status=? WHERE id=?");
            $query->execute([$status, $activityId]);
        } catch (Exception $th) {
            return false;
        }
    }
}