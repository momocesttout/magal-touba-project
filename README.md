# Magal de Touba - Application de Gestion des Pèlerins

## 📋 Description

Application web complète pour la gestion du pèlerinage du Magal de Touba, permettant aux pèlerins de s'inscrire, consulter les horaires, points d'intérêt et recevoir des notifications.

## 🏗️ Architecture

- **Backend**: Laravel 10 + API REST + Laravel Sanctum
- **Frontend**: React 18 + Tailwind CSS + Axios
- **Base de données**: MySQL
- **Authentification**: JWT avec Laravel Sanctum

## 🚀 Démarrage rapide

### Prérequis

- PHP 8.1+
- Composer
- Node.js 16+
- MySQL 8.0+
- Git

### Installation Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve