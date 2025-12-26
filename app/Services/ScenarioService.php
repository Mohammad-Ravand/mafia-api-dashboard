<?php

namespace App\Services;

use App\Models\Scenario;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ScenarioService
{
    /**
     * Create a new scenario.
     */
    public function createScenario(array $data): Scenario
    {
        return DB::transaction(function () use ($data) {
            $scenario = Scenario::create([
                'name' => $data['name'],
                'active' => $data['active'] ?? true,
            ]);

            // Attach roles if provided
            if (isset($data['role_ids']) && is_array($data['role_ids'])) {
                $scenario->roles()->attach($data['role_ids']);
            }

            return $scenario->load('roles');
        });
    }

    /**
     * Get all scenarios.
     */
    public function getAllScenarios(bool $activeOnly = false, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = Scenario::with('roles');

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
     * Get a scenario by ID.
     */
    public function getScenarioById(int $id): ?Scenario
    {
        return Scenario::with('roles')->find($id);
    }

    /**
     * Update a scenario.
     */
    public function updateScenario(Scenario $scenario, array $data): Scenario
    {
        return DB::transaction(function () use ($scenario, $data) {
            $scenario->update([
                'name' => $data['name'] ?? $scenario->name,
                'active' => $data['active'] ?? $scenario->active,
            ]);

            // Sync roles if provided
            if (isset($data['role_ids'])) {
                $scenario->roles()->sync($data['role_ids']);
            }

            return $scenario->fresh(['roles']);
        });
    }

    /**
     * Delete a scenario.
     */
    public function deleteScenario(Scenario $scenario): bool
    {
        return DB::transaction(function () use ($scenario) {
            $scenario->roles()->detach();

            return $scenario->delete();
        });
    }
}
