Laravel Passport setup and running

1. Install Passport (run in `laravel_restapi` root):

```
composer require laravel/passport
php artisan migrate
php artisan passport:install
```

2. Ensure `App\Providers\AuthServiceProvider` is registered (this project adds it to `bootstrap/providers.php`).

3. Start the app:

```
php artisan serve --host=127.0.0.1 --port=8000
```

4. API endpoints (base URL `http://127.0.0.1:8000/api`):

- `POST /register` {name,email,password} -> returns token
- `POST /login` {email,password} -> returns token
- `GET /berita` -> list berita
- `GET /berita/{id}` -> berita with comments
- `GET /berita/{id}/komentar` -> list comments
- `POST /berita/{id}/komentar` -> add comment (authenticated, send `Authorization: Bearer <token>` header and `konten` body)

5. Notes:
- If you add CORS or use a mobile client, configure `cors.php` or a middleware accordingly.
