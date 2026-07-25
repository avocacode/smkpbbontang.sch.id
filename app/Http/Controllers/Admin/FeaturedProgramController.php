<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FeaturedProgram;

class FeaturedProgramController extends Controller
{
    public function index()
    {
        $programs = FeaturedProgram::all();
        return view('admin.featured-program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.featured-program.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string|max:50',
        ]);

        FeaturedProgram::create($request->all());

        return redirect()->route('landing-settings.edit')->with('success', 'Program unggulan berhasil ditambahkan.')->with('active_tab', 'programs');
    }

    public function edit(FeaturedProgram $featuredProgram)
    {
        return view('admin.featured-program.form', compact('featuredProgram'));
    }

    public function update(Request $request, FeaturedProgram $featuredProgram)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string|max:50',
        ]);

        $featuredProgram->update($request->all());

        return redirect()->route('landing-settings.edit')->with('success', 'Program unggulan berhasil diperbarui.')->with('active_tab', 'programs');
    }

    public function destroy(FeaturedProgram $featuredProgram)
    {
        $featuredProgram->delete();
        return redirect()->route('landing-settings.edit')->with('success', 'Program unggulan berhasil dihapus.')->with('active_tab', 'programs');
    }
}
