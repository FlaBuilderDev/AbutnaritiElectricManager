# Gestor de Presupuestos (Laravel + Tailwind)

## Requisitos
- PHP 8.2+
- Composer
- MySQL / MariaDB
- Node 18+

## Instalación
```bash
cp .env.example .env
# Configurar DB en .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
composer install
npm install
php artisan key:generate
php artisan migrate:fresh
npm run build   # o npm run dev
php artisan serve
