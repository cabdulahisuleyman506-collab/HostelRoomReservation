# Hostel Room Reservation

PHP and MySQL course project with a design preview, a PHP starter page, database connection setup, and SQL scripts. Reservation and admin functionality remain to be implemented.

Open the repository root in VS Code. PHP with PDO MySQL is required. Keep credentials in the ignored root `.env`; copy `.env.example` only if `.env` does not already exist. See [Railway MySQL setup](docs/09-mysql-setup.md) for tunnel and direct-connection settings.

From PowerShell at the repository root:

```powershell
& "C:\xampp\php\php.exe" config/check-database.php
& "C:\xampp\php\php.exe" -S localhost:8000 -t public
```

Open `http://localhost:8000/` for the starter page or `http://localhost:8000/design-preview/` for the complete static design preview. The preview is separate from the PHP application. See [design/README.md](design/README.md) for its source and limitations. Serve only `public/` as the document root.

The `app/`, `config/`, `database/`, `docs/`, `public/`, `routes/`, `storage/`, and `design/` directories hold the application, configuration, SQL, project documentation, public assets, routes, local files, and design source respectively. The schema and fictional seed scripts are for a later initialization stage; do not run them until the target database is reviewed.
