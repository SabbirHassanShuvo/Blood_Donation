# 🩸 Blood Donation Management System

> _“Every drop of blood is a drop of life.”_  
> A complete web-based Blood Donation Management System that connects donors and recipients with ease, built to save lives through technology.

---

## 📖 Overview

The **Blood Donation Management System** is a PHP-based web application designed to make blood donation simple, organized, and accessible.  
It helps hospitals, NGOs, and communities manage blood donors, requests, and users in a secure and efficient way.

This platform bridges the gap between **those who need blood** and **those who can donate**, ensuring help reaches faster when it matters most.

---

## 🚀 Key Features

✅ **User Authentication** — Register, Login, Logout, and Forgot Password system  
✅ **Donor Management** — Add, edit, and view donor profiles  
✅ **Search Donors** — Find available donors by blood group and location  
✅ **Admin Panel** — Manage users and monitor blood requests  
✅ **Donation History** — View how long ago a donor last donated  
✅ **Responsive Design** — Clean, simple UI with Bootstrap  
✅ **Secure Data Handling** — Protected credentials and validation checks

---

## 🧠 Tech Stack

| Layer        | Technology                     |
| ------------ | ------------------------------ |
| Backend      | PHP (Core)                     |
| Database     | MySQL / MariaDB                |
| Frontend     | HTML, CSS, Bootstrap           |
| Server       | Apache / XAMPP / WAMP          |
| Mail Service | Mailtrap (for Forgot Password) |

---

## ⚙️ Getting Started

Follow these steps to run the project locally.

### 🧩 Prerequisites

- PHP 7.4 or higher
- MySQL or MariaDB
- XAMPP / WAMP / Laragon
- Composer (optional if you use dependencies)

---

### 🛠 Installation Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/SabbirHassanShuvo/Blood_Donation.git
   cd Blood_Donation
   ```

Import the SQL file into your database:

```
mysql -u root -p
CREATE DATABASE blood_donation;
USE blood_donation;
SOURCE blood_donation.sql;
```

Update your database connection credentials in the PHP config file (usually in includes/db.php or similar).

Start your local server and visit:

http://localhost/Blood_Donation/

🗂 Project Structure

```
├── includes/
├── add_donator.php
├── add_user.php
├── dashboard.php
├── delete_user.php
├── index.php
├── update_user.php
├── reset_password.php
├── logout.php  .php
├── user.php
├── add_donator.php
├── edit_donor.php
├── donator.php
├── forgot_password.php
├── login.php
├── profile.php
├── dashboard.php
├── blood_donation.sql
└── assets/
```

📬 Contact

Developer: Sabbir Hassan Shuvo
GitHub: SabbirHassanShuvo

Email: sabbirhassanshuvo71@gmail.com

“Donate blood, save lives. Build systems that make it easier.” ❤️
