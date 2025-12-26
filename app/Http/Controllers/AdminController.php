<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Models\Admin;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected AdminService $adminService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        $admins = $this->adminService->getAllAdmins(perPage: 15);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $admins,
            ]);
        }

        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.admins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $admin = $this->adminService->createAdmin($request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Admin created successfully.',
                    'data' => $admin,
                ], 201);
            }

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin created successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create admin.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create admin: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin): View|JsonResponse
    {
        // Prevent showing superadmin
        if ($admin->is_superadmin) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot view superadmin.',
                ], 403);
            }

            abort(403, 'Cannot view superadmin.');
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $admin,
            ]);
        }

        return view('admin.admins.show', compact('admin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin): View
    {
        // Prevent editing superadmin
        if ($admin->is_superadmin) {
            abort(403, 'Cannot edit superadmin.');
        }

        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, Admin $admin): RedirectResponse|JsonResponse
    {
        // Prevent updating superadmin
        if ($admin->is_superadmin) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot update superadmin.',
                ], 403);
            }

            return redirect()
                ->back()
                ->with('error', 'Cannot update superadmin.');
        }

        try {
            $admin = $this->adminService->updateAdmin($admin, $request->validated());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Admin updated successfully.',
                    'data' => $admin,
                ]);
            }

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin updated successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update admin.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update admin: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin): RedirectResponse|JsonResponse
    {
        try {
            $this->adminService->deleteAdmin($admin);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Admin deleted successfully.',
                ]);
            }

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin deleted successfully.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete admin.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->route('admins.index')
                ->with('error', 'Failed to delete admin: '.$e->getMessage());
        }
    }
}
