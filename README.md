# Laravel Task Manager

Mini proyecto desarrollado en Laravel con arquitectura en capas, pensado como ejercicio técnico para entrevistas.

## Características
- Autenticación con Laravel Breeze
- Gestión de tareas por usuario
- Estados de tareas (pending / done)
- Arquitectura Controller + Service + Repository
- Separación de dominio y persistencia
- UI con Blade + Tailwind

## Stack
- PHP 8.2+
- Laravel 12
- MariaDB
- Tailwind CSS
- Laravel Breeze

## Instalación

```bash
git clone https://github.com/TU_USUARIO/laravel-task-manager.git
cd laravel-task-manager
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
