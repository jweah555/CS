<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Games;


class UserController extends Controller
{   
    public function home(Request $request) {


        return view('/dashboard', ['rs' => \App\Models\Games::list()]);
    }

    public function register(Request $request) {
        return view('/register');
    }

    public function manage(Request $request) {
        $users_id = $request->user()->id;
        
        return view('/productManage', ['isAdmin' => \App\Models\User::adminOrNot($users_id) ]);
    }

    public function manageAdd(Request $request) {
        $game_name = $request['game_name'];
        $genre = $request['genre'];
        $quantity = $request['quantity'];
        $description = $request['description'];
        $imageURL = $request['imageURL'];
        $price = $request['price'];
        $users_id = $request->user()->id;

        \App\Models\Games::addGame($game_name, $genre, $quantity, $description, $imageURL, $price);

        return view('/productManage',['isAdmin' => \App\Models\User::adminOrNot($users_id) ]);

    }

    public function manageDelete(Request $request) {
        $game_name = $request['game_name'];
        $users_id = $request->user()->id;


        \App\Models\Games::deleteGame($game_name);

        return view('/productManage',['isAdmin' => \App\Models\User::adminOrNot($users_id) ]);
    }

     
    

}


