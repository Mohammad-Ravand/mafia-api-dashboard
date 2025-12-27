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

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin created successfully.');
        } catch (\Exception $e) {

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

            abort(403, 'Cannot view superadmin.');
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

            return redirect()
                ->back()
                ->with('error', 'Cannot update superadmin.');
        }

        try {
            $admin = $this->adminService->updateAdmin($admin, $request->validated());

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin updated successfully.');
        } catch (\Exception $e) {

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

            return redirect()
                ->route('admins.index')
                ->with('success', 'Admin deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->route('admins.index')
                ->with('error', 'Failed to delete admin: '.$e->getMessage());
        }
    }
}
