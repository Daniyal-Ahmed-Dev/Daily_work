<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class fruitscontrolller extends Controller
{
    public function fruits(){
        $fruits = ["Mango","Apple","Banana","Orange","Strawbery","Watermelon"];
        return view('fruits',['fruits' => $fruits]);
    }
}
