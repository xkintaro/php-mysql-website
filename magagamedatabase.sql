-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 29 May 2025, 06:28:35
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `magagamedatabase`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `categories`
--

INSERT INTO `categories` (`id`, `category`) VALUES
(19, 'Aksiyon'),
(20, 'Macera'),
(21, 'RPG'),
(22, 'FPS'),
(23, 'Battle Royale'),
(24, 'Strateji'),
(25, 'Simülasyon'),
(26, 'Spor'),
(27, 'Yarış'),
(28, 'Korku'),
(29, 'Platform'),
(30, 'Bulmaca'),
(31, 'Sandbox'),
(32, 'MMORPG'),
(33, 'Hayatta Kalma'),
(34, 'Moba');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contents`
--

CREATE TABLE `contents` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `image` varchar(250) NOT NULL,
  `description` varchar(2500) NOT NULL,
  `note` varchar(2500) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `contents`
--

INSERT INTO `contents` (`id`, `name`, `price`, `date`, `image`, `description`, `note`, `user_id`, `category_id`) VALUES
(14, 'Dark Souls 3', '1200', '2025-05-29 07:02:33', '20260304125803738.jpg', 'Ateşler sönüp dünya yıkıma uğrarken daha büyük düşmanlarla ve ortamlarla dolu bir evrene git. Oyuncular, daha hızlı bir oyun ve daha yoğun bir savaş deneyimiyle destansı bir atmosfere girecek. Hem eski hayranlar hem de yeni oyuncular, sürükleyici bir oyuna ve grafiklere boğulacak. Artık sadece amberler var... Kendini bir kere daha hazırla ve Karanlığı Kucakla!', '', 4, 20),
(15, 'Counter-Strike 2 ', '0', '2025-05-29 07:03:54', '20260304125850535.jpg', 'Counter-Strike, 20 yıldan fazladır dünyanın her yerinden milyonlarca oyuncunun geri bildirimiyle şekillenen üstün rekabetçi oyun deneyimi sundu. Ve şimdi CS tarihinde yeni bir dönem başlıyor. Karşınızda Counter-Strike 2.  CS:GO\'ya gelen ücretsiz bir yükseltme olan Counter-Strike 2, Counter-Strike\'ın tarihindeki en büyük teknik ilerlemeyi temsil ediyor. Source 2 oyun motoru kullanılarak geliştirilen Counter-Strike 2; gerçekçi fizik tabanlı görsel işleme, son teknoloji ağ iletişimi ve güncellenmiş topluluk atölyesi araçlarını içeriyor.', 'Geliştiriciler içeriği şu şekilde tarif ediyorlar:  Yüksek derecede şiddet ve kan öğeleri içerir.  Sistem Gereksinimleri', 4, 22),
(16, 'R.E.P.O', '200', '2025-05-29 07:05:05', '20260304125839064.jpg', 'R.E.P.O., fizik, yakınlık sesli sohbeti ve korkutucu canavarlar içeren çevrimiçi bir kooperatif korku oyunudur. Siz ve en fazla 5 arkadaşınız, fizik tabanlı kapma aracınızı kullanarak değerli nesneleri çıkarmak için korkunç ortamlara girebilirsiniz.', 'Beta', 4, 28),
(17, 'Grand Theft Auto V', '1400', '2025-05-29 07:06:58', '20260304125850158.jpg', 'Genç bir sokak serserisi, emekli bir banka soyguncusu ve korkunç bir psikopat, suç dünyasının, ABD hükümetinin ve eğlence sektörünün en korkutucu ve çılgın unsurlarıyla iç içe olduklarında, kimseye güvenemeyecekleri acımasız bir şehirde hayatta kalmak için bir dizi tehlikeli soygunu gerçekleştirmeleri gerekir; birbirlerine ise hiç güvenmezler.', 'Bu oyun her yaşa uygun olmayan veya iş yerinde görüntülenmesi uygun olmayan içerikler içerebilir: Kan ve Şiddet, Yoğun Şiddet, Çıplaklık, Kaba Dil, Ağır Cinsel İçerik, Uyuşturucu ve Alkol Kullanımı ve Kullanıcı Etkileşimleri ve Oyun İçi Satın Alımlar içerir.', 4, 19),
(18, 'Red Dead Redemption 2', '600', '2025-05-29 07:08:08', '20260304125850222.jpg', 'Artur Morgan ve Van der Linde çetesi kaçıyor. Federal ajanlar ve ülkenin en iyi ödül avcılarının amansız takibi altında çete üyeleri hayatta kalabilmek için soyguna, yağmaya ve dövüşmeye devam ederek Amerika\'nın kalbindeki çetin toprakları geçmek zorunda. Bu süreçte iç çatışmaları da iyice derinleşen çete artık dağılmanın eşiğine gelirken Artur da zor bir seçimle karşı karşıya: onu yetiştiren çeteye sadık mı kalacak yoksa kendi ideallerinin peşinden mi gidecek?', 'Bu oyunda her yaşa uygun olmayan veya iş yerinde görüntülenmesi sakıncalı olabilecek içerikler yer alabilir: Genel Yetişkin İçerik', 4, 21),
(19, 'LEAGUE OF LEGENDS', '0', '2025-05-29 07:10:00', '20260304125850455.jpg', 'League of Legends, beş güçlü şampiyondan oluşan iki takımın birbirlerinin üslerini yok etmeye çalıştığı takım çalışmasına yönelik bir strateji oyunudur. 140\'dan fazla şampiyonun arasından seçimini yaparak zafere giden yolda destansı oyunlar yap, rakibini katlet ve kuleleri yık.', '', 4, 34),
(20, 'Cyberpunk 2077', '1600', '2025-05-29 07:11:09', '20260304125850327.jpg', 'Cyberpunk 2077, hayatta kalabilmek için ölüm kalım mücadelesi veren bir siberhaydut paralı asker olarak oynadığın, Night City kümekentinde geçen bir açık dünya aksiyon macera RPG\'sidir. İyileştirmeler ve yepyeni ücretsiz ek içerikler ile görevlere çıktıkça şöhret kazanıp yeni geliştirmeler açarak karakterini ve oynanış stilini özelleştir. Kurduğun ilişkiler ve aldığın kararlar hikâyeyi ve içinde bulunduğun dünyayı şekillendirecek. Burası, efsanelerin yazıldığı yer. Peki seninki nasıl olacak?', 'Cyberpunk 2077 küfür, yoğun şiddet, kan ve vahşetin yanı sıra çıplaklık ve cinsel içerikler içeriyor.', 4, 19),
(21, 'PUBG: BATTLEGROUNDS', '0', '2025-05-29 07:11:39', '20260304125850388.jpg', 'Mücadele hırsını körükleyecek, sürekli artan ve değişen harita seçeneklerini keşfet. Daha güvenli dış bölgelere atlayıp yeterli ganimet bulamama riskini mi göze alacaksın yoksa doğrudan savaşın göbeğine mi dalacaksın? Her inişte farklı bir maceraya atıl. Bulduklarınla elinden geleni yapmak sana kalmış. ', 'Bu oyunda her yaşa uygun olmayan veya iş yerinde görüntülenmesi sakıncalı olabilecek içerikler yer alabilir: Sıkça Şiddet veya Kan, Genel Yetişkin İçerik', 4, 23);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(14) NOT NULL,
  `password` varchar(250) NOT NULL,
  `auth` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `description` varchar(2500) NOT NULL,
  `image` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `auth`, `date`, `description`, `image`) VALUES
(4, 'admin', '$2y$10$lqHqvVAYXL2OfsUrQkdV5.UhUT/q//GyCX/fSaOI76I.RTc8ZvIdK', 'admin', '2025-05-29 05:58:25', 'Bu kullanıcı henüz bir açıklama eklemedi.', 'default.jpg'),
(5, 'test', '$2y$10$r8qrCM3ThdGmRbtsQ9Qi9urIPV0pXLPXHMCSyRLGnXwSSDPWtDbFu', 'user', '2025-05-29 06:17:20', 'Bu kullanıcı henüz bir açıklama eklemedi.', 'profile_6837dffed9366.jpg');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Tablo için AUTO_INCREMENT değeri `contents`
--
ALTER TABLE `contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
