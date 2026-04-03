<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
class History {
    

   public static function addToHistory($users_id) {
       
        $params = [
            $users_id            
        ];
    
        $sql = "INSERT INTO history
                SELECT users_id, game_id from cart
                WHERE users_id = ?;";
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

    public static function list($users_id) {
        $params = [
            $users_id
        ];

        $sql = "SELECT users_id, games.game_id, purchase_date, game_name, games.price
				FROM users e
				INNER JOIN history h ON users_id = e.id
				JOIN games ON games.game_id = h.game_id
				WHERE e.id = ?";
        
        try {
             $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

    

    

    

}