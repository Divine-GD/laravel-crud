<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreatesOps;

class CreatesOpsC extends Controller
{
    function index()
    {
        $createTypes = CreatesOps::all();
        if ($createTypes->isEmpty()) {
            $createTypes = null;
        }
        foreach ($createTypes as &$item) {
          $item['Link'] = 'create' . '/' . $item['id'];
        }
        $greetings = "Welcome to the Create Operations Page!";
        return view('create.index', compact('greetings', 'createTypes'));
    }
}
