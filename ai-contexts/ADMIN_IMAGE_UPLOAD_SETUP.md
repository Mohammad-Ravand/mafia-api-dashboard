# Admin Profile Image Upload - Setup Guide

## Overview
This guide explains how to set up and use the admin profile image upload feature.

## Changes Made

### 1. Views Updated
- **create.blade.php**: Changed from URL input to file upload field
- **edit.blade.php**: Added file upload with current image preview

### 2. Request Validation Updated
- **StoreAdminRequest.php**: Changed validation from string to image file
- **UpdateAdminRequest.php**: Changed validation from string to image file

**Validation Rules:**
- File type: Must be an image (jpeg, png, jpg, gif)
- Max size: 2MB (2048 KB)
- Field is optional (nullable)

### 3. Service Layer Enhanced
- **AdminService.php**: Added image upload, storage, and deletion logic
  - `uploadImage()`: Handles file upload to storage
  - `deleteImage()`: Handles file deletion from storage
  - Updated `createAdmin()`: Processes image upload on creation
  - Updated `updateAdmin()`: Processes image upload and deletes old image
  - Updated `deleteAdmin()`: Deletes associated image on admin deletion

### 4. Storage Structure
Images are stored in: `storage/app/public/admins/profiles/`

Naming convention: `{timestamp}_{unique_id}.{extension}`

Example: `1703712345_abc123def456.jpg`

## Setup Instructions

### Step 1: Create Storage Link
The storage link makes files in `storage/app/public` accessible via the web.

Run this command:
```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`.

### Step 2: Verify Storage Directory
Ensure the storage directory exists and has proper permissions:

```bash
mkdir -p storage/app/public/admins/profiles
chmod -R 775 storage
```

### Step 3: Update .gitignore (if needed)
Make sure your `.gitignore` includes:
```
/storage/*.key
/storage/app/public/*
!/storage/app/public/.gitignore
```

## Usage

### Creating a New Admin
1. Navigate to Admin Create page
2. Fill in required fields (firstname, mobile, password)
3. Optionally upload a profile image
4. Submit the form

### Editing an Admin
1. Navigate to Admin Edit page
2. If an image exists, it will be displayed
3. Upload a new image to replace the old one (old image will be automatically deleted)
4. Submit the form

### Displaying Images
To display an admin's profile image in views:

```blade
@if($admin->image)
    <img src="{{ asset('storage/' . $admin->image) }}" alt="{{ $admin->firstname }}">
@else
    <!-- Default avatar or placeholder -->
    <img src="{{ asset('images/default-avatar.png') }}" alt="Default Avatar">
@endif
```

## Database
No database migration is needed. The existing `image` column in the `admins` table stores the file path (string).

## File Structure
```
storage/
  └── app/
      └── public/
          └── admins/
              └── profiles/
                  ├── 1703712345_abc123def456.jpg
                  ├── 1703712346_def789ghi012.png
                  └── ...

public/
  └── storage/ (symlink to storage/app/public)
```

## Security Considerations

1. **File Validation**: Only image files are accepted (jpeg, png, jpg, gif)
2. **Size Limit**: Maximum 2MB per image
3. **Unique Naming**: Files are renamed to prevent conflicts and security issues
4. **Storage Location**: Files are stored outside the public directory by default
5. **Old File Cleanup**: Previous images are automatically deleted when updated

## Troubleshooting

### Images not displaying?
- Verify storage link exists: `ls -la public/storage`
- Check file permissions: `chmod -R 775 storage`
- Ensure APP_URL is correctly set in `.env`

### Upload fails?
- Check PHP upload limits in `php.ini`:
  - `upload_max_filesize = 2M`
  - `post_max_size = 2M`
- Verify storage directory is writable

### Old images not deleted?
- Check storage permissions
- Verify the path stored in database matches actual file location

## API Response (if using JSON)
When creating/updating admins via API, the response will include the image path:

```json
{
  "id": 1,
  "firstname": "John",
  "lastname": "Doe",
  "mobile": "john@example.com",
  "image": "admins/profiles/1703712345_abc123def456.jpg",
  "active": true
}
```

Access the image via: `{APP_URL}/storage/admins/profiles/{filename}`
