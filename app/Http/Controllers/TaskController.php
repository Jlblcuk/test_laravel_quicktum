<?php

namespace App\Http\Controllers;

use App\Support\TextValidator;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function showJS()
    {
        return view('show_js');
    }

    public function check(Request $request)
    {
        $code = $request->input('code');

        $validator = new TextValidator($code);

        $isValid = $validator->isValid();


        return view('welcome', [
           'isValid' => $isValid,
           'input' => $code
        ]);
    }

}
