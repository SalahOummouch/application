<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VisitController extends Controller
{
    /**
     * Afficher la liste de toutes les visites
     */
    public function index()
    {
        $visits = Visit::with(['user', 'listing'])->latest()->get();
        return response()->json(['status' => 'success', 'data' => $visits]);
    }

    /**
     * Enregistrer une nouvelle visite (depuis ton app mobile)
     */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
       

        'listing_id' => 'required|integer|exists:listings,id',
        'visite_type' => 'required|string|in:Face à face,Double,Accompagné',
        'user_latitude' => 'nullable|numeric',
        'user_longitude' => 'nullable|numeric',
        'distance_meters' => 'nullable|numeric',
        'admin_pending' => 'boolean',

        'interlocuteur' => 'nullable|string|max:255',
        'role' => 'nullable|string|max:255',

        'rupture_stock' => 'boolean',
        'marche_direct' => 'boolean',
        'objection' => 'boolean',
        'important' => 'boolean',

        'elapsed_time' => 'integer|min:0',
        'proposed_meds' => 'nullable|array',
        'requested_meds' => 'nullable|array',
        'results' => 'nullable|array',
        'notes' => 'nullable|string',
        'status' => 'in:valide,invalide,double,non_realisee',
        'user_accompagnant_id' => 'nullable|integer|exists:users,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

    $visit = Visit::create([
        ...$data,

        // imposés côté serveur
        'cycle_id' => 1,
        'user_id' => auth()->id(),

        'proposed_meds' => isset($data['proposed_meds']) ? json_encode($data['proposed_meds']) : null,
        'requested_meds' => isset($data['requested_meds']) ? json_encode($data['requested_meds']) : null,
        'results' => isset($data['results']) ? json_encode($data['results']) : null,
        'date_visit' => now(),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Visite enregistrée avec succès',
        'data' => $visit,
    ], 201);
}


    /**
     * Afficher une seule visite
     */
    public function show($id)
    {
        $visit = Visit::with(['user', 'listing'])->find($id);

        if (!$visit) {
            return response()->json(['status' => 'error', 'message' => 'Visite non trouvée'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $visit]);
    }

    /**
     * Mettre à jour une visite (si besoin)
     */
    public function update(Request $request, $id)
    {
        $visit = Visit::find($id);

        if (!$visit) {
            return response()->json(['status' => 'error', 'message' => 'Visite non trouvée'], 404);
        }

        $data = $request->all();

        if (isset($data['proposed_meds'])) {
            $data['proposed_meds'] = json_encode($data['proposed_meds']);
        }
        if (isset($data['requested_meds'])) {
            $data['requested_meds'] = json_encode($data['requested_meds']);
        }
        if (isset($data['results'])) {
            $data['results'] = json_encode($data['results']);
        }

        $visit->update($data);

        return response()->json(['status' => 'success', 'message' => 'Visite mise à jour', 'data' => $visit]);
    }

    /**
     * Supprimer une visite
     */
    public function destroy($id)
    {
        $visit = Visit::find($id);

        if (!$visit) {
            return response()->json(['status' => 'error', 'message' => 'Visite non trouvée'], 404);
        }

        $visit->delete();

        return response()->json(['status' => 'success', 'message' => 'Visite supprimée']);
    }
}