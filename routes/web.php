<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppC;
use App\Http\Controllers\CreatesOpsC;

Route::get('/', [AppC::class, 'index']);
Route::get('/create', [CreatesOpsC::class, 'index']);
 


Route::get('/read', function () {
    $readTypes = [
        ['Type' => 'User Read', 'Description' => 'Used in reading user information', 'Id' => '101'],
        ['Type' => 'Product Read', 'Description' => 'Used in reading product information', 'Id' => '201'],
        ['Type' => 'Order Read', 'Description' => 'Used in reading order information', 'Id' => '301'],
    ];
    $greetings = "Hello, welcome to the read page!";
    return view('read.index', compact('readTypes', 'greetings'));
});

Route::get('/read/{id}', function ($id) {
    $readData = [
        ['Type' => 'User Data', 'Description' => 'This is user Data', 'Id' => '101'],
        ['Type' => 'Product Data', 'Description' => 'This is product Data', 'Id' => '201'],
        ['Type' => 'Order Data', 'Description' => 'This is order Data', 'Id' => '301'],
    ];
    $Data = collect($readData)->firstWhere('Id', $id);
    if (!$Data) {
        abort(404, 'Data not found');
    }
    $greetings = "Reading data with ID: $id";
    return view('read.data', compact('Data', 'greetings'));
});