<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\superheroes;

class SuperheroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $superheroes = superheroes::all();
        return view('superheroes.index', compact('superheroes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superheroes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        superheroes::create($request->all());
        return redirect()->route('superheroes.index')->with('success', 'Superhéroe creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $superhero = superheroes::findOrFail($id);
        return view('superheroes.show', compact('superhero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $superhero = superheroes::findOrFail($id);
        return view('superheroes.edit', compact('superhero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $superhero = superheroes::findOrFail($id);
        $superhero->update($request->all());
        return redirect()->route('superheroes.index')->with('success', 'Superhéroe actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        superheroes::findOrFail($id)->delete();
        return redirect()->route('superheroes.index')->with('success', 'Superhéroe eliminado exitosamente');
    }
}
