# ART SPACE

A web platform developed as part of the Web Languages and Technologies course at FEUP.

The platform allows freelancers to advertise services, clients to hire professionals, and administrators to manage the system.

## Preview

<img width="1680" height="967" alt="index" src="https://github.com/user-attachments/assets/24684305-c00e-4203-902c-9ddb9a375a78" />

<img width="1680" height="967" alt="home" src="https://github.com/user-attachments/assets/0c4f4eec-8349-44e1-b816-fec8737e106a" />

<img width="1680" height="967" alt="freelancer" src="https://github.com/user-attachments/assets/85ce3b23-166f-4a64-a2aa-e99cbf079404" />

<img width="1680" height="967" alt="card" src="https://github.com/user-attachments/assets/ae7793b6-7f64-42a6-91a7-a780dff14d22" />

<img width="1680" height="967" alt="admin" src="https://github.com/user-attachments/assets/e3663860-c9c5-460b-b55e-d143a55e6dec" />

## Features

### Authentication
- User registration
- Secure login and logout
- Profile management
- Password update

### Freelancer
- Create and publish services
- Upload service images
- Manage active services
- Mark services as completed

### Client
- Browse available services
- Filter by category, price and rating
- Hire freelancers
- Simulated checkout
- Rate and review completed services

### Admin
- Manage users
- Promote users to administrators
- Create and manage service categories
- Moderate the platform

## Tech Stack

- PHP
- HTML5
- CSS3
- JavaScript
- SQLite

## Project Structure

```
.
├── css/
├── functions/
├── images/
├── javascript/
├── pages/
└── uploads/
```

## Installation

Clone the repository

```bash
git clone https://github.com/yourusername/project.git
```

Navigate to the project

```bash
cd project
```

Create the database

```bash
sqlite3 db.db < db.sql
```

Start the PHP server

```bash
php -S localhost:9000
```

Open:

```
http://localhost:9000
```

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | admin |
| User | teste@gmail.com | teste |
| User | exemplo@gmail.com | exemplo |

## Future Improvements

- Real payment integration
- Real-time messaging
- Service favorites
- Image optimization

Developed for the **Web Languages and Technologies** course at **FEUP**.
