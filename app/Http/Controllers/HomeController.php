<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Word;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $children = Child::withCount('words')->get();
        return view('welcome', [
            'children' => $children,
        ]);
    }
}
