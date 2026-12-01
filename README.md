# Herbal Sips – Laravel Application

Full Laravel application styled to match the Herbal Sips Figma design (`#f8f7f3` ivory, `#e9ece7` sage, `#36513f` forest green, `Inter` typography).

## Running Locally

1. Configure database in `.env` (defaults to SQLite at `database/database.sqlite`).
2. Run migrations, seeders, and storage link:
   ```sh
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
3. Admin login: `admin@herbalsips.test` / `password` (change this in production).
4. Run automated tests:
   ```sh
   php artisan test
   ```

eSewa uses the public `EPAYTEST` sandbox credentials in `config/services.php`. Set `ESEWA_URL`, `ESEWA_CODE`, and `ESEWA_SECRET` in `.env` for production.
