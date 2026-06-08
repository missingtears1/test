<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator');
    }

    public function calculate(Request $request)
    {
        $result = 0;
        $num1 = floatval($request->input('num1'));
        $num2 = floatval($request->input('num2'));
        $operation = $request->input('operation');

        switch ($operation) {
            case 'add':
                $result = $num1 + $num2;
                break;
            case 'subtract':
                $result = $num1 - $num2;
                break;
            case 'multiply':
                $result = $num1 * $num2;
                break;
            case 'divide':
                if ($num2 != 0) {
                    $result = $num1 / $num2;
                } else {
                    return back()->withErrors(['error' => 'Division by zero is not allowed']);
                }
                break;
            default:
                return back()->withErrors(['error' => 'Invalid operation']);
        }

        return view('calculator', compact('result', 'num1', 'num2', 'operation'));
    }
}
