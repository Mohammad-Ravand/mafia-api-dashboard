# Admin Management System - Implementation Summary

## Overview
This document describes the admin management system implementation with superadmin and regular admin roles.

## Database Changes

### Migration: `add_is_superadmin_to_admins_table`
- Added `is_superadmin` boolean field to the `admins` table
- Default value: `false`
- This field determines if an admin has superadmin privileges

### Admin Table Structure
- `id` - Primary key
- `firstname` - Admin's first name
- `lastname` - Admin's last name (nullable)
- `mobile` - Mobile/Email (unique identifier for login)
- `password` - Hashed password
- `active` - Boolean flag for active/inactive status
- `is_superadmin` - Boolean flag for superadmin status
- `image` - Profile image URL (nullable)
- `remember_token`
- `created_at`, `updated_at`

## Models

### Admin Model Updates
- Added `is_superadmin` to `$fillable` array
- Added `is_superadmin` to `$casts` array as boolean
- Added `isSuperAdmin()` method to check if admin is a superadmin

## Services

### AdminService (`app/Services/AdminService.php`)
Handles all admin-related business logic:
- `getAllAdmins()` - Get paginated list of admins (excluding superadmin)
- `getActiveAdmins()` - Get active admins only
- `createAdmin()` - Create new admin (always sets is_superadmin to false)
- `updateAdmin()` - Update admin (prevents changing is_superadmin status)
- `deleteAdmin()` - Delete admin (prevents deleting superadmin)
- `toggleActive()` - Toggle admin active status (prevents deactivating superadmin)

## Controllers

### AdminController (`app/Http/Controllers/AdminController.php`)
Full CRUD operations for admin management:
- `index()` - Display paginated list of admins
- `create()` - Show form to create new admin
- `store()` - Store new admin
- `show()` - Display specific admin (prevents showing superadmin)
- `edit()` - Show form to edit admin (prevents editing superadmin)
- `update()` - Update admin (prevents updating superadmin)
- `destroy()` - Delete admin (prevents deleting superadmin)

## Middleware

### EnsureSuperAdmin (`app/Http/Middleware/EnsureSuperAdmin.php`)
- Checks if the authenticated user is a superadmin
- Returns 403 error if user is not a superadmin
- Applied to all admin management routes

## Request Validation

### StoreAdminRequest
Validates admin creation:
- `firstname` - Required, string, max 255 characters
- `lastname` - Optional, string, max 255 characters
- `mobile` - Required, string, unique in admins table
- `password` - Required, min 8 characters, confirmed
- `active` - Optional, boolean
- `image` - Optional, string, max 500 characters
- Authorization: Only superadmin can create admins

### UpdateAdminRequest
Validates admin updates:
- Same validation as StoreAdminRequest
- `mobile` - Unique except for current admin
- `password` - Optional (only updated if provided)
- Authorization: Only superadmin can update admins

## Routes

### Admin Management Routes (`routes/web.php`)
```php
Route::resource('admins', AdminController::class)
    ->middleware(['auth', 'superadmin'])
    ->names('admins');
```

All routes are protected by:
1. `auth` middleware - Ensures user is authenticated
2. `superadmin` middleware - Ensures user is a superadmin

Available routes:
- `GET /admins` - List all admins
- `GET /admins/create` - Create admin form
- `POST /admins` - Store new admin
- `GET /admins/{admin}` - Show admin details
- `GET /admins/{admin}/edit` - Edit admin form
- `PUT/PATCH /admins/{admin}` - Update admin
- `DELETE /admins/{admin}` - Delete admin

## Views

### Sidebar Navigation (`resources/views/components/admin/main-navigation.blade.php`)
- Added "مدیریت ادمین‌ها" menu item
- Only visible to superadmin users
- Uses `@if(auth()->check() && auth()->user()->isSuperAdmin())`

### Admin Views Directory: `resources/views/admin/admins/`

#### index.blade.php
- Lists all admins with pagination
- Shows: ID, Firstname, Lastname, Mobile, Active Status
- Actions: Edit, Delete
- Delete confirmation dialog
- "Create New Admin" button

#### create.blade.php
- Form to create new admin
- Fields: Firstname, Lastname, Mobile/Email, Password, Password Confirmation, Image URL, Active Status
- Required fields marked with asterisk
- Form validation feedback

#### edit.blade.php
- Form to edit existing admin
- Same fields as create form
- Password is optional (only updated if provided)
- Pre-filled with current admin data

## Seeders

### AdminSeeder
- Creates a superadmin user using `firstOrCreate()`
- Credentials:
  - Mobile/Email: `superadmin@gmail.com`
  - Password: `password`
  - Firstname: `Super`
  - Lastname: `Admin`
  - is_superadmin: `true`
  - active: `true`

## Security Features

1. **Superadmin Protection**:
   - Cannot delete superadmin
   - Cannot edit superadmin through regular admin routes
   - Cannot change is_superadmin status through forms
   - Cannot deactivate superadmin

2. **Access Control**:
   - Only superadmin can access admin management routes
   - Regular admins cannot see admin management menu
   - 403 Forbidden error for unauthorized access

3. **Password Security**:
   - Passwords are hashed using Laravel's Hash facade
   - Password confirmation required on creation
   - Optional password update (only if provided)

## Factory Updates

### AdminFactory
- Added `is_superadmin` field (default: false)
- Added `superadmin()` state method for testing

## Usage

### Login as Superadmin
1. Email: `superadmin@gmail.com`
2. Password: `password`

### Create New Admin
1. Login as superadmin
2. Navigate to "مدیریت ادمین‌ها" in sidebar
3. Click "ایجاد ادمین جدید"
4. Fill in the form
5. Submit

### Edit Admin
1. Login as superadmin
2. Navigate to admin list
3. Click edit icon next to admin
4. Update fields
5. Submit

### Delete Admin
1. Login as superadmin
2. Navigate to admin list
3. Click delete icon next to admin
4. Confirm deletion

## Notes

- Only ONE superadmin should exist in the system
- Superadmin is created via seeder, not through the admin management interface
- Regular admins have no access to admin management features
- All admin operations are logged through Laravel's error handling
