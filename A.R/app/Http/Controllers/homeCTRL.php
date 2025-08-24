<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class homeCTRL extends Controller
{
    public function gotohome(){

        return view('home.homepage');

    }
    public function menu (){
        return view ('home.menu');
    }
    public function about (){
        return view ('home.about');
    }
    public function call (){
        return view ('home.contact');
    }
}
