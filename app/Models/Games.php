<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
class Games {

    public static function list() {
        $sql = "SELECT *
                FROM games";
       
        try {
            $rs = \DB::select($sql);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

    public static function getByName($game_name) {
        $params = [
            $game_name
        ];

        $sql = "SELECT *
                FROM games
                WHERE game_name = ?";
        try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;
    }

   public static function addGame($game_name, $genre, $quantity, $description, $image, $price) {
       
        $params = [
            $game_name,
            $genre,
            $quantity,
            $description,
            $image, 
            $price                  
        ];
    
        $sql = "INSERT INTO games (game_name, genre, quantity, description, image, price)
                VALUES (?, ?, ?, ?, ?, ?)";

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


    public static function updateGame($game_name, $genre, $quantity, $description, $image, $price) {
        $params = [
            $game_name,
            $genre,
            $quantity,
            $description,
            $image, 
            $price          
        ];

        $sql = 'UPDATE games
                SET game_name = ?,
                    genre = ?,
                    quantity = ?,
                    description = ?,
                    image = ?,
                    price = ?
                WHERE game_name = ?';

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

    public static function deleteGame($game_name) {
        $params = [
            $game_name
        ];

        $sql = "DELETE FROM games
                WHERE game_name = ?
                ";
        
       try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }

        return $rs;
    }

    public static function cartGames($users_id) {
        $params = [
            $users_id
        ];
        
        $sql = " SELECT users_id, games.game_id, game_name, p.quantity, genre, description, image, price
                 FROM users e
                 INNER JOIN cart p ON p.users_id = e.id
                 JOIN games ON games.game_id = p.game_id
                 WHERE e.id = ?
                ";
        
        try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }

        return $rs;

    }

   

}