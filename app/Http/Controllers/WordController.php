<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $words = Word::where('child_id', $request->child)->orderByDesc('date')->get();
        return view('words.index', [
            'words' => $words,
            'child_id' => $request->child,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $children = Child::all();
        return view('words.create', [
            'children' => $children,
            'child_selected' => $request->child,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(Word::$validationRules);
        Word::create([
            'saying' => $request->saying,
            'meaning' => $request->meaning,
            'date' => $request->date,
            'child_id' => $request->child_id,
        ]);
        return redirect()->route('words.index', ['child' => $request->child_id])->with('success', __('words.successfully_saved'));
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
        $children = Child::all();
        return view('words.edit', [
            'children' => $children,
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

        return redirect()->route('words.index', ['child' => $word->child])->with('success', __('words.successfully_saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
