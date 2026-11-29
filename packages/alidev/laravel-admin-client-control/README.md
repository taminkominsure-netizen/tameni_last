# Laravel Admin Client Control

[![Latest Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/alidev/laravel-admin-client-control)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE.md)
[![Laravel](https://img.shields.io/badge/Laravel-10.x%20|%2011.x-red.svg)](https://laravel.com)

A comprehensive Laravel package providing an admin control panel to manage clients with features including card approval/rejection, journey path management, status tracking, and detailed activity monitoring.

## ✨ Features

- 🎯 **Card Approval System**: Approve or reject client cards with reasons
- 🔄 **Path Management**: Move clients between different journey steps (0-12)
- 📊 **Status Tracking**: Monitor active/inactive clients in real-time
- 📍 **Journey Tracking**: Know exactly which step each client is on
- 📝 **Admin Notes**: Add and manage notes for each client
- 🔐 **Access Control**: Toggle whether clients can proceed to next steps
- 🕐 **Activity Monitoring**: Track last activity timestamps
- 🎨 **Beautiful UI**: Pre-built, responsive admin control panel

## 📋 Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x
- SweetAlert package for notifications

## 📦 Installation

### Step 1: Install via Composer

```bash
composer require alidev/laravel-admin-client-control
```

### Step 2: Run Installation Command

```bash
php artisan admin-client-control:install
```

This will:
- Publish configuration file to `config/admin-client-control.php`
- Publish migration files
- Publish view files (optional)
- Run migrations (with confirmation)

### Step 3: Update Your Client Model

Add the new fillable fields to your `Client` model:

```php
protected $fillable = [
    // ... your existing fields
    'card_approval_status',
    'card_rejection_reason',
    'reviewed_by',
    'reviewed_at',
    'admin_notes',
    'can_proceed',
];

protected $casts = [
    // ... your existing casts
    'can_proceed' => 'boolean',
    'reviewed_at' => 'datetime',
];
```

## ⚙️ Configuration

The package will publish a configuration file at `config/admin-client-control.php`:

```php
return [
    // Your Client model class
    'client_model' => env('ADMIN_CLIENT_MODEL', 'App\Models\Client'),

    // Route configuration
    'route' => [
        'prefix' => 'clients',
        'middleware' => ['web', 'auth'],
        'name_prefix' => 'clients.',
    ],

    // Define your journey steps
    'steps' => [
        0 => 'لم يبدأ',
        1 => 'الخطوة الأولى - البيانات الشخصية',
        // ... more steps
    ],

    // Other configurations...
];
```

## 🚀 Usage

### Accessing the Admin Control Panel

Navigate to the admin control panel for any client:

```
/clients/{client_id}/admin-control
```

Or use the route name:

```php
route('clients.adminControl', $client->id)
```

### Adding Button to Your Client List

In your client index view:

```blade
<a href="{{ route('clients.adminControl', $client->id) }}" 
   class="btn btn-success">
    <i class="fa fa-user-shield"></i> Admin Control
</a>
```

### Available Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/clients/{id}/admin-control` | GET | Display control panel |
| `/clients/{id}/approve-card` | POST | Approve client card |
| `/clients/{id}/reject-card` | POST | Reject client card |
| `/clients/{id}/change-path` | POST | Change client journey path |
| `/clients/{id}/toggle-status` | POST | Toggle active/inactive |
| `/clients/{id}/toggle-proceed` | POST | Toggle can proceed |
| `/clients/{id}/update-notes` | POST | Update admin notes |

## 🎨 Customization

### Publishing Views

To customize the admin control panel view:

```bash
php artisan vendor:publish --tag=admin-client-control-views
```

Views will be published to:
```
resources/views/vendor/admin-client-control/
```

### Publishing Configuration Only

```bash
php artisan vendor:publish --tag=admin-client-control-config
```

### Publishing Migrations Only

```bash
php artisan vendor:publish --tag=admin-client-control-migrations
```

## 📊 Database Schema

The package adds these fields to your `clients` table:

| Field | Type | Description |
|-------|------|-------------|
| `card_approval_status` | ENUM | pending, approved, rejected |
| `card_rejection_reason` | TEXT | Reason for rejection |
| `reviewed_by` | BIGINT | Admin user ID |
| `reviewed_at` | TIMESTAMP | Review timestamp |
| `admin_notes` | TEXT | Admin notes about client |
| `can_proceed` | BOOLEAN | Can client proceed to next step |

## 🔐 Security

The package uses Laravel's validation and mass assignment protection. Make sure to:

1. Add authentication middleware in config
2. Implement proper authorization policies
3. Validate all user inputs

Example authorization:

```php
// In your AuthServiceProvider
Gate::define('manage-clients', function ($user) {
    return $user->isAdmin();
});
```

## 🎯 Features in Detail

### Card Approval System

Approve or reject client cards with ease:

```php
// Approve
POST /clients/{id}/approve-card
{
    "admin_notes": "البطاقة صحيحة"
}

// Reject
POST /clients/{id}/reject-card
{
    "rejection_reason": "رقم البطاقة غير صحيح",
    "admin_notes": "يجب التواصل مع العميل"
}
```

### Path Management

Move clients to any step in their journey:

```php
POST /clients/{id}/change-path
{
    "end_point": 5,
    "admin_notes": "تم تجاوز مشكلة OTP"
}
```

### Status Tracking

Monitor client activity in real-time. The package tracks:
- Active/Inactive status
- Last activity timestamp
- Current journey step
- Approval status

## 🛠️ Advanced Usage

### Using Package Commands

```bash
# Full installation with all prompts
php artisan admin-client-control:install

# Force overwrite existing files
php artisan admin-client-control:install --force

# Install only migrations
php artisan admin-client-control:install --migrations

# Install only config
php artisan admin-client-control:install --config

# Install only views
php artisan admin-client-control:install --views
```

### Custom Client Model

If you have a custom Client model:

```php
// In config/admin-client-control.php
'client_model' => App\Models\CustomClient::class,
```

### Custom Layout

To use your own dashboard layout:

```php
// In config/admin-client-control.php
'views' => [
    'layout' => 'admin.layouts.master',
],
```

## 🧪 Testing

```bash
composer test
```

## 📝 Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on recent changes.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 🔒 Security

If you discover any security-related issues, please email security@example.com instead of using the issue tracker.

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## 👨‍💻 Author

**Ali Developer**
- Email: ali@taminibon.online
- Website: [taminibon.online](https://taminibon.online)

## 🙏 Credits

- Built with ❤️ using Laravel
- Icons by Font Awesome
- Notifications by SweetAlert2

---

**Made with ❤️ for the Laravel community**
