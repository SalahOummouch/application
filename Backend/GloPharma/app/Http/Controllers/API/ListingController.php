<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $cityIds = $request->user()->cities->pluck('id');
        $listings = Listing::whereIn('city_id', $cityIds)->get();
        return response()->json($listings);
    }

    public function show($id)
    {
        return response()->json(Listing::findOrFail($id));
    }
}