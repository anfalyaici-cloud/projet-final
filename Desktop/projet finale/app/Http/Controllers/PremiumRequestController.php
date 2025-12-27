<?php

namespace App\Http\Controllers;

use App\Models\PremiumRequest;
use App\Models\User;
use Illuminate\Http\Request;

class PremiumRequestController extends Controller
{
    public function create()
    {
        return view('patient.check_premium');
    }


    public function index()
    {
        $requests = PremiumRequest::where('is_paid', true)->where('is_approved', false)->with('user')->get();
        return view('admin.admin_premium_requests', compact('requests'));
    }

    public function approve($id)
    {
        $request = PremiumRequest::findOrFail($id);

        $request->update([
            'is_approved' => true,
        ]);

        // Upgrade user
        $user = $request->user;
        $user->update([
            'type' => 'premium', // ou bien un champ 'is_premium' = true
        ]);

        return redirect()->back()->with('success', 'Patient upgraded to premium.');
    }
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'card_number' => 'required|string|max:255',
        ]);

        // Vérifier si l'utilisateur a déjà une demande
        $existingRequest = PremiumRequest::where('user_id', Auth::id())->first();
        if ($existingRequest) {
            return redirect()->back()->with('error', 'Vous avez déjà envoyé une demande.');
        }

        // Créer une nouvelle demande
        PremiumRequest::create([
            'user_id' => Auth::id(),
            'card_number' => $request->card_number,
            'is_paid' => true, // On considère qu'il a payé
            'is_approved' => false,
        ]);

        return redirect()->back()->with('success', 'Votre demande premium a été envoyée avec succès.');
    }
}

