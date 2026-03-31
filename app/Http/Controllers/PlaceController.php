<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;

class PlaceController extends Controller
{
   public function index(Request $request)
{
    $query = Place::query();

    
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
    }

   
    if ($request->has('category') && $request->category != '') {
        $query->where('category', $request->category);
    }

    $places = $query->get();

    return view('user.places', compact('places'));
}

    public function show($id)
    {
        $place = Place::findOrFail($id);
        return view('place', compact('place'));
    }


    public function create()
{
    return view('admin.add-place');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'location' => 'required',
        'category' => 'required',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('places', 'public');
    }

    Place::create([
        'name' => $request->name,
        'description' => $request->description,
        'location' => $request->location,
        'category' => $request->category,
        'image' => $imagePath
    ]);

    return redirect('/dashboard');
}


public function edit($id)
{
    $place = Place::findOrFail($id);
    return view('admin.edit-place', compact('place'));
}

public function update(Request $request, $id)
{
    $place = Place::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'location' => 'required',
        'category' => 'required',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('places', 'public');
        $place->image = $imagePath;
    }

    $place->update([
        'name' => $request->name,
        'description' => $request->description,
        'location' => $request->location,
        'category' => $request->category
    ]);

    return redirect('/dashboard');
}

public function destroy($id)
{
    $place = Place::findOrFail($id);
    $place->delete();

    return redirect('/dashboard');
}
}
