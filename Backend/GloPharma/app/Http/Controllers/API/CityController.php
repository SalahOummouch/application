<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
    // 🔹 Villes visibles pour le délégué connecté
    public function userCities(Request $request)
    {
        $cities = $request->user()->cities;
        return response()->json($cities);
    }

    // 🔹 Liste globale des villes (admin)
    public function index()
    {
        return response()->json(City::all());
    }
}