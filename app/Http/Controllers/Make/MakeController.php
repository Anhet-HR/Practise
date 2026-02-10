<?php

namespace App\Http\Controllers\Make;

use App\Http\Controllers\Controller;
use App\Models\Make;
use Illuminate\Http\Request;

class MakeController extends Controller
{
    public function index()
    {
        $data = Make::latest()->get();
        return view('makes.index', compact('data'));
    }

    public function create()
    {
        return view('makes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:makes,name|max:100',
            'status' => 'required|in:active,inactive'
        ]);
        Make::create($validated);
        return redirect()->route('makes.index')->with('success', 'Make created successfully');
    }

    public function edit(Make $make)
    {
        return view('makes.edit', compact('make'));
    }

    public function update(Request $request, Make $make)
    {
        $validated = $request->validate([
            'name' => 'required|max:100|unique:makes,name,' . $make->id,
            'status' => 'required|in:active,inactive'
        ]);
        $make->update($validated);
        return redirect()->route('makes.index')->with('success', 'Make updated successfully');
    }

    public function destroy(Make $make)
    {
        $make->delete();
        return back()->with('success', 'Make deleted successfully');
    }
}
