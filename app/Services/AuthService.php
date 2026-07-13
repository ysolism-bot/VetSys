<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * AuthService — Encapsula la lógica de autenticación.
 * 
 * Separa la lógica de negocio del controlador HTTP (SRP de SOLID).
 * El controlador solo maneja el request/response HTTP.
 * Esta clase maneja la lógica de autenticación.
 */
class AuthService
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Intenta autenticar al usuario y retorna el token + datos del usuario.
     * 
     * @throws ValidationException Si las credenciales son inválidas
     */
    public function login(string $email, string $password): array
    {
        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        $user  = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'message'     => 'Inicio de sesión exitoso.',
            'user'        => $this->formatUser($user),
            'token'       => $token,
            'role_label'  => $this->roleService->getRoleLabel($user->role),
            'permissions' => RoleService::ROLE_PERMISSIONS[$user->role] ?? [],
        ];
    }

    /**
     * Registra un nuevo usuario con el rol seleccionado.
     * Solo permite roles del listado público (no admin).
     * 
     * @throws \InvalidArgumentException Si el rol no es registrable
     */
    public function register(string $name, string $email, string $password, string $role = 'client'): array
    {
        // Seguridad: solo se permiten roles públicos en el registro
        if (!$this->roleService->isRegistrableRole($role)) {
            $role = 'client'; // fallback seguro
        }

        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => $role,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'message'     => 'Usuario registrado exitosamente.',
            'user'        => $this->formatUser($user),
            'token'       => $token,
            'role_label'  => $this->roleService->getRoleLabel($user->role),
            'permissions' => RoleService::ROLE_PERMISSIONS[$user->role] ?? [],
        ];
    }

    /**
     * Cierra la sesión del usuario actual eliminando su token.
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * Formatea el usuario para la respuesta API incluyendo datos de rol.
     */
    private function formatUser(User $user): array
    {
        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $user->role,
            'role_label' => $this->roleService->getRoleLabel($user->role),
            'created_at' => $user->created_at,
        ];
    }
}
