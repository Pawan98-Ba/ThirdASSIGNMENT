<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\Place;
use App\Models\Recommendation;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
   
    public function index()
    {
           $places = Place::all(); 
        return view('admin.data-place', compact('places'));
    }

    public function recommed()
    {
           $recommendations = Recommendation::all(); 
        return view('admin.recommedation', compact('recommendations'));
    }


       public function home(Request $request)
        {
            $query = Place::query();

            
            if ($request->has('search') && $request->search != '') {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            }

        
            if ($request->has('category') && $request->category != '') {
                $query->where('category', $request->category);
            }

            $places = $query->get();

            return view('home', compact('places'));
        }

   public function visit($id){
    $place = Place::findOrFail($id);
      return view('admin.view-place', compact('place'));

   }
   
    
    
}
