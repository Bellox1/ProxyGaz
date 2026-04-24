<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * Affiche l'historique des réservations de l'utilisateur.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isSeller()) {
            $shop = $user->shops()->first();
            $reservations = $shop ? $shop->reservations()
                ->with(['user', 'stock.gasModel'])
                ->latest()
                ->get() : collect();
        } else {
            $reservations = $user->reservations()
                ->with(['shop', 'stock.gasModel'])
                ->latest()
                ->get();
        }

        return view('reservations.index', compact('reservations'));
    }

    /**
     * Confirme une réservation (Action Vendeur).
     */
    public function confirm(Reservation $reservation)
    {
        $shop = Auth::user()->shops()->first();
        
        if (!$shop || $reservation->shop_id !== $shop->id) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Cette réservation ne peut plus être confirmée.');
        }

        $reservation->update(['status' => 'completed']);

        return back()->with('success', 'Réservation confirmée avec succès.');
    }

    /**
     * Enregistre une nouvelle réservation.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Vérification du statut Premium (Requis pour réserver selon le cahier des charges)
        if (!$user->is_premium) {
            return back()->with('error', 'La réservation est réservée aux membres Premium. Abonnez-vous pour profiter de ce service.');
        }

        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'gas_model_id' => 'required|exists:gas_models,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Vérifier le stock disponible
        $stock = Stock::where('shop_id', $request->shop_id)
            ->where('gas_model_id', $request->gas_model_id)
            ->first();

        if (!$stock || $stock->quantity < $request->quantity) {
            return back()->with('error', 'Désolé, ce modèle n\'est plus disponible en quantité suffisante.');
        }

        // Créer la réservation
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'shop_id' => $request->shop_id,
            'gas_model_id' => $request->gas_model_id,
            'quantity' => $request->quantity,
            'total_price' => $stock->price * $request->quantity,
            'status' => 'pending',
            'expires_at' => Carbon::now()->addHours(2), // Expiration après 2 heures par défaut
        ]);

        // Réduire le stock
        $stock->decrement('quantity', $request->quantity);

        return redirect()->route('reservations.index')->with('success', 'Votre réservation a été enregistrée avec succès. Elle expire dans 2 heures.');
    }

    /**
     * Annule une réservation.
     */
    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        $reservation->update(['status' => 'cancelled']);

        // Rendre le stock
        $stock = Stock::where('shop_id', $reservation->shop_id)
            ->where('gas_model_id', $reservation->gas_model_id)
            ->first();
        
        if ($stock) {
            $stock->increment('quantity', $reservation->quantity);
        }

        return back()->with('success', 'Réservation annulée. Le stock a été mis à jour.');
    }
}
