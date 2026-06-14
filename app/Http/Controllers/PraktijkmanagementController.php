<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PraktijkmanagementController extends Controller
{
    public function index()
    {
        return view('Praktijkmanagement.index', [
            'title' => 'Praktijkmanagement home'
        ]);
    }
}