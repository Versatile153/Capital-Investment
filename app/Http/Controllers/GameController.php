<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function showRace()
    {
        return view('games.race');
    }
    
      public function all()
    {
        return view('games.suregame');
    }
}
