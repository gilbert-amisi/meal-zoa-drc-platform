<?php

class Indicator
{
    function addIndicatorResult($name, $purpose, $type, $target, $comment, $datasource, $resultId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO indicator(name, purpose, `type`, target, comment, datasource, result_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$name, $purpose, $type, $target, $comment, $datasource, $resultId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addIndicatorProduct($name, $purpose, $type, $target, $comment, $datasource, $productId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO indicator(name, purpose, `type`, target, comment, datasource, product_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$name, $purpose, $type, $target, $comment, $datasource, $productId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addIndicatorSpecificgoal($name, $purpose, $type, $target, $comment, $datasource, $specificgoalId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO indicator(name, purpose, `type`, target, comment, datasource, specificgoal_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$name, $purpose, $type, $target, $comment, $datasource, $specificgoalId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateIndicator($indicatorId, $name, $purpose, $type, $target, $comment, $datasource)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE indicator SET name=?, purpose=?, type=?, target=?, comment=?, datasource=? WHERE id=?");
            $query->execute([$name, $purpose, $type, $target, $comment, $datasource, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateStatus($indicatorId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE indicator SET status_indi=? WHERE id=?");
            $query->execute([$status, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteIndicator($indicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM indicator WHERE id=?");
            $query->execute([$indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}