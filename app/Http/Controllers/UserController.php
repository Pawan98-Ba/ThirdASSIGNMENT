<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;
use App\Models\Recommendation;


class UserController extends Controller
{
     public function index()
    {
           $places = Place::all(); 
        return view('user.places', compact('places'));
    }

    public function about(){
        return view('user.about-us');
    }

       public function recommendation(){
        return view('user.recommendation');
    }

    // public function store(Request $request)
    // {
    //       $request->validate([
    //     'r_name' => 'required',
    //     'r_description' => 'required',
    //     'r_location' => 'required',
    //     'r_category' => 'required',
    //     'r_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    // ]);

    // $imagePath = null;

    // if ($request->hasFile('image')) {
    //     $imagePath = $request->file('image')->store('recommendations', 'public');
    // }

    // Recommendation::create([
    //     'r_name' => $request->name,
    //     'r_description' => $request->description,
    //     'r_location' => $request->location,
    //     'r_category' => $request->category,
    //     'r_image' => $imagePath
    // ]);

    // return redirect('/index');
    // }


    public function store(Request $request)
    {
        $request->validate([
            'r_name' => 'required',
            'r_description' => 'required',
            'r_location' => 'required',
            'r_category' => 'required',
            'r_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $imagePath = null;

        // ❗ FIXED: r_image instead of image
        if ($request->hasFile('r_image')) {
            $imagePath = $request->file('r_image')->store('recommendations', 'public');
        }

        Recommendation::create([
            // ❗ FIXED ALL FIELD NAMES
            'r_name' => $request->r_name,
            'r_description' => $request->r_description,
            'r_location' => $request->r_location,
            'r_category' => $request->r_category,
            'r_image' => $imagePath
        ]);

        return redirect('/index');
    }
    public function visit($id){
        $place = Place::findOrFail($id);
        return view('user.place-discription', compact('place'));

    }
   


}
