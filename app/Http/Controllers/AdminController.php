<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Services\RoleService;

/**
 * AdminController — Gestión administrativa de usuarios y roles.
 * 
 * Solo accesible por administradores (middleware 'role:admin').
 */
class AdminController extends Controller
{
    public function __construct(protected RoleService $roleService) {}

    /**
     * Lista todos los usuarios del sistema.
     * GET /api/admin/users
     */
    public function listUsers(): JsonResponse
    {
        $users = User::select(['id', 'name', 'email', 'role', 'created_at'])
            ->orderBy('role')
            ->orderBy('name')
            ->get()
            ->map(fn(User $user) => [
                ...$user->toArray(),
                'role_label' => $this->roleService->getRoleLabel($user->role),
            ]);

        $stats = $this->roleService->getRoleStats();

        return response()->json([
            'users' => $users,
            'stats' => $stats,
        ]);
    }
    

    /**
     * Cambia el rol de un usuario (solo admin).
     * PATCH /api/admin/users/{user}/role
     */
    public function updateRole(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'role' => 'required|string|in:admin,vet,receptionist,client',
        ]);

        $actor   = $request->user();
        $success = $this->roleService->assignRole($user, $request->role, $actor);

        if (!$success) {
            return response()->json(['message' => 'No tienes permisos para cambiar este rol.'], 403);
        }

        return response()->json([
            'message'    => "Rol actualizado a '{$this->roleService->getRoleLabel($request->role)}'.",
            'user'       => [
                'id'         => $user->id,
                'name'       => $user->name,
                'role'       => $user->role,
                'role_label' => $this->roleService->getRoleLabel($user->role),
            ],
        ]);
    }
}
