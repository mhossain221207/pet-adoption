<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
    'name' => 'required|string|max:255',
    'species' => 'required|string|max:255',
    'age' => 'required|string|max:255', // Changed from integer to string
    'health_condition' => 'nullable|string|max:255',
    'description' => 'required|string',
    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $validated['image_path'] = $path;
        }

        Pet::create($validated);

        return redirect()->back()->with('success', 'Pet added successfully!');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->image_path) {
            Storage::disk('public')->delete($pet->image_path);
        }

        $pet->delete();

        return redirect()->back()->with('success', 'Pet removed successfully!');
    }
}
