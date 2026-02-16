# Shipment Tracking System

A Shipment Tracking Web Application built using the latest stable versions of PHP and Laravel.

This project was developed as part of a PHP/Laravel developer assessment to demonstrate practical implementation of database relationships, server-side rendering, event-driven updates, and clean MVC architecture.

## Project Overview

The application allows users to manage and track shipments efficiently.

Users can:

- View a paginated list of shipments  
- Search shipments by tracking number  
- View complete shipment details  
- Track shipment status history in timeline format  
- Automatically synchronize shipment status based on status logs  

Shipment status is dynamically updated using Laravel model events to maintain data consistency between the `shipments` and `status_logs` tables.

## Tech Stack

- PHP 8.2  
- Laravel 11  
- MySQL  
- Bootstrap 5  
- Blade 

## Features

### 1. Shipment List (/shipments)

- Displays tracking number  
- Receiver name  
- Destination city  
- Current status (Pending / In Transit / Delivered)  
- Shipment date  
- Pagination support  
- Search by tracking number  

### 2. Shipment Details (/shipments/{id})

- Complete sender information  
- Complete receiver information  
- Shipment status timeline  
- Status logs with timestamps  
- Clean and structured UI  

## Database Structure

### shipments table

| Column            | Description                  |
|------------------|------------------------------|
| tracking_number | Unique shipment code         |
| sender_name     | Sender’s name                |
| sender_address  | Sender’s address             |
| receiver_name   | Receiver’s name              |
| receiver_address| Receiver’s address           |
| status          | Current shipment status      |
| created_at      | Timestamp                    |

### status_logs table

| Column       | Description                     |
|--------------|---------------------------------|
| shipment_id | Reference to shipment           |
| status      | Status at this stage            |
| location    | Current shipment location       |
| created_at  | Timestamp                       |

## Architecture Highlights

- Eloquent Relationships (`hasMany`, `belongsTo`)
- Event-driven status synchronization using model boot events
- Clean MVC separation (Model, View, Controller)
- Server-Side Rendering using Blade templates
- Pagination with query string persistence
- Search filtering using query builder
- Database seeding for test data

The system ensures that whenever a new status log is created, the corresponding shipment status is automatically updated to reflect the latest state.

---

## Installation & Setup

Follow the steps below to run the project locally.

### 1. Clone the repository

```bash
git clone https://github.com/your-username/shipment-tracking.git
cd shipment-tracking
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure database

Update your `.env` file:

```
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run migrations

```bash
php artisan migrate
```

### 7. Seed database

```bash
php artisan db:seed --class=ShipmentSeeder
```

### 8. Start development server

```bash
php artisan serve
```

Open in browser: http://127.0.0.1:8000/shipments

## Possible Future Enhancements

- Add status update form from UI
- RESTful API endpoints
- Authentication & role-based access
- Status-based filtering
- Dashboard with shipment statistics
- Soft deletes support

## Author

Rajat Guru  
PHP / Laravel Developer
