<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Langkah Pembuatan

- Buat Project laravel menggunakan perintah "composer create-project laravel/laravel king_pulsa_be"
- Install package JWT menggunakan perintah "composer require tymon/jwt-auth"
- Publish konfigurasi JWT menggunakan perintah "php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider""
- Generate secret key JWT menggunakan perintah "php artisan jwt:secret"
- Buat database "api_king_pulsa" di MySQL
- Sesuaikan konfigurasi database di file ".env"
- Sesuaikan konfigurasi JWT guard di file "config/auth.php" dengan mengubah default guard menjadi "api" dan menambahkan guard api dengan driver "jwt"
- Sesuaikan model User dengan mengimplementasikan JWTSubject dan menambahkan method getJWTIdentifier dan getJWTCustomClaims
- Buat migration untuk tabel operator, category, wallet, product, top_up_transaction, transaction. Kenapa tidak ada tabel user karena tabel user sudah dibuat sejak awal buat project/bawaan dari laravelnya sendiri jadi tidak usah dibuat ulang.
- Jalankan migration menggunakan perintah "php artisan migrate"
- Buat model operator, category, wallet, product, top_up_transaction, transaction.
- Sesuaikan $fillable di model user, operator, category, wallet, product, top_up_transaction, transaction.
- Jalankan storage link menggunakan perintah "php artisan storage:link" untuk keperluan upload avatar, logo operator, dan icon category
- Buat UserSeeder untuk mengisi data admin awal menggunakan perintah "php artisan make:seeder UserSeeder"
- Jalankan seeder menggunakan perintah "php artisan db:seed --class=UserSeeder"
- Buat AuthController menggunakan perintah "php artisan make:controller AuthController"
- Buat method register, login, logout, me, refresh di AuthController
- Buat CategoryController menggunakan perintah "php artisan make:controller Api/CategoryController"
- Buat method index, store, show, update, destroy di CategoryController
- Buat OperatorController menggunakan perintah "php artisan make:controller Api/OperatorController"
- Buat method index, store, show, update, destroy di OperatorController
- Buat ProductController menggunakan perintah "php artisan make:controller Api/ProductController"
- Buat method index, store, show, update, destroy di ProductController
- Buat WalletController menggunakan perintah "php artisan make:controller Api/WalletController"
- Buat method index (admin lihat semua wallet), me (user lihat saldo sendiri) di WalletController
- Buat TopUpTransactionController menggunakan perintah "php artisan make:controller Api/TopUpTransactionController"
- Buat method index, me, store, approve, reject di TopUpTransactionController
- Buat TransactionController menggunakan perintah "php artisan make:controller Api/TransactionController"
- Buat method index, me, store, success, failed di TransactionController
- Buat middleware IsAdmin menggunakan perintah "php artisan make:middleware IsAdmin"
- Daftarkan middleware IsAdmin di bootstrap/app.php dengan alias "isAdmin"
- Sesuaikan route di file "routes/api.php"
    - Route public: register, login
    - Route protected (auth:api): logout, refresh, me, wallet/me, top-up/me, transaction/me, POST top-up, POST transaction
    - Route protected admin only (auth:api + isAdmin): CRUD category, CRUD operator, CRUD product, GET wallet, GET top-up, approve/reject top-up, GET transaction, success/failed transaction
- Jalankan project menggunakan perintah "php artisan serve"

# Link dokumentasi instalasi JWT

https://jwt-auth.readthedocs.io/en/develop/laravel-installation/
