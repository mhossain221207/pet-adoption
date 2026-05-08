<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Fetch the latest pets to display on the landing page
        // We use the variable name 'featuredPets' to match your Blade file
        $featuredPets = Pet::latest()->take(6)->get();

        return view('welcome', compact('featuredPets'));
    }
}
