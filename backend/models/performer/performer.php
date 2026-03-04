<?php

class Performer
{
    function addPerformer($name, $type, $email, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO performer(name, type, email, user_id) VALUES(?,?,?,?)");
            $query->execute([$name, $type, $email, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }           
    }

    function updatePerformer($performerId, $name, $type, $email, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE performer SET name=?, type=?, email=?, user_id=? WHERE id=?");
            $query->execute([$name, $type, $email, $userId, $performerId]);
            return true;
        } catch (Exception $th) {
            return false;
        }           
    }

    function deletePerformer($performerId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM performer WHERE id=?");
            $query->execute([$performerId]);
            return true;
        } catch (Exception $th) {
            return false;
        }           
    }

    function getMailPerformer($performerId) 
    {
        try {
            $data = MealConnection::connect()->query("SELECT per.email
                                                        FROM performer per LEFT JOIN assignment ass ON per.id = ass.performer_id
                                                        WHERE per.id = '{$performerId}'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }
}