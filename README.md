    # DevLog — Game Development Devlog & Project Tracker

    A full-stack PHP/MySQL web application for tracking and sharing game development progress. Built as a portfolio project to demonstrate real-world web development skills.

    ## Features

    - Public devlog feed with entry cards and screenshot support
    - Per-project pages showing all devlog entries for that game
    - Session-based admin authentication with hashed passwords
    - Full admin CRUD for projects and entries
    - Image upload for entry screenshots
    - SQL injection protection via prepared statements
    - Responsive Bootstrap 5 UI

    ## Tech Stack

    - PHP 8
    - MySQL / MariaDB
    - Bootstrap 5
    - XAMPP (local development)

    ## Local Setup

    1. Clone the repo into your XAMPP `htdocs` folder
    2. Import the database schema from `database.sql` (see below)
    3. Copy `includes/db.example.php` to `includes/db.php` and fill in your credentials
    4. Start Apache and MySQL in XAMPP
    5. Visit `localhost/devlog`

    ## Database Setup

    Create a MySQL database and run the following tables:

    ```sql
    CREATE TABLE projects (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        engine VARCHAR(50),
        description TEXT
    );

    CREATE TABLE entries (
        id INT PRIMARY KEY AUTO_INCREMENT,
        project_id INT,
        title VARCHAR(255),
        content TEXT,
        image_path VARCHAR(255),
        created_at DATE
    );

    CREATE TABLE admins (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50),
        password VARCHAR(255)
    );
    ```

    To create an admin account, run `hash_test.php` locally to generate a hashed password, then insert it manually via phpMyAdmin.

   ## Project Structure

```
devlog/
  index.php           — public entry feed
  projects.php        — all projects list
  project.php         — single project view
  login.php           — admin login
  logout.php          — destroys session
  admin/
    dashboard.php     — admin entry list
    add_entry.php     — add new entry
    edit_entry.php    — edit existing entry
    add_project.php   — add new project
    delete.php        — delete entry
  includes/
    db.php            — database connection (not tracked)
    db.example.php    — connection template
    auth_check.php    — session guard
    header.php        — shared header
    footer.php        — shared footer
  assets/
    img/              — uploaded screenshots
```

    ## Author

    Algen Rome Gano — self-taught developer based in the Philippines, building mobile apps and games with Flutter/Flame, Godot, and Unity.