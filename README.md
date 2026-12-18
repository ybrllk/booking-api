# Meeting Room Booking API

A RESTful API for managing meeting rooms and room reservations, built with **Laravel 13**, **Sanctum**, and **PostgreSQL**.

## Features

- **Room Management (`/api/rooms`)**: Create, list, view, update, and delete meeting rooms with capacity and optional location metadata.
- **Booking Management (`/api/bookings`)**: Create, view, and delete room reservations linked to users and rooms (`Booking::with(['user', 'room'])`).
- **Capacity Enforcement**: Rejects booking requests when `attendees` exceeds the target room's `capacity` (`422 Unprocessable Entity`).
- **Conflict Prevention**: Blocks overlapping time slots against existing `approved` bookings for the same room (`409 Conflict`).
- **Approval Workflow**: Supports `pending`, `approved`, and `rejected` booking status transitions via `PUT /api/bookings/{booking}`.
- **Sanctum Auth Ready**: Includes `/api/user` protected by `auth:sanctum` and personal access token migrations.

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/rooms` | List all meeting rooms |
| `POST` | `/api/rooms` | Create a room (`name`, `location`, `capacity`) |
| `GET` | `/api/rooms/{room}` | Get a specific room |
| `PUT` | `/api/rooms/{room}` | Update a room |
| `DELETE` | `/api/rooms/{room}` | Delete a room |
| `GET` | `/api/bookings` | List bookings with `user` and `room` |
| `POST` | `/api/bookings` | Create a booking (validates capacity & time overlaps) |
| `GET` | `/api/bookings/{booking}` | Get a specific booking |
| `PUT` | `/api/bookings/{booking}` | Update booking status (`pending` / `approved` / `rejected`) |
| `DELETE` | `/api/bookings/{booking}` | Delete a booking |
| `GET` | `/api/user` | Return authenticated user (`auth:sanctum`) |

## Tech Stack

- **PHP** `^8.3` / **Laravel** `^13.17`
- **Laravel Sanctum** `^4.0`
- **PostgreSQL** (configurable via `.env`)
- **PHPUnit** `^12.5`

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure PostgreSQL connection variables (DB_CONNECTION, DB_HOST, DB_DATABASE, etc.) in .env
php artisan migrate
php artisan serve
```

Run the test suite:

```bash
php artisan test
```