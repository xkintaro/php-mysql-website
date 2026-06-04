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
    Okul projesi için oyun tanıtım sitesi
  </p>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)

  <p>
    <a href="#features">Özellikler</a> •
    <a href="#tech">Teknolojiler</a> •
    <a href="#installation">Kurulum</a> •
    <a href="#license">Lisans</a> •
    <a href="#gallery">Galeri</a>
  </p>

  <br />
  <br />
</div>

## 📋 Hakkında

**MagaGame**, temel web programlama konseptlerini (CRUD, Session yönetimi, veritabanı işlemleri) öğrenmek ve uygulamak amacıyla geliştirilmiş basit düzeyde bir okul projesidir. 

Proje, temel bir oyun tanıtım sitesi şablonuna sahiptir. Standart kullanıcılar siteye kayıt olup oyunlara bakabilirken, admin yetkisine sahip kullanıcılar içerik ekleyip çıkarabilir.

## ✨ Özellikler <a id="features"></a>

Proje genel olarak temel CRUD (Create, Read, Update, Delete) işlemleri etrafında şekillenmiştir:

### 👤 Kullanıcı İşlemleri

- **Kayıt Olma**: Kullanıcı adı ve şifre ile siteye kayıt olma
- **Giriş Yapma**: Kullanıcı adı ve şifre ile oturum açma
- **Profil Görüntüleme**: Kendi profilini ve diğer kullanıcıların profilini görüntüleme

### 🛡️ Yönetim Paneli

*   **İçerik Yönetimi:** Sisteme resimli oyun ekleme, fiyat/açıklama güncelleme ve silme (`admin-contents.php`).
*   **Kategori Yönetimi:** Oyunlar için yeni tür/kategori ekleme ve silme (`admin-categories.php`).
*   **Kullanıcı Listesi:** Sistemdeki kullanıcıları ve yetkilerini (admin/user) görme (`admin-users.php`).

## <a id="tech"></a>🛠️ Teknolojiler

- **PHP**: Backend programlama dili
- **MySQL**: İlişkisel veritabanı yönetim sistemi
- **HTML5**: Sayfa yapısı ve semantik işaretleme
- **CSS3**: Stil ve görsel tasarım
- **JavaScript**: İstemci taraflı etkileşimler

## 🚀 Kurulum <a id="installation"></a>

### Gereksinimler

- **XAMPP**: [XAMPP](https://www.apachefriends.org/)
- **MySQL**: XAMPP ile birlikte gelir

### Adım Adım Kurulum

1. **Depoyu Klonlayın**

```bash
git clone https://github.com/xkintaro/php-mysql-website.git
```

2. **Dosyaları Sunucuya Atın**

Deponun içerisindeki `site/` klasöründeki dosyaları, yerel sunucunuzun kök dizinine atın. (XAMPP için `htdocs`, WAMP için `www` klasörü içine)

3. **Veritabanını Oluşturun**

- **XAMPP**'ı başlatın ve **Apache** ile **MySQL** servislerini çalıştırın.
- Tarayıcınızda `http://localhost/phpmyadmin` adresine gidin.
- Sol panelden **"Yeni"** butonuna tıklayarak `magagamedatabase` adında yeni bir veritabanı oluşturun.
- Oluşturduğunuz veritabanını seçin ve **import** sekmesine tıklayın.
- Projede bulunan `magagamedatabase.sql` dosyasını içeri aktarın.

4. **Bağlantı Ayarlarını Yapılandırın**

`site/db.php` dosyasındaki bağlantı veritabanı bağlantısını kendi ortamınıza göre düzenleyin:

```
$host = 'localhost';
$dbname = 'magagamedatabase';
$username = 'root';
$password = '';
```

> Varsayılan olarak XAMPP'ın MySQL root kullanıcısının şifresi boştur. Eğer şifre belirlediyseniz `Password=` alanını güncelleyin.

5. **Uygulamaya Erişin**

Websitesi otomatik olarak `http://localhost/` adresinde görünecektir.

### Varsayılan Admin

- Kullanıcı adı: `admin` | Şifre: `123`

## 📄 Lisans <a id="license"></a>

Bu proje MIT Lisansı ile lisanslanmıştır. Detaylar için [LICENSE](LICENSE) dosyasını inceleyebilirsiniz.

## 🖼️ Galeri <a id="gallery"></a>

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