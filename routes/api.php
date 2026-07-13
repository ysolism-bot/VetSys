<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ClinicalHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppointmentController;

// ─── Public routes ────────────────────────────────────────────────────────────
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Roles disponibles para el formulario de registro (público, no requiere auth)
Route::get('/roles', [AuthController::class, 'availableRoles']);

// ─── Authenticated routes ─────────────────────────────────────────────────────
Route::middleware(['auth:sanctum'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Usuario autenticado con datos de rol
    Route::get('/user', function (Request $request) {
        $user = $request->user();
        return response()->json([
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'role'        => $user->role,
            'role_label'  => \App\Services\RoleService::ALL_ROLES[$user->role] ?? $user->role,
            'permissions' => \App\Services\RoleService::ROLE_PERMISSIONS[$user->role] ?? [],
        ]);
    });

    // ── Admin only ────────────────────────────────────────────────────────────
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/users',                [AdminController::class, 'listUsers']);
        Route::patch('/admin/users/{user}/role',  [AdminController::class, 'updateRole']);
    });

    // ── Admin + Vet + Receptionist ─────────────────────────────────────────────
    Route::middleware(['role:admin,vet,receptionist'])->group(function () {
        Route::apiResource('clients',      ClientController::class);
        Route::apiResource('pets',         PetController::class);
        Route::apiResource('appointments', AppointmentController::class);
    });

    // ── Dashboard overview para todos los roles autenticados ───────────────────
    Route::get('/dashboard/overview', [DashboardController::class, 'overview']);

    // ── Admin + Vet (historial clínico) ────────────────────────────────────────
    Route::middleware(['role:admin,vet'])->group(function () {
        Route::apiResource('histories', ClinicalHistoryController::class);
    });
});
