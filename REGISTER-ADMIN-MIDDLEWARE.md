# 🔧 Đăng Ký Admin Middleware

## Cách 1: Đăng Ký trong bootstrap/app.php (Laravel 11)

Mở file `bootstrap/app.php` và thêm:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

## Cách 2: Đăng Ký trong app/Providers/AppServiceProvider.php (Laravel 10)

Mở file `app/Providers/AppServiceProvider.php` và thêm vào method `boot()`:

```php
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

public function boot(): void
{
    Route::middlewareGroup('admin', [
        AdminMiddleware::class,
    ]);
    
    // Hoặc đăng ký alias
    $this->app['router']->aliasMiddleware('admin', AdminMiddleware::class);
}
```

## Cách 3: Đăng Ký trong app/Http/Kernel.php (Laravel 10)

Nếu file `app/Http/Kernel.php` tồn tại, thêm vào `$middlewareAliases`:

```php
protected $middlewareAliases = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    // ... other middleware
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
];
```

## Sau Khi Đăng Ký

Chạy:
```bash
php artisan route:clear
php artisan config:clear
```

Sau đó test routes:
```bash
php artisan route:list | grep admin
```


