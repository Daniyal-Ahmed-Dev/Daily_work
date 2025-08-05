<?php

use App\Http\Controllers\tablecontroller;
use App\Http\Controllers\fruitscontrolller;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//***************** task no 1  ***************** *//
// Route::get('/{id?}', function ($id = null) {
    //     return view('welcome');
    // })->where('id', '.*');
    
    //***************** task no 2  ***************** *//
    // Route::get('/{id?}', function ($id = null) {
        //     return view('welcome');
        // })->where('id', '.*');
        // Route::get('/{id?}', function ($id = null) {
//     if ($id === null) {
//         return view('welcome');
//     }

//     if (is_numeric($id)) {
    //         return $id;
    //     }
    
    //     abort(404); // Agar number nahi hai to 404 error
// });
//***************** class work start  ***************** *//

Route::get('/', function () {
    // $fruits = array();
    return view('welcome');
});
// Route::get('/fruits', function () {
//     $fruits = array();
//     return view('fruits' , compact('fruits'));
// });
Route::get('/home', function () {
    // $fruits = array();
    return view('home');
});
Route::get('/about', function () {
    // $fruits = array();
    return view('about');
});
Route::get('/contact', function () {
    // $fruits = array();
    return view('contact');
});
Route::get('/gallery', function () {
    // $fruits = array();
    return view('gallery');
});
Route::get('/slider', function () {
    // $fruits = array();
    return view('slider');
});
Route::get('/footer', function () {
    // $fruits = array();
    return view('footer');
});
Route::get('/header', function () {
    // $fruits = array();
    return view('header');
});
Route::get('/template', function () {
    // $fruits = array();
    return view('template');
});

Route::get('gallery',[tablecontroller::class,'students_details']);
Route::get('fruits',[fruitscontrolller::class,'fruits']);

    //***************** class work end  ***************** *//