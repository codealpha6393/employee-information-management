# Employee Information System (EIS)

Employee Information System (EIS), a web-based Human Resource Management Solution, is a college major project developed to manage employee records, users, departments, designations, attendance, leave, schedules, salary, and payroll in one centralized application.

This project is prepared as a 2026 BCA Student College Major Project.

## Project Details

- **Project Name:** Employee Information System (EIS)
- **Description:** A web-based Human Resource Management Solution
- **Project Type:** College Major Project
- **Academic Year:** 2026
- **Course:** BCA
- **Contributor:** Vivek Jaiswal

## Table of Contents

- [Introduction](#introduction)
- [User Interface](#user-interface)
- [Technologies Used](#technologies-used)
- [Usage](#usage)
- [Features](#features)
- [Getting Started](#getting-started)
- [AdminKit Admin Panel](#adminkit-admin-panel)
- [Contributor](#contributor)
- [License](#license)

## Introduction

Employee Information System (EIS), a web-based Human Resource Management Solution, is designed to streamline and simplify employee information management for an organization. It provides an organized way to handle employee profiles, user roles, departments, schedules, attendance tracking, leave records, salary details, and payroll generation.

## User Interface

![Welcome](public/img/screenshots/Welcome.jpeg "Welcome Page")

![Login](public/img/screenshots/Login.jpeg "Login Page")

![Dashboard](public/img/screenshots/Dashboard.jpeg "Dashboard Page")

![Users](public/img/screenshots/Users.jpeg "Manage Users Page")

![New User](public/img/screenshots/New_User.jpeg "Add New User Page")

![Employees](public/img/screenshots/Employees.jpeg "Manage Employees Page")

![New Employee](public/img/screenshots/New_Employee.jpeg "Add New Employee Page")

![Schedule](public/img/screenshots/Schedule.jpeg "Working Schedule Page")

![Daily Attendance](public/img/screenshots/Daily_Attendance.jpeg "Daily Attendance Page")

![AttendanceReport](public/img/screenshots/Attendance_Report.jpeg "Attendance Report Page")

![Payroll](public/img/screenshots/Payroll.jpeg "Monthly Payroll Page")

## Technologies Used

The following technologies have been used in the development of Employee Information System (EIS), a web-based Human Resource Management Solution:

- **[Laravel](https://laravel.com/):** PHP web application framework.
- **[Laravel Blade](https://laravel.com/):** Laravel templating engine for rendering views.
- **MySQL:** Database management system used to store application data.
- **[Bootstrap](https://getbootstrap.com/):** CSS framework for responsive UI components.
- **[FontAwesome](https://fontawesome.com/):** Icon library for web interfaces.
- **Vite:** Frontend build tool used by the Laravel application.

## Usage

1. Log in to access the admin dashboard.
2. Add employees and provide necessary details.
3. Manage departments, designations, schedules, attendance, leave, salary, and payroll.
4. Use role-based access to control administrative sections.

## Features

### 1. User Authentication

Securely manage user access with role-based permissions for administrators, HR users, payroll users, and employees.

### 2. Dashboard

The dashboard provides a quick overview of important employee and system information.

### 3. Employee Profiles

Maintain employee records including personal information, contact details, department, designation, schedule, and employment status.

### 4. Leave and Attendance

Manage employee attendance and leave records for accurate tracking and reporting.

### 5. Department and Designation Management

Create and manage departments and designations used across employee records.

### 6. Schedule Management

Define and manage working schedules for employees.

### 7. Payroll Management

Generate payroll reports based on salary and attendance information.

### 8. Reports

Generate attendance and payroll reports for administrative decision-making.

## Getting Started

Follow these instructions to run the Employee Information System (EIS) project locally for development and testing.

### Prerequisites

Before you proceed, ensure you have the following software installed:

- PHP 8.1 or higher
- Composer
- MySQL
- Node.js and npm

### Installation

1. Clone or download the project to your local machine.

2. Navigate to the project directory:

```bash
cd employee-management-system-main
```

3. Install the required PHP dependencies using Composer:

```bash
composer install
```

4. Install Node.js dependencies:

```bash
npm install
```

5. Build frontend assets:

```bash
npm run build
```

6. Create the environment file:

```bash
cp .env.example .env
```

7. Update the `.env` file with your database credentials.

8. Generate a unique application key:

```bash
php artisan key:generate
```

9. Run database migrations and seed initial data:

```bash
php artisan migrate --seed
```

10. Start the development server:

```bash
php artisan serve
```

Employee Information System (EIS) should now be available at `http://localhost:8000`.

## AdminKit Admin Panel

This project uses the AdminKit admin panel template to provide dashboard layouts, responsive UI components, and administrative interface structure.

AdminKit is available at **[AdminKit](https://adminkit.io/)**.

## Contributor

### Vivek Jaiswal

- Role: Sole Contributor
- Course: BCA Student
- Project: 2026 College Major Project
- Contribution: Employee Information System (EIS), a web-based Human Resource Management Solution

## License

This project includes Laravel and third-party open-source dependencies. Review the included `LICENSE`, `composer.json`, and package files before redistribution.
