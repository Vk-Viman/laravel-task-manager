<p align="center">
	<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" alt="Laravel" width="320">
</p>

<h1 align="center">Laravel Task Manager</h1>

<p align="center">
	A polished task management app built with Laravel Breeze, Blade, Tailwind CSS, and Vite.
</p>

<p align="center">
	<a href="#overview"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13"></a>
	<a href="#overview"><img src="https://img.shields.io/badge/Breeze-Auth-4B5563?style=for-the-badge&logo=laravel&logoColor=white" alt="Breeze Auth"></a>
	<a href="#tech-stack"><img src="https://img.shields.io/badge/Blade-Templates-1F2937?style=for-the-badge&logo=laravel&logoColor=white" alt="Blade"></a>
	<a href="#tech-stack"><img src="https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS"></a>
</p>

<p align="center">
	<img src="https://skillicons.dev/icons?i=laravel,php,tailwindcss,vite,mysql" alt="Tech stack icons">
</p>

## Overview

Laravel Task Manager is designed for fast, secure, and focused task tracking. It gives each authenticated user a clean dashboard to create, update, complete, and remove their own tasks while keeping the interface simple and easy to use.

## Features

- Secure user registration, login, and logout
- Full task CRUD for authenticated users
- Per-user task ownership and authorization checks
- Task status support with `pending` and `done`
- Clean Blade UI with Tailwind CSS styling
- Responsive dashboard and edit workflow
- Lightweight structure that is easy to extend

## Highlights

- Clear task workflow for everyday use
- Polished layout with modern spacing and states
- Strong controller-level access protection
- Practical, maintainable project structure

## Tech Stack

<table>
	<tr>
		<td align="center" width="140">
			<img src="https://skillicons.dev/icons?i=laravel" alt="Laravel" width="48"><br>
			Laravel 13
		</td>
		<td align="center" width="140">
			<img src="https://skillicons.dev/icons?i=php" alt="PHP" width="48"><br>
			PHP 8.2+
		</td>
		<td align="center" width="140">
			<img src="https://skillicons.dev/icons?i=tailwindcss" alt="Tailwind CSS" width="48"><br>
			Tailwind CSS
		</td>
		<td align="center" width="140">
			<img src="https://skillicons.dev/icons?i=vite" alt="Vite" width="48"><br>
			Vite
		</td>
		<td align="center" width="140">
			<img src="https://skillicons.dev/icons?i=mysql" alt="MySQL" width="48"><br>
			MySQL
		</td>
	</tr>
</table>

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or another supported database engine

## Installation

1. Clone the repository.
2. Move into the project folder.
3. Install PHP dependencies with `composer install`.
4. Install frontend dependencies with `npm install`.
5. Copy `.env.example` to `.env`.
6. Configure your database credentials in `.env`.
7. Generate the application key with `php artisan key:generate`.
8. Run the database migrations with `php artisan migrate`.
9. Build the frontend assets with `npm run build`.
10. Start the local development server with `php artisan serve`.

## Usage

After logging in, users are redirected to the task dashboard where they can:

- create a new task
- mark a task as completed or pending
- edit task details
- delete a task
- view only their own records

## Security

- All task routes are protected by authentication middleware.
- Users can only access tasks that belong to their account.
- Ownership checks are enforced before edit, update, or delete actions.

## Task Model

Each task includes the following fields:

- title
- description
- status (`pending` / `done`)
- created_at

## Project Structure

- [app/Http/Controllers/TaskController.php](app/Http/Controllers/TaskController.php) - task CRUD logic
- [app/Models/Task.php](app/Models/Task.php) - task model and relationship definitions
- [database/migrations/](database/migrations) - task table schema and updates
- [resources/views/tasks/](resources/views/tasks) - Blade views for listing and editing tasks
- [routes/web.php](routes/web.php) - authenticated task routes

## Notes

- The UI is intentionally clean, minimal, and functional.
- Task completion is handled through the `pending` and `done` flow.
- This project is ready to clone, run, and extend.
