<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class tablecontroller extends Controller
{   
    public function students_details()
    {

        $students_details = array(

            'name' => 'Daniyal',
            'email' => 'daniyal@gmail.com',
            'city' => 'Karachi',
            'roll no' => '302609'

        );
        $students_details_2 = array(

            'name' => 'Moiz',
            'email' => 'Moiz@gmail.com',
            'city' => 'islamabad',
            'roll no' => '302608'

        );
        $students_details_3 = array(

            'name' => 'Huzaifa',
            'email' => 'huzaifa@gmail.com',
            'city' => 'Lahore',
            'roll no' => '302609'

        );
        return view('gallery', compact('students_details','students_details_2','students_details_3'));
    }
}
