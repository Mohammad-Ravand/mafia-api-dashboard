<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RoleService
{
    /**
     * Create a new role.
     */
    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'type' => $data['type'],
                'active' => $data['active'] ?? true,
            ]);

            return $role;
        });
    }

    /**
     * Get all roles.
     */
    public function getAllRoles(bool $activeOnly = false, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = Role::query();

        if ($activeOnly) {
            $query->where('active', true);
        }

        // Return paginated results if perPage is specified, otherwise return all
        if ($perPage !== null) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get a role by ID.
     */
    public function getRoleById(int $id): ?Role
    {
        return Role::find($id);
    }

    /**
     * Update a role.
     */
    public function updateRole(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update([
                'name' => $data['name'] ?? $role->name,
                'type' => $data['type'] ?? $role->type,
                'active' => $data['active'] ?? $role->active,
            ]);

            return $role->fresh();
        });
    }

    /**
     * Delete a role.
     */
    public function deleteRole(Role $role): bool
    {
        return DB::transaction(function () use ($role) {
            return $role->delete();
        });
    }
}
