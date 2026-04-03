<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
class Cart {

    public static function list($users_id) {
        $param = [
            $users_id
        ];

        $sql = "SELECT * FROM cart
                WHERE users_id = ?";
       
        try {
            $rs = \DB::select($sql, $param);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

   public static function addToCart($users_id, $game_id, $quantity) {
       
        $params = [
            $users_id,
            $game_id,
            $quantity,
        ];
    
        $sql = "INSERT INTO cart (users_id, game_id, quantity)
                VALUES (?, ?, ?)";

         try {
            \DB::insert($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            dump($e->getMessage());
            dd($e->getMessage());
            $rs= false;
        }

        return $rs;

    }


    public static function updateCart($quantity, $game_id, $users_id) {
        $params = [
            $quantity,
            $game_id,
            $users_id,                   
        ];

        $sql = 'UPDATE cart
                SET quantity = ?
                WHERE game_id = ? AND users_id = ?';

        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            dump($e->getMessage());
            dd($e->getMessage());
            $rs= false;
        }

        return $rs;
    }

    public static function deleteCart($users_id, $game_id) {
        $params = [
            $users_id,
            $game_id
        ];

        $sql = "DELETE FROM cart
                WHERE users_id = ? AND game_id = ?";
        
       try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }

        return $rs;
    }

    public static function deleteAllCart($users_id) {
        $params = [
            $users_id
        ];

        $sql = "DELETE FROM cart
                WHERE users_id = ?";
        
        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }

        return $rs;

    }


     public static function cartSum($users_id) {
        $params = [
            $users_id
        ];

        $sql = "SELECT  sum(p.quantity * games.price)
				 FROM users e
                 INNER JOIN cart p ON p.users_id = e.id
                 JOIN games ON games.game_id = p.game_id
                 WHERE e.id = ?
				 GROUP BY(users_id)
                ";
        
         try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

}