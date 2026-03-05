# 📋 SurveyPro – Online Survey System

A full-stack web application built with **PHP**, **MySQL**, **JavaScript**, and **Chart.js**.

---

## 📁 Project Structure

```
survey_system/
├── index.php              ← Login / Register page
├── surveys.php            ← User: browse & take surveys
├── take_survey.php        ← User: fill out a survey
├── results.php            ← View survey results with charts
├── logout.php
├── database.sql           ← ⬅ Run this first!
├── includes/
│   ├── db.php             ← Database config & helpers
│   ├── header.php         ← Shared navbar + CSS
│   └── footer.php
└── admin/
    ├── dashboard.php      ← Admin: stats & overview
    ├── surveys.php        ← Admin: list/manage surveys
    ├── create_survey.php  ← Admin: build new survey
    ├── edit_survey.php    ← Admin: edit survey info
    └── users.php          ← Admin: manage users
```

---

## ⚙️ Setup Instructions (XAMPP)

### Step 1 – Copy Project Files
Place the `survey_system` folder in:
```
C:/xampp/htdocs/survey_system
```

### Step 2 – Start XAMPP
Start **Apache** and **MySQL** in the XAMPP Control Panel.

### Step 3 – Import Database
1. Open **phpMyAdmin** → http://localhost/phpmyadmin
2. Click **New** → create database named `survey_system`
3. Click **Import** → choose `database.sql` → click **Go**

### Step 4 – Configure DB (if needed)
Edit `includes/db.php`:
```php
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password (blank for XAMPP default)
```

### Step 5 – Open in Browser
```
http://localhost/survey_system/
```

---

## 🔐 Default Login Credentials

| Role  | Email               | Password |
|-------|---------------------|----------|
| Admin | admin@survey.com    | password |

> ⚠️ Change the admin password after first login!

---

## ✨ Features

### User Side
- Register & login with hashed passwords
- Browse active surveys
- Take surveys with real-time progress bar
- Form validation (client + server side)
- View results with interactive charts after submission

### Admin Panel
- Dashboard with stats (surveys, responses, users)
- Response trend chart (last 6 months)
- Create surveys with dynamic question builder
  - Question types: Text, Radio, Checkbox, Dropdown, Star Rating
  - Mark questions as required
  - Add/remove options dynamically
- Edit survey title/description/status
- Pause/activate or delete surveys
- Manage users (promote to admin, delete)

---

## 🛠 Tech Stack

| Layer     | Technology            |
|-----------|-----------------------|
| Frontend  | HTML5, CSS3, Vanilla JS |
| Backend   | PHP 8+                |
| Database  | MySQL (via MySQLi)    |
| Charts    | Chart.js (CDN)        |
| Server    | Apache (XAMPP/WAMP)   |
| Fonts     | Google Fonts (DM Sans, DM Serif Display) |

---

## 📦 No external dependencies to install
Everything runs on XAMPP out of the box.
