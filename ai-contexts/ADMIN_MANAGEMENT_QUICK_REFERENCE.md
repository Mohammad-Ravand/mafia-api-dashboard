# Quick Reference - Admin Management

## Superadmin Login Credentials
- **Email/Mobile**: `superadmin@gmail.com`
- **Password**: `password`

## Key Features Implemented

### ✅ Database Structure
- Added `is_superadmin` field to admins table
- Migration completed and applied

### ✅ Access Control
- **Superadmin** - Full access to admin management (CRUD operations)
- **Regular Admin** - No access to admin management (menu hidden, routes forbidden)

### ✅ Protection Mechanisms
1. Superadmin cannot be deleted
2. Superadmin cannot be edited through admin management
3. Superadmin cannot be deactivated
4. Only one superadmin exists (created via seeder)
5. Regular admins cannot change their `is_superadmin` status

### ✅ Menu Visibility
- Admin management menu only visible to superadmin
- Located in sidebar: "مدیریت ادمین‌ها"

### ✅ CRUD Operations (Superadmin Only)
- **Create**: `/admins/create`
- **Read**: `/admins` (list with pagination)
- **Update**: `/admins/{id}/edit`
- **Delete**: Delete button in list (with confirmation)

### ✅ Validation
- First name: Required
- Mobile/Email: Required, Unique
- Password: Required on create, Min 8 chars, Confirmed
- Password: Optional on update

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── AdminController.php          # CRUD operations
│   ├── Middleware/
│   │   └── EnsureSuperAdmin.php         # Superadmin authorization
│   └── Requests/
│       ├── StoreAdminRequest.php        # Create validation
│       └── UpdateAdminRequest.php       # Update validation
├── Models/
│   └── Admin.php                        # Updated with is_superadmin
└── Services/
    └── AdminService.php                 # Business logic

database/
├── migrations/
│   └── 2025_12_26_140234_add_is_superadmin_to_admins_table.php
├── factories/
│   └── AdminFactory.php                 # Updated with superadmin state
└── seeders/
    └── AdminSeeder.php                  # Creates superadmin

resources/views/
├── admin/
│   └── admins/
│       ├── index.blade.php              # List admins
│       ├── create.blade.php             # Create form
│       └── edit.blade.php               # Edit form
└── components/admin/
    └── main-navigation.blade.php        # Updated sidebar

routes/
└── web.php                              # Added admin routes

bootstrap/
└── app.php                              # Registered superadmin middleware
```

## Testing Steps

1. **Login as Superadmin**
   ```
   Visit: /
   Email: superadmin@gmail.com
   Password: password
   ```

2. **Check Sidebar**
   - You should see "مدیریت ادمین‌ها" menu item

3. **Create Regular Admin**
   - Click "مدیریت ادمین‌ها"
   - Click "ایجاد ادمین جدید"
   - Fill form and submit

4. **Logout and Login as Regular Admin**
   - Login with the credentials you created
   - Check sidebar - "مدیریت ادمین‌ها" should NOT be visible

5. **Try to Access Admin Management as Regular Admin**
   - Visit `/admins` directly
   - Should get 403 Forbidden error

## Common Commands

### Run Migration
```bash
php artisan migrate
```

### Seed Superadmin
```bash
php artisan db:seed --class=AdminSeeder
```

### Fresh Migration with All Seeds
```bash
php artisan migrate:fresh --seed
```

## API Support

All endpoints support JSON responses when `Accept: application/json` header is sent:

### Example JSON Response (List)
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 2,
        "firstname": "John",
        "lastname": "Doe",
        "mobile": "john@example.com",
        "active": true,
        "is_superadmin": false
      }
    ],
    "per_page": 15,
    "total": 1
  }
}
```

### Example JSON Error Response (Unauthorized)
```json
{
  "success": false,
  "message": "Unauthorized. Only superadmin can access this resource."
}
```
