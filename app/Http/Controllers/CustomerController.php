<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{

    public function index() {
        $customers = Customer::all();
        $title = "Customer List";

        return view('customers.index', compact('customers', 'title'));
    }

    public function create() {
        logger("User entered here.");
        return view('customers.create');
    }

    public function save(Request $request) {
        Customer::create($request->all());

        dd('Saved');
    } 

    public function delete($id) {
        $customer = Customer::find($id);
        $customer->delete();

        return redirect('/customers');

        
    } 

    public function edit($id) {
        $customer = Customer::find($id);
        
        return view('customers.edit', ['customer' => $customer]);
        
    } 

    public function update(Request $request, $id)
    {
        Customer::where('id', $id)
            ->update($request->except(['_method', '_token', 'submit']));

         return redirect('/customers');
    }

}

// customers/1/edit
