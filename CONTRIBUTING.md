# Contributing

Thanks for considering a contribution to `codersandip/telescope-exporter`.

## Local Setup

Clone the repository:

```bash
git clone https://github.com/codersandip/telescope-exporter.git
cd telescope-exporter
```

Install dependencies:

```bash
composer install
```

Validate the package:

```bash
composer validate
```

Run PHP syntax checks:

```bash
php -l src/TelescopeExportServiceProvider.php
php -l src/Http/Controllers/TelescopeExportController.php
php -l src/Services/CurlGeneratorService.php
php -l src/Services/PostmanGeneratorService.php
php -l routes/web.php
php -l config/telescope-exporter.php
```

## Testing In A Laravel App

Use a local Laravel application with Telescope installed.

Add this package as a path repository:

```bash
composer config repositories.telescope-exporter path ../telescope-exporter
composer require codersandip/telescope-exporter:@dev
```

Confirm the routes exist:

```bash
php artisan route:list
```

Open:

```text
/telescope-api/export
```

## Pull Requests

- Keep changes focused.
- Update `README.md` when behavior changes.
- Update `CHANGELOG.md` for user-facing changes.
- Do not include unrelated formatting churn.
- Make sure the package remains compatible with Laravel 8, 9, 10, and 11 unless the change intentionally updates support.

## Security

Do not open public issues for security problems that expose sensitive request data. Use the repository security advisory flow or contact the maintainer privately.
