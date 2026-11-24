<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{

    public function create() {
        logger("User entered here.");
        return view('customers.create');
    }

    public function save(Request $request) {
        Customer::create($request->all());


//         echo $request->name;
//         // echo $request->input('name');
// die();
        dd($request->all());

        dd('Saved');
    } 


}
