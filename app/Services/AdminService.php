<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class AdminService
{
    /**
     * Get all admins (excluding superadmin) with pagination.
     */
    public function getAllAdmins(int $perPage = 15): LengthAwarePaginator
    {
        return Admin::where('is_superadmin', false)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all active admins (excluding superadmin).
     */
    public function getActiveAdmins(): Collection
    {
        return Admin::where('active', true)
            ->where('is_superadmin', false)
            ->orderBy('firstname')
            ->get();
    }

    /**
     * Create a new admin.
     */
    public function createAdmin(array $data): Admin
    {
        // Ensure is_superadmin is always false for regular admins
        $data['is_superadmin'] = false;

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return Admin::create($data);
    }

    /**
     * Update an existing admin.
     */
    public function updateAdmin(Admin $admin, array $data): Admin
    {
        // Prevent changing superadmin status
        unset($data['is_superadmin']);

        // Only hash password if it's provided
        if (isset($data['password']) && ! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $admin->update($data);

        return $admin->fresh();
    }

    /**
     * Delete an admin.
     */
    public function deleteAdmin(Admin $admin): bool
    {
        // Prevent deletion of superadmin
        if ($admin->is_superadmin) {
            throw new \Exception('Cannot delete superadmin.');
        }

        return $admin->delete();
    }

    /**
     * Toggle admin active status.
     */
    public function toggleActive(Admin $admin): Admin
    {
        // Prevent deactivating superadmin
        if ($admin->is_superadmin) {
            throw new \Exception('Cannot deactivate superadmin.');
        }

        $admin->update(['active' => ! $admin->active]);

        return $admin->fresh();
    }
}
