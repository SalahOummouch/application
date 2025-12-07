<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cycle;
use App\Models\Objective;
use App\Models\WeeklyProgram;

class CycleController extends Controller {
    public function index() {
        return response()->json(Cycle::all());
    }
}

class ObjectiveController extends Controller {
    public function index() {
        return response()->json(Objective::with('cycle')->get());
    }
}

class WeeklyProgramController extends Controller {
    public function userProgram() {
        return response()->json(WeeklyProgram::with('cycle','city')->get());
    }
}

class DashboardController extends Controller {
    public function index() {
        return response()->json([
            'total_visits' => 38,
            'goal' => 50,
            'medications_presented' => 13,
            'earnings' => 2500
        ]);
    }
}