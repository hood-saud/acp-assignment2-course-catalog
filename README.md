# SENG 494 — Assignment 2: Laravel Course Catalog

**Student:** Houd Saud Alshammari (هود سعود الشمري)  
**Student ID:** 202206724  
**Stack:** Laravel 12, PHP 8.2+, Blade, Eloquent, SQLite (default)

A small, read-only course catalog. Visitors can browse ten sample courses and open each course to see its description, learning outcomes, and instructor. The three instructors and their teaching assignments are demonstration data, not official University of Hail records.

## Requirements

- PHP 8.2 or newer supported by Laravel 12. The lock file resolves dependencies for PHP 8.2.12 compatibility.
- Composer 2 and its required PHP extensions.
- Enable `pdo_sqlite` and `sqlite3` for the default database, plus Laravel's standard extensions including `mbstring`, `openssl`, `fileinfo`, `dom`, `xml`, and `curl`.
- Git, if cloning or publishing the repository.
- Node.js and npm are **not required**. CSS is served directly from `public/css/catalog.css`.

Implementation was tested on PHP 8.3.11, Laravel 12.74.0, and SQLite. MySQL configuration is documented below but was not integration-tested in this environment.

## Setup from the ZIP or a clone

Extract the ZIP first. Open a terminal inside `acp-assignment2-course-catalog`, where `artisan` and `composer.json` are located. Run the following commands one at a time on Windows, macOS, or Linux:

```bash
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

Open **http://127.0.0.1:8000/courses**. Click any course title or arrow to view its details. `/` redirects to `/courses`.

The project ships with `composer.lock`, so `composer install` installs the same dependency versions. `vendor/`, the local `.env`, and database files are intentionally excluded from the submitted ZIP and Git history.

On subsequent runs, use `php artisan serve`. To rerun the seed, use `php artisan db:seed`; existing sample records are updated rather than duplicated. The seed does not delete unrelated records. Run `php artisan migrate:fresh --seed` **only on a disposable local database** because it deletes existing tables.

### Windows / XAMPP

If `php` is not recognized in PowerShell, add it for that terminal session:

```powershell
$env:Path = "C:\xampp\php;" + $env:Path
php -v
php --ini
```

Composer must also be installed and available in the terminal. If SQLite reports `could not find driver`, enable `extension=pdo_sqlite` and `extension=sqlite3` in the PHP configuration shown by `php --ini`, and restart the server. Default SQLite setup does not need Apache or MySQL to be started in XAMPP.

### Optional MySQL configuration

Create an empty database named `course_catalog`. Change only these settings in your local `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=course_catalog
DB_USERNAME=root
DB_PASSWORD=
```

Port `3307` matches the student's previous XAMPP setup; change it to the port actually configured on your computer (often `3306`). Use your own local database credentials and never commit them. Ensure `pdo_mysql` is enabled. Then run:

```bash
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

## Assignment requirements and implementation

| Requirement | Implementation |
| --- | --- |
| List route | `GET /courses` → `CourseController@index` |
| Details with route parameter | `GET /courses/{id}` → `CourseController@show`; numeric parameter, `findOrFail` for missing records |
| Controller made with Artisan | `php artisan make:controller CourseController` was executed before implementing the actions |
| Shared Blade layout | Both course pages and the custom 404 page use `@extends('layouts.app')` |
| Reusable Blade component | `resources/views/components/course-card.blade.php`, rendered with `<x-course-card :course="$course" />` |
| Loops and conditions | `@foreach` displays course cards and outcomes; `@if` handles empty courses/outcomes |
| Migrations | `create_instructors_table` and `create_courses_table`; unique email/code, foreign key to instructors |
| Seed data | `CourseCatalogSeeder` creates 3 instructors and 10 courses |
| Relationships | `Instructor::courses()` uses `hasMany`; `Course::instructor()` uses `belongsTo` |
| Instructor shown | Instructor name appears on every course card and details page |
| Professional practice | Incremental Git commits, setup documentation, ignored secrets, lifecycle explanation, AI disclosure |

