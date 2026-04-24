<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ShopController extends Controller
{
    public const CITIES = [
        'Cotonou', 'Porto-Novo', 'Parakou', 'Abomey-Calavi', 'Djougou', 'Bohicon', 
        'Natitingou', 'Savè', 'Ouidah', 'Abomey', 'Kandi', 'Lokossa'
    ];
    /**
     * Liste toutes les boutiques, groupées par ville.
     */
    public function index()
    {
        $shops = Shop::where('is_active', true)->with(['stocks.gasModel'])->get();
        
        // Récupérer uniquement les villes présentes en base pour le filtre
        $cities = Shop::where('is_active', true)
            ->distinct()
            ->pluck('city')
            ->sort()
            ->values();

        return view('shops.index', compact('shops', 'cities'));
    }

    /**
     * Affiche les détails d'une boutique avec son stock.
     */
    public function show(Shop $shop)
    {
        $shop->load('stocks.gasModel');
        return view('shops.show', compact('shop'));
    }

    /**
     * Formulaire de création de boutique (Action Vendeur).
     */
    public function create()
    {
        // One shop per user for now
        if (Auth::user()->shops()->exists()) {
            return redirect()->route('dashboard');
        }

        $cities = self::CITIES;
        return view('shops.create', compact('cities'));
    }

    /**
     * Enregistre la boutique (Action Vendeur).
     */
    public function store(Request $request)
    {
        if (Auth::user()->shops()->exists()) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => ['required', 'string', Rule::in(self::CITIES)],
            'neighborhood' => 'nullable|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $shop = Auth::user()->shops()->create([
            'name' => $request->name,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'address' => $request->address,
            'phone' => $request->phone,
            'description' => $request->description,
            'image_url' => $request->image_url,
            'is_active' => true, // default active
        ]);

        return redirect()->route('dashboard')->with('success', 'Votre boutique a été configurée avec succès !');
    }

    /**
     * Formulaire de modification de boutique (Action Vendeur).
     */
    public function edit(Shop $shop)
    {
        if ($shop->user_id !== Auth::id()) {
            abort(403);
        }

        $cities = self::CITIES;
        return view('shops.edit', compact('shop', 'cities'));
    }

    /**
     * Met à jour la boutique (Action Vendeur).
     */
    public function update(Request $request, Shop $shop)
    {
        if ($shop->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => ['required', 'string', Rule::in(self::CITIES)],
            'neighborhood' => 'nullable|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $shop->update([
            'name' => $request->name,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'address' => $request->address,
            'phone' => $request->phone,
            'description' => $request->description,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('dashboard')->with('success', 'Votre boutique a été mise à jour !');
    }
}
