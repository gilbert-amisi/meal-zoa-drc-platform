<?php

class Execution
{
    function addExecution($date, $submission, $cost, $reference, $comment, $evide, $assignmentId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO execution(date, submission, cost, reference, comment, evidence, assignment_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$date, $submission, $cost, $reference, $comment, $evide, $assignmentId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addExecutionWithoutEvidence($date, $submission, $cost, $reference, $comment, $assignmentId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO execution(date, submission, cost, reference, `comment`,assignment_id) VALUES (?,?,?,?,?,?)");
            $query->execute([$date, $submission, $cost, $reference, $comment, $assignmentId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateExecution($executionId, $date, $submission, $cost, $reference, $comment, $evide)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE execution SET date=?, submission=?, cost=?, reference=?, `comment`=?, evidence=?WHERE id=?");
            $query->execute([$date, $submission, $cost, $reference, $comment, $evide, $executionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateExecutionWithoutEvidence($executionId, $date, $submission, $cost, $reference, $comment)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE execution SET date=?, submission=?, cost=?, reference=?, `comment`=? WHERE id=?");
            $query->execute([$date, $submission, $cost, $reference, $comment, $executionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateMention($mention, $executionId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE execution SET mention=? WHERE id=?");
            $query->execute([$mention, $executionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteExecution($executionId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM execution WHERE id=?");
            $query->execute([$executionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

}