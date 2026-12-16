# Deploying JerseyFlow (free): Render + TiDB Cloud

The shop runs on **Render** (PHP, free) and the database on **TiDB Cloud** (MySQL-compatible, free).
On your PC it still works with XAMPP at `http://localhost/jerseyflow-ecommerce` exactly as before.

## 1. Database (TiDB Cloud)
You can reuse the same TiDB instance as MyCampusHub. Each app gets its own database.
1. Open your TiDB instance, then **SQL Editor**.
2. Run: `CREATE DATABASE jerseyflow;` and then `USE jerseyflow;`
3. Paste everything from `jerseyflow_tidb.sql` and run it. Use this file, not `jerseyflow_new.sql`:
   TiDB doesn't accept stored procedures, so the stock procedure now lives in `admin/ims/ims_helpers.php`.
4. Check it worked: `SHOW TABLES;` should list 22 tables.
5. Import your products, users and orders (data file made from your local database).

## 2. Website (Render)
1. render.com, then **New**, then **Web Service**, and pick `jerseyflow-ecommerce`.
2. Language **Docker**, Region **Singapore**, Instance type **Free**.
3. **Environment Variables**:

| Key | Value |
|---|---|
| `DB_HOST` | `gateway01.ap-southeast-1.prod.aws.tidbcloud.com` |
| `DB_PORT` | `4000` |
| `DB_USER` | your TiDB username (`xxxx.root`) |
| `DB_PASS` | your TiDB password |
| `DB_NAME` | `jerseyflow` |
| `KHALTI_SECRET_KEY` | your Khalti secret key (without the word `key`), only if you use Khalti |

4. **Deploy Web Service**. The shop opens at `https://<your-app>.onrender.com/`.

## Good to know
- **Links:** the code links to `/jerseyflow-ecommerce/...`. The server serves the same files at that path too,
  so every link works without editing the code.
- **Payments:** eSewa and Khalti now send customers back to the live site instead of `localhost`.
  eSewa still uses the test (sandbox) account `EPAYTEST`.
- **Khalti key:** it is no longer written in the code. Online it comes from Render's `KHALTI_SECRET_KEY` setting.
  On your PC it comes from `secrets.local.php`, which is never uploaded to GitHub.
- **Product images** in `uploads/products/` are pushed with the code (resized copies). Customer profile pictures
  stay on your PC only.
- **New uploads** made on the live site (new products, profile pictures) are erased when the free Render service
  restarts or sleeps. Everything stored in the database is kept.
- **Sleeping:** the free plan sleeps after 15 minutes with no visitors; the next visit takes about a minute.

## What was changed for deployment
- `db_config.php` (new): shared database connection (online: `DB_*` settings; on your PC: XAMPP) and `jf_base_url()`.
- `connect.php`, `admin/connect.php`, `users/connect.php`: now load `db_config.php`.
- `users/esewa_payment.php`, `users/khalti_payment.php`: return links use the real site address; Khalti key from settings.
- `admin/ims/ims_helpers.php`: the `safe_stock_movement` stored procedure rewritten in PHP (same results, tested).
- `index.php`, `Dockerfile`, `.dockerignore` (new): run the shop on PHP 8.3 + Apache.
- `jerseyflow_tidb.sql` (new): database structure TiDB accepts, with the reference data (clubs, countries, kits, sizes,
  payment methods).
- `.gitignore`: product images are now included; `secrets.local.php` is excluded.