### Database design

One instructor has many courses. Each course belongs to exactly one instructor through the non-null `courses.instructor_id` foreign key. Deleting an instructor with linked courses is restricted. Course codes and instructor email addresses are unique. Learning outcomes are stored as JSON and cast to a PHP array by Eloquent. Listing courses uses eager loading to avoid an extra query for each instructor.

## Laravel request lifecycle

When the browser asks for a page such as `/courses/9`, the request enters through `public/index.php`, which loads Composer and boots the Laravel application. Laravel prepares its services and passes the request through the relevant middleware. The router matches the URL in `routes/web.php` and sends its `id` parameter to `CourseController::show`. The controller uses the `Course` Eloquent model and its instructor relationship to read the database. It then sends the result to the Blade view, which extends the common layout and becomes HTML. Laravel sends that HTML back through the middleware to the browser. If the course does not exist, `findOrFail` produces a 404 response instead of a details page.

## Development commands used

The application skeleton was created using Composer, and the controller, models, migrations, and seeder were generated using Artisan before they were implemented:

```bash
composer create-project laravel/laravel acp-assignment2-course-catalog "12.*" --no-install --no-scripts
php artisan make:controller CourseController
php artisan make:model Instructor --migration
php artisan make:model Course --migration
php artisan make:seeder CourseCatalogSeeder
```

Dependency configuration was adjusted for PHP 8.2.12 and frontend tooling was removed because this project uses ordinary CSS. Development commits record real stages of this AI-assisted session; they do not claim work on earlier days. The commits identify OpenAI Codex as the author of generated implementation work.

## Verification

```bash
php artisan test
php artisan route:list --path=courses
php artisan view:cache
composer validate --strict
```

The feature suite contains **10 tests / 161 assertions** covering the redirect, all ten list/detail pages, instructor names, empty states, invalid identifiers, reseeding, both relationship directions, the foreign key, and escaped HTML output. Tests use a separate in-memory SQLite database, leaving the development database unchanged.

## AI-use statement

**OpenAI ChatGPT (Codex)** was used extensively to interpret the assignment, generate the project implementation (routes, controller, models, migrations, seeders, Blade views and CSS), create and run tests, troubleshoot setup, and draft this documentation, including the lifecycle explanation. The starter application and installed dependencies come from Laravel and Composer packages. This is an AI-assisted implementation, not unaided student work. The student should review and understand it and rewrite the lifecycle paragraph in their own words before submission, as the assignment requests. No student review or personal authorship is claimed by this README.

## Git and submission

Submit the project ZIP without `vendor/`, plus the URL of a Git repository containing the project and its commit history. The top-level `course-catalog.bundle` in the download preserves the actual local development commits. To restore it with history from the directory containing the bundle:

```bash
git clone course-catalog.bundle course-catalog-repo
cd course-catalog-repo
git remote remove origin
```

Create an empty repository on your Git host, without adding a README or `.gitignore`, then use its actual URL:

```bash
git remote add origin YOUR_REPOSITORY_URL
git push -u origin main
```

Do not initialize a new repository in the source ZIP if you want to retain the existing development history. Use the bundle clone above. Make sure the instructor can access the repository. The bundle is a convenience copy of the Git history; it does not replace the required online repository link.

The instruction screenshots disagree on total marks (4 vs 5) and deadline (week 11 vs week 14). All four rubric tasks are implemented; use the deadline shown in your current course submission portal.

## References

- [Laravel 12 installation](https://laravel.com/docs/12.x/installation)
- [Controllers and Artisan generation](https://laravel.com/docs/12.x/controllers)
- [Blade templates and components](https://laravel.com/docs/12.x/blade)
- [Eloquent relationships](https://laravel.com/docs/12.x/eloquent-relationships)
- [Database migrations](https://laravel.com/docs/12.x/migrations)
- [Database seeding](https://laravel.com/docs/12.x/seeding)
- [Request lifecycle](https://laravel.com/docs/12.x/lifecycle)
