# Deployment Guide

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js 20 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx)

## Production Setup

### 1. Clone Repository

```bash
git clone https://github.com/Joann002/Thumos.git
cd Thumos
```

### 2. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
npm ci --production
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file:
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Configure database credentials
- Set mail driver settings

### 4. Database

```bash
php artisan migrate --force
```

### 5. Build Assets

```bash
npm run build
```

### 6. Optimize

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Set Permissions

```bash
chmod -R 755 storage bootstrap/cache
```

### 8. Configure Web Server

#### Nginx Example

```nginx
server {
    listen 80;
    server_name thumos.example.com;
    root /var/www/thumos/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 9. Set Up Scheduler

Add to crontab:
```
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 10. Queue Worker (Optional)

If using queues:
```bash
php artisan queue:work --daemon
```

## Updates

```bash
git pull origin main
composer install --optimize-autoloader --no-dev
npm ci --production
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
