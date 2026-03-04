<?php

class User
{
    function addUser($name, $email, $phone, $type)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO user(username, email, phone, type) VALUES (?,?,?,?)");
            $query->execute([$name, $email, $phone, $type]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateUser($name, $email, $password, $phone, $photo, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET username=?, email=?, password=?, phone=?, photo=? WHERE id=?");
            $query->execute([$name, $email, $password, $phone, $photo, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateUserWithoutPhoto($name, $email, $password, $phone, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET username=?, email=?, password=?, phone=? WHERE id=?");
            $query->execute([$name, $email, $password, $phone,  $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateUserWithoutPassword($name, $email, $phone, $photo, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET username=?, email=?, phone=?, photo=? WHERE id=?");
            $query->execute([$name, $email,  $phone, $photo, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateUserWithoutPhotoAndPassword($name, $email, $phone, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET username=?, email=?, phone=? WHERE id=?");
            $query->execute([$name, $email, $phone, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updatePicture($photo, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET photo=? WHERE id=?");
            $query->execute([$photo, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateStatus($status, $userId)
    {
        try {
            $query=MealConnection::connect()->prepare("UPDATE user SET status=? WHERE id=?");
            $query->execute([$status, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteUser($userId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM user WHERE id=?");
            $query->execute([$userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function editUser($userId, $name, $email, $phone, $type)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE user SET username = ?, email=?, phone=?, `type`=? WHERE id =? ");
            $query->execute([$name, $email, $phone, $type, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function getMailProgramManager()
    {
        try {
            $data = MealConnection::connect()->query("SELECT email
                                                        FROM user
                                                        WHERE type = 'Program Manager'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }
}