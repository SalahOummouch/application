<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deplacement;

class DeplacementController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            Deplacement::where('user_id', $request->user()->id)->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_city' => 'required|string',
            'to_city' => 'required|string',
            'distance_km' => 'nullable|numeric',
            'date_depart' => 'required|date'
        ]);

        $dep = Deplacement::create([
            'user_id' => $request->user()->id,
            ...$validated
        ]);

        return response()->json(['message' => 'Déplacement créé', 'data' => $dep]);
    }
}