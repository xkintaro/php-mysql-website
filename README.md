<a href="README.md">
  <img src="https://img.shields.io/badge/Language-English-blue?style=flat-square&logo=google-translate&logoColor=white" alt="English">
</a>
<a href="README-TR.md">
  <img src="https://img.shields.io/badge/Dil-Türkçe-red?style=flat-square&logo=google-translate&logoColor=white" alt="Türkçe">
</a>

  <br />
  <br />

<div align="center">
  <img src="md/logo.png" width="120" height="120" />
  <br />
  <br />

  <p>
    Game promotion website for a school project
  </p>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)

  <p>
    <a href="#features">Features</a> •
    <a href="#tech">Technologies</a> •
    <a href="#installation">Installation</a> •
    <a href="#license">License</a> •
    <a href="#gallery">Gallery</a>
  </p>

  <br />
  <br />
</div>

## 📋 About

**MagaGame** is a simple school project developed to learn and implement basic web programming concepts (CRUD, Session management, database operations).

The project features a basic game promotion website template. Regular users can register and browse games, while users with admin privileges can add and remove content.

## ✨ Features <a id="features"></a>

The project is generally shaped around basic CRUD (Create, Read, Update, Delete) operations:

### 👤 User Operations

- **Registration**: Register to the site with a username and password
- **Login**: Log in with a username and password
- **Profile View**: View own profile and other users' profiles

### 🛡️ Admin Panel

*   **Content Management:** Adding games with images, updating prices/descriptions, and deleting them (`admin-contents.php`).
*   **Category Management:** Adding and deleting new genres/categories for games (`admin-categories.php`).
*   **User List:** Viewing users in the system and their roles (admin/user) (`admin-users.php`).

## <a id="tech"></a>🛠️ Technologies

- **PHP**: Backend programming language
- **MySQL**: Relational database management system
- **HTML5**: Page structure and semantic markup
- **CSS3**: Styling and visual design
- **JavaScript**: Client-side interactions

## 🚀 Installation <a id="installation"></a>

### Prerequisites

- **XAMPP**: [XAMPP](https://www.apachefriends.org/)
- **MySQL**: Comes bundled with XAMPP

### Step-by-Step Installation

1. **Clone the Repository**

```bash
git clone https://github.com/xkintaro/php-mysql-website.git
```

2. **Deploy Files to the Server**

Move the files inside the `site/` directory of the repository to your local server's root directory. (For XAMPP, inside the `htdocs` folder; for WAMP, inside the `www` folder)

3. **Create the Database**

- Start **XAMPP** and run the **Apache** and **MySQL** services.
- Go to `http://localhost/phpmyadmin` in your browser.
- Click the **"New"** button in the left panel to create a new database named `magagamedatabase`.
- Select the database you created and click on the **Import** tab.
- Import the `magagamedatabase.sql` file located in the project.

4. **Configure Connection Settings**

Edit the database connection settings in the `site/db.php` file to match your environment:

```
$host = 'localhost';
$dbname = 'magagamedatabase';
$username = 'root';
$password = '';
```

> By default, the password for the MySQL root user in XAMPP is empty. If you have set a password, update the variables accordingly.

5. **Access the Application**

The website will be accessible at `http://localhost/`.

### Default Admin

- Username: `admin` | Password: `123`

## 📄 License <a id="license"></a>

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.

## 🖼️ Gallery <a id="gallery"></a>

<img src="md/20260316184519600.jpg" width="100%" />

##

<img src="md/20260316184520148.jpg" width="100%" />

##

<img src="md/20260316184520404.jpg" width="100%" />

##

<img src="md/20260316184520292.jpg" width="100%" />

##

<img src="md/20260316184520527.jpg" width="auto" />

#

<p align="center">
  <sub>❤️ Developed by "Mustafa TAŞAL" (kintaro)</sub>
</p>