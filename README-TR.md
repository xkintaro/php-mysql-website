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
     Okul projesi için PHP ve MySQL ile hazırlanmış bir oyun tanıtım sitesi.
  </p>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)

  <p>
    <a href="#info">Bilgilendirme</a> •
    <a href="#about">Hakkında</a> •
    <a href="#features">Özellikler</a> •
    <a href="#tech">Teknolojiler</a> •
    <a href="#setup">Kurulum</a> •
    <a href="#gallery">Galeri</a> •
    <a href="#license">Lisans</a>
  </p>

  <br />
  <br />
</div>

## <a id="info"></a> 📌 Bilgilendirme

Örnek verideki oyun adları, kapak görselleri ve açıklamalar ilgili geliştirici ve yayıncı firmalara aittir. Yalnızca bu okul projesinde örnek içerik olarak kullanılmıştır.

## <a id="about"></a> 📋 Hakkında

**MagaGame**, CRUD işlemleri, oturum yönetimi ve veritabanı işlemleri gibi temel web programlama konularını öğrenmek ve uygulamak için hazırladığım basit bir okul projesidir. Kullanıcıların kayıt olup oyunlara göz atabildiği, yöneticilerin ise içerikleri yönetebildiği bir oyun tanıtım sitesidir. Arayüz Türkçedir.

## <a id="features"></a> ✨ Özellikler

- **Kayıt ve giriş**: Kullanıcı adı ve şifreyle kayıt olun ve giriş yapın. Şifreler özetlenerek saklanır.
- **Profiller**: Kendi profilinizi ve diğer kullanıcıların profillerini görüntüleyin, kullanıcı adınızı, açıklamanızı ve profil fotoğrafınızı değiştirin.
- **Slider**: Ana sayfa, oyunları otomatik olarak değişen bir slider içinde gösterir.
- **Oyun sayfaları**: Oyun listesine göz atın ve bir oyunu açarak görselini, fiyatını, kategorisini ve açıklamasını görün.
- **İçerik yönetimi**: Yöneticiler görselli oyunlar ekleyebilir, bunları düzenleyebilir ve silebilir.
- **Kategori yönetimi**: Yöneticiler oyun kategorileri ekleyebilir, yeniden adlandırabilir ve silebilir.
- **Kullanıcı listesi**: Yöneticiler kayıtlı kullanıcıları ve rollerini görebilir.

## <a id="tech"></a> 🛠️ Teknolojiler

### Frontend

- `HTML`: sayfa yapısı
- `CSS`: stil
- `JavaScript`: slider ve gezinme çubuğu davranışı
- `Font Awesome`: simgeler

### Backend

- `PHP`: sunucu tarafı sayfalar ve yönetim panelleri
- `PDO`: veritabanı erişimi
- `MySQL`: oyunların, kategorilerin ve kullanıcıların depolanması

## <a id="setup"></a> 🚀 Kurulum

### Gereksinimler

- **XAMPP** veya PHP ve MySQL içeren başka bir yerel sunucu: [https://www.apachefriends.org/](https://www.apachefriends.org/)

### Adım Adım Kurulum

1. **Depoyu klonlayın**

   ```bash
   git clone https://github.com/xkintaro/php-mysql-website.git
   cd php-mysql-website
   ```

2. **Dosyaları sunucuya kopyalayın**

   `site/` klasöründeki dosyaları yerel sunucunuzun kök klasörüne taşıyın. XAMPP için bu klasör `htdocs` klasörüdür.

3. **Veritabanını oluşturun**

   - XAMPP kontrol panelinden **Apache** ve **MySQL** servislerini başlatın.
   - [http://localhost/phpmyadmin](http://localhost/phpmyadmin) adresini açın ve `magagamedatabase` adında yeni bir veritabanı oluşturun.
   - Veritabanını seçin, **İçe Aktar** sekmesini açın ve `magagamedatabase.sql` dosyasını içe aktarın.

4. **Bağlantı ayarlarını kontrol edin**

   Ortamınız farklıysa `site/db.php` dosyasındaki ayarları güncelleyin:

   ```php
   $host = 'localhost';
   $dbname = 'magagamedatabase';
   $username = 'root';
   $password = '';
   ```

   XAMPP'te MySQL root kullanıcısının varsayılan olarak şifresi yoktur.

Uygulamayı şu adreste açın: [http://localhost/](http://localhost/).

### Varsayılan Yönetici

- **Kullanıcı adı**: `admin`
- **Şifre**: `123`

## <a id="gallery"></a> 🖼️ Galeri

<img src="readme-assets/gallery/01.jpg" />

<img src="readme-assets/gallery/02.jpg" />

<img src="readme-assets/gallery/03.jpg" />

<img src="readme-assets/gallery/04.jpg" />

<img src="readme-assets/gallery/05.jpg" />

## <a id="license"></a> 📄 Lisans

Bu proje MIT Lisansı altında lisanslanmıştır. Detaylar için [LICENSE](LICENSE) dosyasına bakabilirsiniz.

#

<p align="center">
  <sub>❤️ Mustafa TAŞAL (kintaro)</sub>
</p>
