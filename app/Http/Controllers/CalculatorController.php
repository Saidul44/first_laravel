<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calculator;

class CalculatorController extends Controller
{
    public function index() {
        $calculations = Calculator::all();        

        return view('calculator.index', compact('calculations'));
    }

    public function save(Request $request) {

        $validated = $request->validate([
            'first_amount' => ['required', 'numeric:strict'],
            'second_amount' => ['required'],
            'operator' => ['required', 'max:1']

        ]);


        $allData = $request->all();

        // dd($allData);

        if ($request->operator == '+') {
            $rus = $request->first_amount + $request->second_amount;
        } else if ($request->operator == '-') {
            $rus = $request->first_amount - $request->second_amount;
        } else if ($request->operator == '*') {
            $rus = $request->first_amount * $request->second_amount;
        } else if ($request->operator == '/') {
            $rus = $request->first_amount / $request->second_amount;
        }

        $allData['result'] = $rus;

        Calculator::create($allData);

        return redirect('calculator');
    }

    public function clearHistory(Request $request) {
        Calculator::query()->delete();
        
        return redirect('calculator');
    }
}
