<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Superhero;

class SuperheroController extends Controller
{

    public function index()
    {
        $superheroes = Superhero::all();
        return view('superheroes.index', compact('superheroes'));
    }

    public function create()
    {
        return view('superheroes.create');
    }

    public function store(Request $request)
    {
        Superhero::create($request->all());
        return redirect()->route('superheroes.index');
    }

    public function show($id)
    {
        $hero = Superhero::findOrFail($id);
        return view('superheroes.show', compact('hero'));
    }

    public function edit($id)
    {
        $hero = Superhero::findOrFail($id);
        return view('superheroes.edit', compact('hero'));
    }

    public function update(Request $request, $id)
    {
        $hero = Superhero::findOrFail($id);
        $hero->update($request->all());

        return redirect()->route('superheroes.index');
    }

    public function destroy($id)
    {
        $hero = Superhero::findOrFail($id);
        $hero->delete();

        return redirect()->route('superheroes.index');
    }
}