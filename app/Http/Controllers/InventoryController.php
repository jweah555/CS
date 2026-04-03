<?php

namespace App\Http\Controllers;

use App\Models\Games;
use App\Models\Cart;
use Illuminate\Http\Request;

use function Symfony\Component\String\s;

class InventoryController extends Controller {
    
    public function getInventoryGames(Request $request) {
        $users_id = $request->user()->id;

       

        return view('/inventory',[ 'inGames' => \App\Models\Inventory::list($users_id)]);
    }

    public function searchInventory(Request $request) {
        $users_id = $request->user()->id;
        $game_name = $request['game_name'];

        return view('/inventory');


    }

    
    public function deleteFromInventory(Request $request) {
        $users_id = $request->user()->id;
        $game_id = $request['game_id'];
         \App\Models\Inventory::deleteFromInventory($users_id, $game_id);
        
        
        return view('/inventory',[ 'inGames' => \App\Models\Inventory::list($users_id)]);
    }

    public function addToIn(Request $request) {
        $users_id = $request->user()->id;
        \App\Models\Inventory::addToInventory($users_id);
        \App\Models\History::addToHistory($users_id);
        \App\Models\Cart::deleteAllCart($users_id);
        
        return view('/inventory', [ 'inGames' => \App\Models\Inventory::list($users_id)]);
    }
    
 
    
}