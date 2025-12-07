<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActionRequest;

class ActionRequestController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(ActionRequest::where('user_id', $request->user()->id)->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'listing_id' => 'nullable|integer',
            'product_id' => 'nullable|integer',
            'type' => 'required|string',
            'objectif' => 'nullable|string',
            'budget' => 'nullable|numeric'
        ]);

        $action = ActionRequest::create([
            'user_id' => $request->user()->id,
            ...$validated
        ]);

        return response()->json(['message' => 'Action enregistrée', 'data' => $action]);
    }
}