<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScenarioRequest;
use App\Http\Requests\UpdateScenarioRequest;
use App\Models\Role as RoleModel;
use App\Models\Scenario;
use App\Services\ScenarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScenarioController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected ScenarioService $scenarioService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        $scenarios = $this->scenarioService->getAllScenarios(perPage: 10);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $scenarios,
            ]);
        }

        return view('admin.scenarios.index', compact('scenarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = RoleModel::where('active', true)->get();

        return view('admin.scenarios.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreScenarioRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $scenario = $this->scenarioService->createScenario($request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Scenario created successfully.',
                    'data' => $scenario,
                ], 201);
            }

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario created successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create scenario.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create scenario: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Scenario $scenario): View|JsonResponse
    {
        $scenario->load('roles');

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $scenario,
            ]);
        }

        return view('admin.scenarios.show', compact('scenario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Scenario $scenario): View
    {
        $scenario->load('roles');
        $roles = RoleModel::where('active', true)->get();

        return view('admin.scenarios.edit', compact('scenario', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateScenarioRequest $request, Scenario $scenario): RedirectResponse|JsonResponse
    {
        try {
            $scenario = $this->scenarioService->updateScenario($scenario, $request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Scenario updated successfully.',
                    'data' => $scenario,
                ]);
            }

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario updated successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update scenario.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update scenario: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Scenario $scenario): RedirectResponse|JsonResponse
    {
        try {
            $this->scenarioService->deleteScenario($scenario);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Scenario deleted successfully.',
                ]);
            }

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario deleted successfully.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete scenario.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Failed to delete scenario: '.$e->getMessage());
        }
    }
}
