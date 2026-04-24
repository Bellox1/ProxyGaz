<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * Active l'abonnement Premium pour l'utilisateur (Simulation).
     */
    public function subscribe(Request $request)
    {
        $user = Auth::user();

        // Enregistrer l'abonnement dans la table subscriptions
        Subscription::create([
            'user_id' => $user->id,
            'plan_type' => 'client_premium',
            'amount' => 300,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addMonth(),
        ]);

        // Mettre à jour le statut premium sur l'utilisateur
        $user->update([
            'is_premium' => true,
            'premium_until' => Carbon::now()->addMonth(),
        ]);

        return back()->with('success', 'Félicitations ! Vous êtes maintenant membre Premium pour 1 mois.');
    }
}
