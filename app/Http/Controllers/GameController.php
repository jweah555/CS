<?php

namespace App\Http\Controllers;

use App\Models\Games;
use Illuminate\Http\Request;

class GameController extends Controller {
    
    public function game_list(Request $request) {
        return view('/dashboard', ['rs' => \App\Models\Games::list()]);
    }


    public function searchGame(Request $request) {
        $game_name = $request['game_name'];
        return view('/dashboard', ['rs' => \App\Models\Games::getByName($game_name)]);
    }

    

    
    
    
}












