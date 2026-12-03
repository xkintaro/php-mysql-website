<a href="README.md">
  <img src="https://img.shields.io/badge/Language-English-blue?style=flat-square&logo=google-translate&logoColor=white" alt="English">
</a>
<a href="README-TR.md">
  <img src="https://img.shields.io/badge/Language-Türkçe-red?style=flat-square&logo=google-translate&logoColor=white" alt="Türkçe">
</a>

  <br />
  <br />

<div align="center">
  <img src="readme-assets/readme-logo.png" width="120" height="120" />
  <br />
  <br />

  <p>
     A game promotion website built with PHP and MySQL for a school project.
  </p>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)

  <p>
    <a href="#info">Info</a> •
    <a href="#about">About</a> •
    <a href="#features">Features</a> •
    <a href="#tech">Tech</a> •
    <a href="#setup">Setup</a> •
    <a href="#gallery">Gallery</a> •
    <a href="#license">License</a>
  </p>

  <br />
  <br />
</div>

## <a id="info"></a> 📌 Info

The game names, cover images and descriptions in the sample data belong to their respective developers and publishers. They are used only as sample content for this school project.

## <a id="about"></a> 📋 About

**MagaGame** is a simple school project I built to learn and practice basic web programming concepts such as CRUD operations, session management and database operations. It is a game promotion website where users can register and browse games, while admins can manage the content. The interface is in Turkish.

## <a id="features"></a> ✨ Features

- **Registration and login**: Sign up and log in with a username and password. Passwords are stored as hashes.
- **Profiles**: View your own profile and other users' profiles, and change your username, description and profile photo.
- **Slider**: The home page shows the games in a slider that changes automatically.
- **Game pages**: Browse the game list and open a game to see its image, price, category and description.
- **Content management**: Admins can add games with images, edit them and delete them.
- **Category management**: Admins can add, rename and delete game categories.
- **User list**: Admins can see the registered users and their roles.

## <a id="tech"></a> 🛠️ Tech

### Frontend

- `HTML`: page structure
- `CSS`: styling
- `JavaScript`: slider and navigation bar behavior
- `Font Awesome`: icons

### Backend

- `PHP`: server side pages and admin panels
- `PDO`: database access
- `MySQL`: storage for games, categories and users

## <a id="setup"></a> 🚀 Setup

### Requirements

- **XAMPP** or another local server with PHP and MySQL: [https://www.apachefriends.org/](https://www.apachefriends.org/)

### Step-by-Step Installation

1. **Clone the repository**

   ```bash
   git clone https://github.com/xkintaro/php-mysql-website.git
   cd php-mysql-website
   ```

2. **Copy the files to the server**

   Move the files inside the `site/` folder to your local server's root folder. For XAMPP this is the `htdocs` folder.

3. **Create the database**

   - Start **Apache** and **MySQL** from the XAMPP control panel.
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin) and create a new database named `magagamedatabase`.
   - Select the database, open the **Import** tab and import the `magagamedatabase.sql` file.

4. **Check the connection settings**

   Update the settings in `site/db.php` if your environment is different:

   ```php
   $host = 'localhost';
   $dbname = 'magagamedatabase';
   $username = 'root';
   $password = '';
   ```

   The MySQL root user has no password in XAMPP by default.

Open the app at [http://localhost/](http://localhost/).

### Default Admin

- **Username**: `admin`
- **Password**: `123`

## <a id="gallery"></a> 🖼️ Gallery

<img src="readme-assets/gallery/01.jpg" />

<img src="readme-assets/gallery/02.jpg" />

<img src="readme-assets/gallery/03.jpg" />

<img src="readme-assets/gallery/04.jpg" />

<img src="readme-assets/gallery/05.jpg" />

## <a id="license"></a> 📄 License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.

#

<p align="center">
  <sub>❤️ Mustafa TAŞAL (kintaro)</sub>
</p>
