<?php

namespace App\Http\Controllers;


use App\Models\Games;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller {
    
    public static function cart_list(Request $request) {
        $users_id = $request->user()->id;
        return view('cart', ['rs' => \App\Models\Cart::list($users_id), 'cg' => \App\Models\Games::cartGames($users_id), 'cs' => \App\Models\Cart::cartSum($users_id)[0] ?? null]);
    }

    public static function addGameToCart(Request $request) {
        $users_id = $request->user()->id;
        $game_id = $request['game_id'];
        $quantity = $request['quantity'];



        return view('cart', ['addGame' =>\App\Models\Cart::addToCart($users_id, $game_id, $quantity), 
        'cg' => \App\Models\Games::cartGames($users_id), 
        'rs' => \App\Models\Cart::list($users_id), 
        'cs' => \App\Models\Cart::cartSum($users_id)[0] ?? null]);
    }

    public static function deleteFromCart(Request $request) {
        $users_id = $request->user()->id;
        $game_id = $request['game_id'];

         \App\Models\Cart::deleteCart($users_id, $game_id);
        



        return view('cart', [
         'cg' => \App\Models\Games::cartGames($users_id), 
         'rs' => \App\Models\Cart::list($users_id), 
         'cs' => \App\Models\Cart::cartSum($users_id)
         ]);
    }

    

}