<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        return view('product_list');
    }

    public function prouduct_create() {
        return view('p_create');
    }
}
