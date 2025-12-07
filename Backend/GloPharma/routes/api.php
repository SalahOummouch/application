<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - GloPharma
|--------------------------------------------------------------------------
| Ici se trouvent toutes les routes pour ton application mobile GloPharma.
| Elles sont organisées par module (authentification, visites, notes de
| frais, programmes, etc.)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\CityController;
use App\Http\Controllers\API\ListingController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\VisitController;
use App\Http\Controllers\API\VisitTypeController;
use App\Http\Controllers\API\VisitProductController;
use App\Http\Controllers\API\DeplacementController;
use App\Http\Controllers\API\ExpenseController;
use App\Http\Controllers\API\PermissionController;
use App\Http\Controllers\API\CycleController;
use App\Http\Controllers\API\ObjectiveController;
use App\Http\Controllers\API\WeeklyProgramController;
use App\Http\Controllers\API\ActionRequestController;
use App\Http\Controllers\API\AppointmentController;
use App\Http\Controllers\API\DashboardController;

/*
|--------------------------------------------------------------------------
| 🔐 AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

/*
|--------------------------------------------------------------------------
| 🔒 ROUTES PROTÉGÉES (auth:sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 👤 PROFIL UTILISATEUR
    |--------------------------------------------------------------------------
    */
    Route::get('/profiles', [UserController::class, 'index']);
    Route::get('/profile', [UserController::class, 'show']);
    Route::put('/profile', [UserController::class, 'update']);
    Route::put('/profile/update', [UserController::class, 'updateProfile']);

    /*
    |--------------------------------------------------------------------------
    | 🗺️ VILLES ET LISTINGS
    |--------------------------------------------------------------------------
    */
    Route::get('/cities', [CityController::class, 'userCities']);
    Route::get('/listings', [ListingController::class, 'index']);
    Route::get('/listings/{id}', [ListingController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | 👣 VISITES
    |--------------------------------------------------------------------------
    */
    Route::get('/visit-types', [VisitTypeController::class, 'index']);
    Route::get('/visits', [VisitController::class, 'index']);
    Route::post('/visits', [VisitController::class, 'store']);
    Route::get('/visits/{id}', [VisitController::class, 'show']);
    Route::put('/visits/{id}', [VisitController::class, 'update']);
    Route::delete('/visits/{id}', [VisitController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | 💊 PRODUITS
    |--------------------------------------------------------------------------
    */
    Route::get('/products', [ProductController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | 🕒 DÉPLACEMENTS
    |--------------------------------------------------------------------------
    */
    Route::get('/deplacements', [DeplacementController::class, 'index']);
    Route::post('/deplacements', [DeplacementController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | 🕓 PERMISSIONS (ABSENCES)
    |--------------------------------------------------------------------------
    */
    Route::get('/permissions', [PermissionController::class, 'index']);
    Route::post('/permissions', [PermissionController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | 💸 NOTES DE FRAIS
    |--------------------------------------------------------------------------
    */
    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::post('/expenses', [ExpenseController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | 🧾 ACTIONS PROMOTIONNELLES
    |--------------------------------------------------------------------------
    */
    Route::get('/actions', [ActionRequestController::class, 'index']);
    Route::post('/actions', [ActionRequestController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | 🎯 OBJECTIFS & CYCLES
    |--------------------------------------------------------------------------
    */
    Route::get('/cycles', [CycleController::class, 'index']);
    Route::get('/objectives', [ObjectiveController::class, 'index']);
    Route::get('/program', [WeeklyProgramController::class, 'userProgram']);

    /*
    |--------------------------------------------------------------------------
    | 📅 RENDEZ-VOUS
    |--------------------------------------------------------------------------
    */
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | 📊 TABLEAU DE BORD / STATISTIQUES
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| 🌐 ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/
Route::get('/version', function () {
    return response()->json([
        'app' => 'GloPharma API',
        'version' => 'v1.0.0',
        'maintained_by' => 'GloPharma Team 🇲🇦'
    ]);
});