## About Blog

A blogging website where users can write and publish posts that are visible to everyone. It supports full CRUD operations and image uploads, with authentication and authorization built on Laravel Breeze.

## Features

- Registration and login with Laravel Breeze
- Create, read, update and delete blog posts
- Image uploads for posts
- Public posts that anyone can read
- Authorization so users can manage only their own posts

## Tech Stack

- **Backend:** PHP, Laravel, Laravel Breeze
- **Database:** MySQL
- **Frontend:** HTML, CSS, Tailwind CSS

## Getting Started

You need PHP, Composer, MySQL, Node.js and npm.

```bash
git clone https://https://github.com/Rabya25/laravel-blog-crud-
cd laravel-blog
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database and add its details to `.env` (with `DB_CONNECTION=mysql`). Then run:

```bash
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.
