# Bilingual Website - CodeIgniter 4

A modern bilingual website supporting Arabic (RTL) and English (LTR) built with CodeIgniter 4.

## Features

- **Bilingual Support**: Full Arabic and English language support
- **RTL/LTR Layouts**: Automatic layout direction switching based on language
- **Modern Design**: Clean, responsive design using Bootstrap 5
- **SEO Optimized**: Proper hreflang tags, meta descriptions, and semantic HTML
- **Contact Form**: Working contact form with validation
- **Database Ready**: Migrations for pages, settings, and contact messages

## Requirements

- PHP 8.1 or higher
- MySQL 8.0+ or MariaDB 10.4+
- Composer
- Apache/Nginx web server

### PHP Extensions Required
- intl
- mbstring
- json
- mysqlnd
- curl

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd bilingual-website
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp env .env
```

Edit `.env` file and update:
- `CI_ENVIRONMENT` = production (for live) or development
- `app.baseURL` = Your website URL
- Database credentials

### 4. Create Database

Create a MySQL database:

```sql
CREATE DATABASE bilingual_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations

```bash
php spark migrate
```

### 6. Seed Initial Data (Optional)

```bash
php spark db:seed InitialSeeder
```

### 7. Set Permissions

```bash
chmod -R 777 writable/
```

### 8. Configure Web Server

#### Apache
Make sure `mod_rewrite` is enabled. The `.htaccess` file is included.

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## Directory Structure

```
├── app/
│   ├── Config/          # Configuration files
│   ├── Controllers/     # Application controllers
│   ├── Database/        # Migrations and seeds
│   ├── Filters/         # Request filters
│   ├── Helpers/         # Custom helpers
│   ├── Language/        # Translation files
│   │   ├── ar/          # Arabic translations
│   │   └── en/          # English translations
│   ├── Models/          # Database models
│   └── Views/           # View templates
├── public/
│   ├── css/             # Stylesheets
│   ├── images/          # Image assets
│   └── js/              # JavaScript files
├── writable/            # Cache, logs, sessions
├── PRD.md               # Product Requirements Document
└── README.md            # This file
```

## Routes

| Route | Description |
|-------|-------------|
| `/` | Redirects to default language |
| `/en/` | English homepage |
| `/ar/` | Arabic homepage |
| `/en/about` | English about page |
| `/ar/about` | Arabic about page |
| `/en/services` | English services page |
| `/ar/services` | Arabic services page |
| `/en/contact` | English contact page |
| `/ar/contact` | Arabic contact page |

## Language Files

Language files are located in `app/Language/`:

- `en/App.php` - English translations
- `ar/App.php` - Arabic translations
- `en/Validation.php` - English validation messages
- `ar/Validation.php` - Arabic validation messages

### Adding New Translations

1. Add key-value pair to both `en/App.php` and `ar/App.php`
2. Use in views: `<?= lang('App.keyName') ?>`

## Helper Functions

Available helper functions in `app/Helpers/language_helper.php`:

```php
// Get current locale
current_locale(); // Returns 'en' or 'ar'

// Check if current locale is RTL
is_rtl(); // Returns true/false

// Get text direction
text_direction(); // Returns 'ltr' or 'rtl'

// Generate URL with locale prefix
locale_url('about'); // Returns '/en/about' or '/ar/about'

// Get URL for switching language
switch_locale_url('ar'); // Returns URL with different locale

// Get the other locale
other_locale(); // Returns 'ar' if current is 'en', vice versa

// Get locale display name
locale_name('ar'); // Returns 'العربية'
```

## Customization

### Adding New Pages

1. Create controller method in `app/Controllers/Pages.php`
2. Add route in `app/Config/Routes.php`
3. Create view file in `app/Views/pages/`
4. Add translations in language files

### Modifying Styles

- Main styles: `public/css/style.css`
- RTL overrides: `public/css/rtl.css`

### Adding New Languages

1. Create new folder in `app/Language/` (e.g., `fr/`)
2. Copy and translate `App.php` and `Validation.php`
3. Add locale to `app/Config/App.php` `$supportedLocales`
4. Update language filter if needed

## Development

### Run Development Server

```bash
php spark serve
```

Access at: http://localhost:8080

### Run Migrations

```bash
php spark migrate
php spark migrate:rollback  # Undo last migration
php spark migrate:refresh   # Redo all migrations
```

### Clear Cache

```bash
php spark cache:clear
```

## Production Deployment

1. Set `CI_ENVIRONMENT = production` in `.env`
2. Minify CSS/JS files
3. Enable caching
4. Set proper file permissions
5. Configure HTTPS
6. Set up database backups

## Security Considerations

- CSRF protection is enabled
- Input validation on all forms
- SQL injection prevention via Query Builder
- XSS prevention with `esc()` function
- Secure session handling

## License

MIT License

## Support

For issues and feature requests, please create an issue in the repository.
