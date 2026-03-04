<?php

class ProjectManager
{
    function addProjectManger($name, $email, $phone, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO projectmanager(name,email,phone,user_id) VALUES(?,?,?,?)");
            $query->execute([$name, $email, $phone, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateProjectManger($managerId, $name, $email, $phone, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE projectmanager SET name=?, email=?, phone=?, user_id=? WHERE id=?");
            $query->execute([$name, $email, $phone, $userId, $managerId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteProjectManger($managerId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM projectmanager WHERE id=?");
            $query->execute([$managerId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function getMailManager($managerId) 
    {
        try {
            $data = MealConnection::connect()->query("SELECT pm.email
                                                        FROM projectmanager pm LEFT JOIN project proj ON pm.id = proj.projectmanager_id
                                                        WHERE pm.id = '{$managerId}'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }

}