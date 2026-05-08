<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet; // Ensure the Pet model is imported
use Illuminate\Support\Facades\Auth; // Required for Auth::user()

class DashboardController extends Controller
{
    /**
     * Display the dashboard with a list of all pets.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Fetch all pets from the database
        // We use latest() to show the most recently added pets first
        $allPets = Pet::latest()->get();

        // 2. Get the current authenticated user's role
        // This was passed as 'role' in your previous snippet
        $userRole = Auth::user()->role;

        // 3. Return the dashboard view with the required data
        return view('dashboard', [
            'pets' => $allPets,
            'role' => $userRole
        ]);
    }
}
