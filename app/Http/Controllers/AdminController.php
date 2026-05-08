<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard with accurate stats from the database.
     */
    public function index(): View
    {
        // Use 'adopter' if that is your database role name,
        // or where('role', '!=', 'admin') to catch everyone else.
        $totalUsers = User::where('role', 'adopter')->count();
        $totalModerators = User::where('role', 'moderator')->count();
        $totalPets = Pet::count();

        // Ensure this matches the 'status' column values in your 'pets' table
        $totalAdoptions = Pet::where('status', 'adopted')->count();

        // Fetching adopters and moderators for the management table
        $users = User::whereIn('role', ['adopter', 'moderator'])->get();

        // Fetching all pet posts with user relationship
        $allPets = Pet::with('user')->latest()->get();

        return view('admin', compact(
            'totalUsers',
            'totalModerators',
            'totalPets',
            'totalAdoptions',
            'users',
            'allPets'
        ));
    }

    /**
     * Promote an Adopter to Moderator role.
     */
    public function addModerator(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $user->role = 'moderator';
        $user->save();

        return back()->with('success', 'User ' . $user->name . ' has been promoted to Moderator.');
    }

    /**
     * Remove Moderator role and revert to Adopter.
     */
    public function removeModerator($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Security check for protected admin account
        if ($user->email === 'admin@gmail.com') {
            return back()->with('error', 'Cannot modify system administrator.');
        }

        $user->role = 'adopter';
        $user->save();

        return back()->with('success', 'Moderator privileges removed for ' . $user->name);
    }

    /**
     * Delete any pet post via administrative override.
     */
    public function destroyPet($id): RedirectResponse
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();

        return back()->with('success', 'Pet post deleted successfully.');
    }
}
