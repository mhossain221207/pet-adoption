<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionController extends Controller
{
    /**
     * Display a listing of the user's adoption requests.
     */
    public function index()
    {
        // We use with('pet') to eager load pet details and avoid N+1 query issues
        $myAdoptions = Adoption::with('pet')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('adoptions.index', compact('myAdoptions'));
    }

    /**
     * Store a newly created adoption request in storage.
     */
    public function store(Request $request, Pet $pet)
    {
        // 1. Security Check: Ensure only adopters can click the button
        if (Auth::user()->role !== 'adopter') {
            return back()->with('error', 'Only registered adopters can request to adopt.');
        }

        // 2. Duplicate Prevention: Check if this user already applied for this specific pet
        $alreadyApplied = Adoption::where('user_id', Auth::id())
            ->where('pet_id', $pet->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already sent a request for ' . $pet->name . '!');
        }

        // 3. Create the Record
        Adoption::create([
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            'status' => 'pending', // Defaulting to pending as per migration
            'adoption_reason' => $request->input('adoption_reason'), // Optional field
        ]);

        return back()->with('success', 'Success! Your adoption request for ' . $pet->name . ' has been sent to our moderators.');
    }

    /**
     * Optional: For the Moderator to see ALL requests (Control Center)
     */
    public function allRequests()
    {
        if (Auth::user()->role !== 'moderator') {
            abort(403);
        }

        $allAdoptions = Adoption::with(['pet', 'user'])->latest()->paginate(10);
        return view('moderator.adoptions', compact('allAdoptions'));
    }
}
