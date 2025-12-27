# Image Display Examples for Admin Profiles

## Basic Image Display

### In Edit Form (Already Implemented)
```blade
@if($admin->image)
    <div class="mb-3">
        <img src="{{ asset('storage/' . $admin->image) }}" 
             alt="Current Image" 
             style="max-width: 200px; max-height: 200px; border-radius: 8px;">
    </div>
@endif
```

## Additional Display Examples

### 1. In Index Table (List View)
Add a column to show thumbnails:

```blade
<thead>
    <tr>
        <th>ایدی</th>
        <th>تصویر</th>  <!-- Add this -->
        <th>نام</th>
        <th>نام خانوادگی</th>
        <th>موبایل/ایمیل</th>
        <th>وضعیت</th>
        <th>تنظیمات</th>
    </tr>
</thead>
<tbody>
    @forelse ($admins as $admin)
        <tr>
            <td><span class="text-primary">{{ $admin->id }}</span></td>
            <td>
                @if($admin->image)
                    <img src="{{ asset('storage/' . $admin->image) }}" 
                         alt="{{ $admin->firstname }}" 
                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                @else
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center;">
                        <i class="ti ti-user"></i>
                    </div>
                @endif
            </td>
            <td>{{ $admin->firstname }}</td>
            <!-- ... rest of columns ... -->
        </tr>
    @endforelse
</tbody>
```

### 2. In Show View (Detail Page)
If you have an admin show/detail page:

```blade
<div class="row">
    <div class="col-md-4">
        <div class="text-center">
            @if($admin->image)
                <img src="{{ asset('storage/' . $admin->image) }}" 
                     alt="{{ $admin->firstname }}" 
                     class="img-fluid rounded-circle"
                     style="width: 200px; height: 200px; object-fit: cover;">
            @else
                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" 
                     style="width: 200px; height: 200px;">
                    <i class="ti ti-user" style="font-size: 80px; color: white;"></i>
                </div>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <h3>{{ $admin->firstname }} {{ $admin->lastname }}</h3>
        <p><strong>موبایل/ایمیل:</strong> {{ $admin->mobile }}</p>
        <p><strong>وضعیت:</strong> {{ $admin->active ? 'فعال' : 'غیرفعال' }}</p>
        <!-- ... other details ... -->
    </div>
</div>
```

### 3. In Navigation/Header (Logged in Admin)
For showing the logged-in admin's avatar:

```blade
<div class="user-menu">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
        @if(auth()->guard('web')->user()->image)
            <img src="{{ asset('storage/' . auth()->guard('web')->user()->image) }}" 
                 alt="{{ auth()->guard('web')->user()->firstname }}"
                 class="rounded-circle"
                 style="width: 35px; height: 35px; object-fit: cover;">
        @else
            <span class="avatar-placeholder">
                {{ substr(auth()->guard('web')->user()->firstname, 0, 1) }}
            </span>
        @endif
        <span class="user-name">{{ auth()->guard('web')->user()->firstname }}</span>
    </a>
</div>
```

### 4. With Lazy Loading (For Better Performance)
```blade
<img src="{{ asset('storage/' . $admin->image) }}" 
     alt="{{ $admin->firstname }}"
     loading="lazy"
     style="max-width: 200px; max-height: 200px; border-radius: 8px;">
```

### 5. With Error Handling (Fallback Image)
```blade
<img src="{{ asset('storage/' . $admin->image) }}" 
     alt="{{ $admin->firstname }}"
     onerror="this.src='{{ asset('images/default-avatar.png') }}'"
     style="max-width: 200px; max-height: 200px; border-radius: 8px;">
```

## CSS Helpers

Add these to your CSS for consistent image styling:

```css
/* Avatar Styles */
.avatar-sm {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-md {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-lg {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-xl {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
}

/* Avatar Placeholder */
.avatar-placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}
```

## JavaScript Enhancement (Optional)

Add image preview before upload:

```javascript
// Add this to your create/edit forms
document.querySelector('input[name="image"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
        // Validate file size
        if (file.size > 2097152) { // 2MB in bytes
            alert('حجم تصویر نباید بیشتر از 2 مگابایت باشد.');
            e.target.value = '';
            return;
        }
        
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('فرمت تصویر باید JPG، PNG یا GIF باشد.');
            e.target.value = '';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }
});
```

HTML for preview:
```blade
<div class="form-group row mb-5">
    <label class="col-lg-3 form-control-label">تصویر پروفایل</label>
    <div class="col-lg-5">
        <img id="image-preview" src="" alt="پیش‌نمایش" 
             style="max-width: 200px; max-height: 200px; border-radius: 8px; display: none; margin-bottom: 10px;">
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif">
        <small class="form-text text-muted">فرمت‌های مجاز: JPG, JPEG, PNG, GIF - حداکثر حجم: 2MB</small>
    </div>
</div>
```

## API/JSON Response

When returning admin data as JSON:

```php
// In AdminController or API Resource
public function show(Admin $admin): JsonResponse
{
    return response()->json([
        'id' => $admin->id,
        'firstname' => $admin->firstname,
        'lastname' => $admin->lastname,
        'mobile' => $admin->mobile,
        'active' => $admin->active,
        'image' => $admin->image ? asset('storage/' . $admin->image) : null,
        'image_path' => $admin->image, // Raw path for reference
    ]);
}
```

## Blade Component (Advanced)

Create a reusable avatar component:

```blade
<!-- resources/views/components/admin-avatar.blade.php -->
@props(['admin', 'size' => 'md'])

@php
    $sizeClasses = [
        'sm' => 'width: 40px; height: 40px;',
        'md' => 'width: 80px; height: 80px;',
        'lg' => 'width: 150px; height: 150px;',
        'xl' => 'width: 200px; height: 200px;',
    ];
    $style = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

@if($admin->image)
    <img src="{{ asset('storage/' . $admin->image) }}" 
         alt="{{ $admin->firstname }}"
         style="{{ $style }} border-radius: 50%; object-fit: cover;"
         {{ $attributes }}>
@else
    <div style="{{ $style }} border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center;"
         {{ $attributes }}>
        <i class="ti ti-user"></i>
    </div>
@endif
```

Usage:
```blade
<x-admin-avatar :admin="$admin" size="lg" />
<x-admin-avatar :admin="$admin" size="sm" class="mr-2" />
```
