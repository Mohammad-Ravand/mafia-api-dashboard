<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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

        // Handle image upload
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->uploadImage($data['image']);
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

        // Handle image upload
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Delete old image if exists
            if ($admin->image) {
                $this->deleteImage($admin->image);
            }
            $data['image'] = $this->uploadImage($data['image']);
        } else {
            // Remove image from update data if not uploading new one
            unset($data['image']);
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

        // Delete admin image if exists
        if ($admin->image) {
            $this->deleteImage($admin->image);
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

    /**
     * Upload admin profile image.
     */
    private function uploadImage(UploadedFile $file): string
    {
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('admins/profiles', $filename, 'public');

        return $path;
    }

    /**
     * Delete admin profile image.
     */
    private function deleteImage(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
