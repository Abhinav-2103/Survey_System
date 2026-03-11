# 📊 Survey System

![PHP](https://img.shields.io/badge/PHP-Backend-blue?logo=php)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange?logo=mysql)
![Status](https://img.shields.io/badge/Project-Active-green)

A **web-based survey management system** built using **PHP and MySQL**.  
The system allows administrators to create surveys and users to participate in them.  
Survey responses are stored in the database and results can be viewed easily.

---

# 📌 Project Overview

This project demonstrates a **basic survey platform** where:

- Admin can create and manage surveys
- Users can take surveys
- Responses are stored in a database
- Survey results can be viewed and analyzed

It is useful for **feedback collection, research surveys, and opinion polling**.

---

# 🚀 Features

✅ Admin panel for managing surveys  
✅ Users can participate in surveys  
✅ Store responses in MySQL database  
✅ Display survey results  
✅ Login and logout system  

---

# 🗂 Project Structure


survey_system/
│
├── admin/ # Admin dashboard files
├── includes/ # Database connection and helper files
│
├── index.php # Homepage / login page
├── surveys.php # List of surveys
├── take_survey.php # Survey participation page
├── results.php # Display survey results
├── logout.php # Logout functionality
│
├── database.sql # Database schema
└── README.md


---

# 🛠 Technologies Used

- **PHP**
- **MySQL**
- **HTML**
- **CSS**
- **JavaScript**

---

# ⚙️ Installation

### 1 Clone the repository

```bash
git clone https://github.com/Abhinav-2103/Survey_System.git
2 Move project to XAMPP / WAMP

Place the folder inside:

htdocs/

Example:

xampp/htdocs/survey_system
3 Import Database

Open phpMyAdmin

Create a new database

Import the file:

database.sql
4 Run the Project

Open browser and go to:

http://localhost/survey_system
📊 How It Works

1️⃣ Admin creates a survey
2️⃣ Users open the survey page
3️⃣ Users submit responses
4️⃣ Responses are stored in MySQL
5️⃣ Results can be viewed in the results page

📈 Future Improvements

Add authentication system for users

Improve UI design

Add charts for survey results

Allow multiple question types

Add survey analytics dashboard

👨‍💻 Author

Abhinav Thakur
