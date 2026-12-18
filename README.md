# MDBG SmartCity (Laravel)

Laravel rebuild of the MDBG SmartCity GIS modules (Assessment, Facility, Emarris/MARRIS, License, EIS, Drone) on **PostgreSQL + PostGIS**.

## Requirements

- PHP 8.2+
- Composer
- PostgreSQL 14+ with **PostGIS**
- `pg_restore` (PostgreSQL client tools)
- Node.js 18+ (optional, for Vite assets)

## Quick start (clone → migrate → seed)

```bash
git clone https://github.com/nadispatial/mdbg_new.git
cd mdbg_new

composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database and user (example):

```bash
sudo -u postgres psql -c "CREATE USER mdbg WITH PASSWORD 'secret';"
sudo -u postgres psql -c "CREATE DATABASE mdbg OWNER mdbg;"
sudo -u postgres psql -d mdbg -c "CREATE EXTENSION IF NOT EXISTS postgis;"
```

Edit `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=mdbg
DB_USERNAME=mdbg
DB_PASSWORD=secret
```

### Recommended: one-shot schema + data

```bash
php artisan mdbg:db-install --force
```

This loads:

- `database/schema/pgsql-schema.sql` (schemas, PostGIS tables, indexes)
- `database/seeders/dumps/mdbg_data.dump` (GIS / module seed data)

### Or: migrate then seed

```bash
php artisan migrate --force
php artisan db:seed --force
```

Then serve:

```bash
php artisan serve
# app at http://127.0.0.1:8000
```

Default local admin credentials depend on seeded `administrator.admin_user` / `staff.authority_user` rows from the dump — reset passwords in DB after first login if needed.

## What is included in the DB dump

- Assessment (`assessment.penilaian_shp`, ~38k)
- License (`lesen.pelesenan_shp`)
- Facility / MARRIS layers (lampu, parking, bonggol, papan tanda, jalan, …)
- Admin / staff / departments (seed accounts)
- Base maps helpers (`mukim_mdbg_shp`, `taman_mdbg_shp`, `kaw_oper_shp`, gunatanah, …)

Excluded from the dump (regenerated / not needed for local clone):

- `spatial_ref_sys` (comes with PostGIS)
- OAuth / personal access tokens
- Audit trail history
- `failed_jobs` / migration history rows (rebuilt by install)

## Notes

- Do **not** commit `.env` (secrets). Use `.env.example` as the template.
- GeoServer is optional for styling reference; map data is served from PostGIS via `/gis/geojson` and module data controllers.
- Seed dump is ~38MB (`database/seeders/dumps/mdbg_data.dump`).

## Useful commands

```bash
php artisan mdbg:db-install --force          # schema + data
php artisan mdbg:db-install --schema-only --force
php artisan mdbg:db-install --data-only --force
php artisan migrate:status
```
