<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use App\Services\AuthService;
use App\Services\RoleService;

/**
 * AuthController — Controlador HTTP delgado (thin controller).
 * 
 * Solo maneja el ciclo request/response HTTP.
 * Toda la lógica de negocio está en AuthService y RoleService (SRP/OOP).
 */
class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected RoleService $roleService
    ) {}

    /**
     * Inicia sesión y retorna token + datos de rol.
     *
     * POST /api/login
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $result = $this->authService->login(
                $credentials['email'],
                $credentials['password']
            );

            return response()->json($result, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
                'errors'  => $e->errors(),
            ], 401);
        }
    }

    /**
     * Registra un nuevo usuario con rol seleccionado.
     * Solo se permiten roles públicos (no admin).
     *
     * POST /api/register
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'sometimes|string|in:client,vet,receptionist',
        ]);

        $result = $this->authService->register(
            name:     $data['name'],
            email:    $data['email'],
            password: $data['password'],
            role:     $data['role'] ?? 'client',
        );

        return response()->json($result, 201);
    }

    /**
     * Cierra la sesión del usuario autenticado.
     *
     * POST /api/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json(['message' => 'Sesión cerrada exitosamente.']);
    }

    /**
     * Retorna los roles disponibles para registro público.
     * Usado por el frontend para poblar el selector de roles.
     *
     * GET /api/roles
     */
    public function availableRoles(): JsonResponse
    {
        return response()->json([
            'roles' => $this->roleService->getRegistrableRolesForApi(),
        ]);
    }
}
