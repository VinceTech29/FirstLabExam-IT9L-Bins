<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero;

class HeroController extends Controller
{
    public function index()
    {
        $heroes = Hero ::all();
        return view('hero-view', compact('heroes'));
    }

    public function store(Request $request)
    {
        Hero::create($request->all());

        return redirect()->route('hero-view')->with('success', 'Hero successfully created!');
    }

    public function edit($id)
    {
        $hero = Hero::findOrFail($id);
        return view('edit', compact('hero'));
    }

    public function update(Request $request, $id)
    {
        $hero = Hero::findOrFail($id);
        $hero->update($request->all());

        return redirect()->route('hero-view')->with('success', 'Hero successfully updated!');
    }

    public function destroy($id)
    {
        $hero = Hero::findOrFail($id);
        $hero->delete();

        return redirect()->route('hero-view')->with('success', 'Hero successfully deleted!');
    }

    
}
