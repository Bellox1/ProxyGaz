<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Stock;
use App\Models\Reservation;
use App\Models\GasModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'seller') {
            $shop = $user->shops()->first();

            // If seller has no shop yet
            if (!$shop) {
                return view('dashboard.seller-setup');
            }

            // Stats for seller dashboard
            $stats = [
                'total_reservations' => $shop->reservations()->count(),
                'pending_reservations' => $shop->reservations()->where('status', 'pending')->count(),
                'out_of_stock' => $shop->stocks()->where('quantity', '<=', 0)->count(),
                'active_models' => $shop->stocks()->count(),
            ];

            $recentReservations = $shop->reservations()
                ->with(['user', 'stock.gasModel'])
                ->latest()
                ->take(5)
                ->get();

            $stocks = $shop->stocks()
                ->with('gasModel')
                ->get();

            return view('dashboard.seller', compact('shop', 'stats', 'recentReservations', 'stocks'));
        }

        // For clients, just redirect to the shops index
        return redirect()->route('shops.index');
    }

    /**
     * View to add new gas model to stock
     */
    public function createStock()
    {
        $shop = Auth::user()->shops()->first();
        if (!$shop) {
             return redirect()->route('shops.create');
        }

        // Get gas models not currently in shop stock
        $currentModelIds = $shop->stocks()->pluck('gas_model_id');
        $availableModels = GasModel::whereNotIn('id', $currentModelIds)->get();

        return view('dashboard.stocks.create', compact('availableModels'));
    }

    /**
     * Store new stock entry
     */
    public function storeStock(Request $request)
    {
        $shop = Auth::user()->shops()->first();
        if (!$shop) abort(403);

        $request->validate([
            'gas_model_id' => 'required|exists:gas_models,id',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        // Double check if already exists
        if ($shop->stocks()->where('gas_model_id', $request->gas_model_id)->exists()) {
            return back()->with('error', 'Ce modèle est déjà présent dans votre stock.');
        }

        $shop->stocks()->create([
            'gas_model_id' => $request->gas_model_id,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'last_update' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Nouveau stock ajouté avec succès !');
    }

    public function updateStock(Request $request, Stock $stock)
    {
        $shop = Auth::user()->shops()->first();
        
        if (!$shop || $stock->shop_id !== $shop->id) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        $stock->update([
            'quantity' => $request->quantity,
            'price' => $request->price ?? $stock->price,
            'last_update' => now(),
        ]);

        return back()->with('success', 'Stock mis à jour.');
    }
}
