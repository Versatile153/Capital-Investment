<?php
// app/Http/Controllers/SpellingBeeController.php

namespace App\Http\Controllers;

use App\Models\SpellingGame;
use App\Models\SpellingWord;
use Illuminate\Http\Request;

class SpellingBeeController extends Controller
{
    
    
     public function index()
    {
      
    return view('spelling.index');
    }
    
     public function index5()
    {
      
    return view('spelling.index');
    }
    
     
     public function index3()
    {
      
    return view('spelling.index3');
    }
    
     public function index4()
    {
      
    return view('spelling.index3');
    }
    
    
      public function index1()
    {
       

        return view('spelling.index1');
    }
    
       public function index2()
    {
       

        return view('spelling.index2');
    }
    
    
}

