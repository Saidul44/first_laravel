<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calculator;

class AIController extends Controller
{
    public function index() {
        return view('ai.index');
    }

    public function save(Request $request) {
         $path = $request->file('file')->store('avatars');
         dd($path);

        dd($request->all());
    }
}
