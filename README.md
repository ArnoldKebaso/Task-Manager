# Task Manager

A small Laravel task manager. Add, rename, delete, and reorder tasks in the browser. MySQL stores task names, timestamps, and priorities. The project selector opens an independent task list for each project.

## Stack

Verified with PHP 8.3.13, Laravel 12.77.0, MySQL 8.0.40, Composer 2.11.4, Node.js 24.22.1, and npm 10.8.3. The UI uses Blade, custom CSS, SortableJS 1.15.7, and Vite 7.3.8. PHP feature tests use PHPUnit 11.5.

## Prerequisites

- PHP 8.3 or newer with PDO, PDO MySQL, Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, Session, Tokenizer, and XML. The test runner also needs XMLWriter. Enable Zip or install a supported archive extractor for Composer downloads.
- Composer 2, MySQL 8, and Node.js 20.19+ in the 20.x line or Node.js 22.12+ with npm.

## Local installation

1. Extract the submission ZIP and open a terminal inside `task-manager`. Install the locked dependencies.

   ```sh
   composer install
   npm ci
   ```

2. Create the environment file. On Windows PowerShell, run `Copy-Item .env.example .env`. On macOS or Linux, run `cp .env.example .env`.

3. In MySQL, create a dedicated schema with a MySQL account that can read, write, and migrate it. For example, run this SQL with a MySQL administrator account.

   ```sql
   CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   Set `DB_CONNECTION=mysql` and update `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Use your own database account and keep `.env` local. Set `APP_URL` to the address you use if it differs from the default.

4. Generate an application key, run the migrations, and start the app.

   ```sh
   php artisan key:generate
   php artisan migrate
   npm run build
   php artisan serve
   ```

5. Open [http://localhost:8000](http://localhost:8000). The migrations create the **Default** project with an empty task list.

### Troubleshooting MySQL access denied (1045)

MySQL Workbench and Laravel connect separately. If Workbench connects but Laravel reports `SQLSTATE[HY000] [1045]`, check that `.env` points to the intended MySQL instance. Match `DB_HOST` and `DB_PORT` to the Workbench connection for that instance. Use the username and password of the MySQL account you granted access to the `DB_DATABASE` schema. Port `3306` in `.env.example` is a default. Set `DB_PORT` to the actual port if your instance uses a different one.

After correcting the connection settings, run these commands from the application directory and refresh the task list.

```sh
php artisan config:clear
php artisan migrate:status
```

## Using the app

- Choose a **Project** or use **New project** to start a separate list. The URL remembers the selection on refresh.
- Enter a name under **New task** and select **Add task**. Use the pencil to edit a name and the trash button to delete a task after confirming.
- Drag a task by its handle, or focus the handle and press **Alt + Up Arrow** or **Alt + Down Arrow**. Wait for **Order saved** before refreshing. A failed request restores the previous visible order and prompts a refresh.

Priority #1 is at the top of each project. New tasks append at the bottom. Deleting a task closes the gap in that project's priorities. A reorder sends the complete list of task IDs, and the server validates membership and calculates consecutive priorities in one MySQL transaction. A concurrent addition or deletion can make a browser list stale. Refresh to load the current list.

## Running tests

Create a separate MySQL schema with a name ending in `_testing`, such as `task_manager_testing`. Use a dedicated account with access limited to that schema. **The test suite uses `RefreshDatabase` and can drop all tables in its configured schema.**

Copy `.env` to `.env.testing` and set `APP_ENV=testing`, `DB_CONNECTION=mysql`, `DB_DATABASE=task_manager_testing`, and the test account credentials. Keep `APP_KEY` populated and leave `DB_URL` unset. Run the following from the application directory.

```sh
php artisan config:clear
php artisan test
php vendor/bin/pint --test
```

The feature suite covers CRUD, validation, saved order, rejected reorder requests, and project isolation.

## Deployment

1. Back up the target database before deploying a schema change. Configure a dedicated MySQL database and environment values on the server. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the HTTPS origin, and `SESSION_SECURE_COOKIE=true`.
2. Run `composer install --no-dev --optimize-autoloader`. Build assets with `npm ci` and `npm run build` on the host or in CI. Deploy the resulting `public/build` files with the source.
3. For a new installation, run `php artisan key:generate --force`. Preserve that key across later deployments. Allow the PHP service user to write to `storage` and `bootstrap/cache`.
4. Run `php artisan migrate --force` during the deployment. Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache` after setting production environment values.
5. Point the web server document root at `public/`, route application requests through `public/index.php`, and serve the site over HTTPS. [Laravel deployment documentation](https://laravel.com/docs/12.x/deployment)

## Known limitations

Authentication and multi-user authorization are outside the assessment scope. Anyone who can access the application can manage every project and task. Deploy behind trusted access controls if the site is reachable from a shared network.
