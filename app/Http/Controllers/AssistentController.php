<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssistentController extends Controller
{
    public function index()
    {
        return view('Assistent.index', [
            'title' => 'Assistent home'
        ]);
    }
}