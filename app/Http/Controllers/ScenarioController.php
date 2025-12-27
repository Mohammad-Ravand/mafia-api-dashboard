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

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario created successfully.');
        } catch (\Exception $e) {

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

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario updated successfully.');
        } catch (\Exception $e) {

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

            return redirect()
                ->route('scenarios.index')
                ->with('success', 'Scenario deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Failed to delete scenario: '.$e->getMessage());
        }
    }
}
