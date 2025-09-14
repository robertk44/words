<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $wordscount = Word::count();
        return view('welcome', [
            'wordscount' => $wordscount,
        ]);
    }
}
