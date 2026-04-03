<?php

namespace App\Http\Controllers;


use App\Models\Games;
use App\Models\Cart;
use Illuminate\Http\Request;

class HistoryController extends Controller {
    
    
    public function history(Request $request) {

        return view('/history');
    }


    public function historyList(Request $request) {
        $users_id = $request->user()->id;


        return view('/history', ['his' => \App\Models\History::list($users_id)]);
    }


}