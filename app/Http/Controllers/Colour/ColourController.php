<?php

namespace App\Http\Controllers\Colour;

use App\Http\Controllers\Controller;
use App\Models\Colour;
use Illuminate\Http\Request;

class ColourController extends Controller
{
    public function index() {
      $colours = Colour::orderBy('name')->paginate(15);
      $activeColours = Colour::active()->count();
      $inactiveColours = Colour::inactive()->count();
      return view('colours.index', compact('colours', 'activeColours', 'inactiveColours'));
    }

    public function create()
    {
        return view('colours.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:colours',
            'status' => 'required|in:active,inactive',
        ]);

        Colour::create($validated);

        return redirect()->route('colours.index')
            ->with('success', 'Colour created successfully.');
    }

    public function show(Colour $colour)
    {
        return view('colours.show', compact('colour'));
    }

    public function edit(Colour $colour)
    {
        return view('colours.edit', compact('colour'));
    }

    public function update(Request $request, Colour $colour)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:colours,name,' . $colour->id,
            'status' => 'required|in:active,inactive',
        ]);

        $colour->update($validated);

        return redirect()->route('colours.index')
            ->with('success', 'Colour updated successfully.');
    }

    public function destroy(Colour $colour)
    {
        $colour->delete();

        return redirect()->route('colours.index')
            ->with('success', 'Colour deleted successfully.');
    }
}
