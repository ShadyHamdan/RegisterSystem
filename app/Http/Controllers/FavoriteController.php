<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function addToFavorite(Request $request, $productId)
{
    $user = auth()->user();
    if (!$user->favorites()->where('product_id', $productId)->exists()) {
        $user->favorites()->attach($productId);
        return response()->json(['message' => 'Product added to favorites'], 200);
    }

    return response()->json(['message' => 'Product already in favorites'], 400);
}


public function removeFromFavorite(Request $request, $productId)
{
    $user = auth()->user();
    if ($user->favorites()->where('product_id', $productId)->exists()) {
        $user->favorites()->detach($productId);
        return response()->json(['message' => 'Product removed from favorites'], 200);
    }

    return response()->json(['message' => 'Product not found in favorites'], 400);
}


public function getFavorites()
{
    $favorites = auth()->user()->favorites;
    return response()->json($favorites, 200);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Favorite $favorite)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Favorite $favorite)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Favorite $favorite)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Favorite $favorite)
    {
        //
    }
}
