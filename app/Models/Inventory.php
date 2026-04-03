<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
class Inventory {

    public static function list($users_id) {
        $params = [
            $users_id
        ];

        $sql = "SELECT *
				FROM users e
				INNER JOIN inventory p ON users_id = e.id
				JOIN games ON games.game_id = p.game_id
				WHERE e.id = ?";
        
        try {
             $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

    

   public static function addToInventory($users_id) {
       
        $params = [
            $users_id            
        ];
    
        $sql = "INSERT INTO inventory
                SELECT * FROM cart
                WHERE users_id = ?
                ON CONFLICT (users_id, game_id) DO NOTHING";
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


    

    
    public static function updateInventory($quantity, $users_id, $game_id) {
        $params = [
            $quantity,
            $users_id,
            $game_id,
                    
        ];

        $sql = 'UPDATE inventory
                SET quantity = ?
                WHERE users_id = ? AND game_id = ?';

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



    public static function deleteFromInventory($users_id, $game_id) {
        $params = [
            $users_id,
            $game_id,
        ];

        $sql = "DELETE FROM inventory
                WHERE users_id = ? AND game_id = ?
                ";
        
       try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }

        return $rs;
    }



}