<?php

class Product
{
    function addProduct($code, $name, $result_id)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO product(code, name, result_id) VALUES (?,?,?)");
            $query->execute([$code, $name, $result_id]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateProduct($productId, $code, $name)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE product SET code=?, name=? WHERE id=?");
            $query->execute([$code, $name, $productId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteProduct($productId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM product WHERE id=?");
            $query->execute([$productId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}