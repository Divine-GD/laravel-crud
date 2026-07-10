<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});


Route::get('/create', function () {
    $createTypes = [
        ['Type' => 'User Create', 'Description' => 'Used in creating new user', 'Link' => '/create/user'],
        ['Type' => 'Product Create', 'Description' => 'Used in creating new product', 'Link' => '/create/product'],
        ['Type' => 'Order Create', 'Description' => 'Used in creating new order', 'Link' => '/create/order'],
    ];
    $greetings = "Hello, welcome to the create page!";
    return view('create.index', compact('createTypes', 'greetings'));
});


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