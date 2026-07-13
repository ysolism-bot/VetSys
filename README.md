# VetSys (Veterinary System)

VetSys is a modern, object-oriented web application built with the Laravel PHP framework, designed to manage veterinary clinics efficiently.

## Features

- **Client Management**: Keep track of pet owners.
- **Pet Management**: Register pets and associate them with their respective clients.
- **Clinical History**: Maintain comprehensive medical records for each pet.

## Architecture

This project is built using Object-Oriented Programming (OOP) principles, leveraging Laravel's Eloquent ORM and MVC (Model-View-Controller) architecture.

Key models include:
- `User`
- `Client`
- `Pet`
- `ClinicalHistory`

## Setup Instructions

1. Clone the repository.
2. Run `composer install` to install PHP dependencies.
3. Run `npm install` to install frontend dependencies.
4. Copy `.env.example` to `.env` and configure your database.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate` to set up the database tables.
7. Run `php artisan serve` to start the local development server.
