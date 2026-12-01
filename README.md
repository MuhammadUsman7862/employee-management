# Employee Management System

A small Employee Management System built with **core PHP (no framework)** and **MySQL**.
It has user registration and login, role-based access (Admin / Regular user), and full
CRUD for employees and departments, with search, filtering and pagination.

## Features

- Register and log in. Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Two roles: **Admin** and **Regular user** (see the table below).
- Employee CRUD, each employee belongs to a department.
- Department CRUD (a department that still has employees cannot be deleted).
- Employee search (name, email, job title), department filter, and pagination (10 per page).
- All database queries use **PDO prepared statements**.
- Server-side validation with clear error messages next to each field.
- Friendly error pages (403, 404, 405, 500). Real errors are written to `storage/logs/app.log`.
- Extra security: CSRF token on every form, output escaping (XSS), session ID regenerated on login.

## Roles and permissions

| Action                                   | Regular user | Admin |
|------------------------------------------|:------------:|:-----:|
| View dashboard, employees, departments   | Yes | Yes |
| Search / filter employees                | Yes | Yes |
| Edit an employee                         | Yes | Yes |
| **Create** an employee                   | No  | Yes |
| **Delete** an employee                   | No  | Yes |
| Create / edit / delete departments       | No  | Yes |
| Manage users (change roles)              | No  | Yes |

The **first account that registers becomes the Admin**. Everyone after that is a regular user.
An admin can promote other users from the **Users** page.

## Requirements

- PHP 8.1 or newer with the `pdo_mysql` extension (the `mbstring` extension is recommended)
- MySQL 5.7+ or MariaDB 10.3+
- Apache (XAMPP / WAMP / MAMP) **or** PHP's built-in web server

## Setup

1. **Get the code**
   ```bash
   git clone https://github.com/<your-username>/employee-management-system.git
   cd employee-management-system
   ```

2. **Create the database**
   ```bash
   mysql -u root -p < database/schema.sql
   # optional: 25 sample employees so you can try pagination
   mysql -u root -p < database/sample_data.sql
   ```
   (Or open phpMyAdmin and import the same files.)

3. **Add your database settings**
   ```bash
   cp config/config.example.php config/config.php
   ```
   Open `config/config.php` and set `user` and `pass` for your MySQL account.

4. **Run the app**

   *Option A: PHP built-in server*
   ```bash
   php -S localhost:8000 -t public
   ```
   Open <http://localhost:8000/index.php>

   *Option B: XAMPP / WAMP*
   Put the project folder in `htdocs` and open
   `http://localhost/employee-management-system/public/index.php`

5. **Register the first account.** It becomes the Admin.

## Project structure

```
public/            Only this folder should be web-accessible
  index.php          Front controller: routes, CSRF check, error handling
  css/style.css
app/
  core/              Database, Session, Auth, Validator, View, base Controller, helpers
  models/            User, Employee, Department  (all SQL lives here)
  controllers/       Auth, Dashboard, Employee, Department, User  (request logic)
  views/             HTML templates (display only)
config/              config.example.php (copy to config.php)
database/            schema.sql, sample_data.sql
storage/logs/        app.log (created when an error happens)
```

How the layers are separated:

- **Model**: talks to MySQL with prepared statements. No HTML, no `$_POST`.
- **Controller**: reads the request, checks permissions, validates input, calls models, picks a view.
- **View**: only displays data (everything is escaped with `e()`).
- **Core / Database**: shared tools such as the PDO connection and the validator.

## Database design

- `users` (id, username, email, password_hash, role `admin|user`, created_at)
- `departments` (id, name, description, created_at)
- `employees` (id, first_name, last_name, email, phone, job_title, salary, hire_date,
  `department_id` -> `departments.id`, created_at, updated_at)

The foreign key uses `ON DELETE RESTRICT`, so a department with employees cannot be removed.

## Validation rules (summary)

- **Register**: username 3-50 characters (letters, numbers, `. _ -`), valid unique email,
  password at least 8 characters with a letter and a number, matching confirmation.
- **Employee**: first/last name, valid unique email, optional phone, job title, salary
  (0 or more), hire date (valid, not in the future), existing department.
- **Department**: unique name (2-100 characters), description up to 255 characters.

## Notes for production

- Point the web server's document root at the `public/` folder.
- Set `'debug' => false` in `config/config.php` (it is false by default).
- Use HTTPS. The session cookie is marked `Secure` automatically when HTTPS is on.
