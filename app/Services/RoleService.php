<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * RoleService — Encapsula toda la lógica de negocio relacionada con roles.
 * 
 * Sigue el principio de Single Responsibility (SRP) de SOLID:
 * esta clase SOLO gestiona roles, no autenticación.
 */
class RoleService
{
    /**
     * Roles disponibles para registro público.
     * Admin no está disponible públicamente por seguridad.
     */
    public const REGISTRABLE_ROLES = [
        'client'       => 'Cliente',
        'vet'          => 'Veterinario',
        'receptionist' => 'Recepcionista',
        
    ];

    /**
     * Todos los roles del sistema, incluyendo admin.
     */
    public const ALL_ROLES = [
        'admin'        => 'Administrador',
        'vet'          => 'Veterinario',
        'receptionist' => 'Recepcionista',
        'client'       => 'Cliente',
        
    ];

    /**
     * Permisos por rol: qué acciones puede realizar cada uno.
     */
    public const ROLE_PERMISSIONS = [
        'admin'        => ['manage_users', 'manage_clients', 'manage_pets', 'manage_histories', 'view_reports'],
        'vet'          => ['manage_clients', 'manage_pets', 'manage_histories'],
        'receptionist' => ['manage_clients', 'manage_pets'],
        'client'       => ['view_own_profile', 'view_own_pets'],

    ];

    /**
     * Verifica si un rol es válido para registro público.
     */
    public function isRegistrableRole(string $role): bool
    {
        return array_key_exists($role, self::REGISTRABLE_ROLES);
    }

    /**
     * Verifica si un rol existe en el sistema.
     */
    public function isValidRole(string $role): bool
    {
        return array_key_exists($role, self::ALL_ROLES);
    }

    /**
     * Retorna la etiqueta legible de un rol.
     */
    public function getRoleLabel(string $role): string
    {
        return self::ALL_ROLES[$role] ?? $role;
    }

    /**
     * Retorna los roles registrables como array de opciones para el frontend.
     */
    public function getRegistrableRolesForApi(): array
    {
        return array_map(
            fn($value, $key) => ['value' => $key, 'label' => $value],
            self::REGISTRABLE_ROLES,
            array_keys(self::REGISTRABLE_ROLES)
        );
    }

    /**
     * Verifica si un usuario tiene un permiso específico.
     */
    public function userHasPermission(User $user, string $permission): bool
    {
        $permissions = self::ROLE_PERMISSIONS[$user->role] ?? [];
        return in_array($permission, $permissions);
    }

    /**
     * Retorna un conteo de usuarios agrupados por rol.
     */
    public function getRoleStats(): Collection
    {
        return User::selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');
    }

    /**
     * Asigna un nuevo rol a un usuario, verificando que el actor tenga permisos.
     */
    public function assignRole(User $targetUser, string $newRole, User $actor): bool
    {
        if (!$actor->isAdmin()) {
            return false;
        }

        if (!$this->isValidRole($newRole)) {
            return false;
        }

        $targetUser->update(['role' => $newRole]);
        return true;
    }
}
