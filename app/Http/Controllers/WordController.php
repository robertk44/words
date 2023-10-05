<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $words = Word::orderByDesc('date')->get();
        return view('words.index', [
            'words' => $words,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('words.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'saying'=> ['required'],
            'meaning'=> ['required'],
            'date'=> ['required'],
        ]);
        Word::create($request->all());
        return redirect()->route('words.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Word $word)
    {
        return view('words.edit', [
            'word' => $word,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Word $word)
    {
        $request->validate(Word::$validationRules);

        $word->update([
            'saying' => $request->saying,
            'meaning' => $request->meaning,
            'date' => $request->date,
        ]);

        return redirect()->route('words.index')->with('success', __('words.successfully_saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
