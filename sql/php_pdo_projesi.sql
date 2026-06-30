-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 06 Oca 2019, 14:46:33
-- Sunucu sürümü: 10.1.31-MariaDB
-- PHP Sürümü: 5.6.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `php_pdo_projesi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE `kategoriler` (
  `id` int(11) NOT NULL,
  `kategoriadi` varchar(128) NOT NULL,
  `aciklama` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `kategoriler`
--

INSERT INTO `kategoriler` (`id`, `kategoriadi`, `aciklama`) VALUES
(1, 'Elektronik', 'Bilgisayar, televizyon, cep telefonu'),
(2, 'Spor', 'Spor giyim, egzersiz aletleri'),
(3, 'Mutfak gereçleri', 'Bıçak, kaşık, tencere, tava'),
(4, 'Oyuncak', 'Bebek, çocuk ve yetişkin oyuncaklarımız'),
(5, 'Genel', 'Genel kullanım');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `kadi` varchar(20) COLLATE utf8_turkish_ci NOT NULL,
  `sifre` varchar(20) COLLATE utf8_turkish_ci NOT NULL,
  `onay` tinyint(1) NOT NULL,
  `adsoyad` varchar(30) COLLATE utf8_turkish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `kadi`, `sifre`, `onay`, `adsoyad`) VALUES
(1, 'murat', 'abc', 1, 'Murat Sarıöz'),
(2, 'mercin', '1234', 0, 'Mercin Karakaş');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `urunler`
--

CREATE TABLE `urunler` (
  `id` int(11) NOT NULL,
  `urunadi` varchar(128) NOT NULL,
  `aciklama` text NOT NULL,
  `fiyat` double NOT NULL,
  `giris_tarihi` datetime NOT NULL,
  `dzltm_tarihi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `resim` varchar(128) DEFAULT NULL,
  `kategori_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `urunler`
--

INSERT INTO `urunler` (`id`, `urunadi`, `aciklama`, `fiyat`, `giris_tarihi`, `dzltm_tarihi`, `resim`, `kategori_id`) VALUES
(1, 'Basketbol topu', 'En iyilerin kullandığı top markası.', 49, '2018-08-02 12:04:03', '2018-12-07 18:25:57', 'basketbol.jpg', 2),
(3, 'Saç bandı', 'Atletlerin vazgeçilmezi.', 1.99, '2018-08-02 12:14:29', '2018-12-07 18:24:32', 'band.jpg', 2),
(4, 'Gözlük', 'Güneş ışınlarından korunmak için.', 6, '2018-08-02 12:15:04', '2018-12-07 18:16:28', 'gozluk.jpg', 5),
(5, 'Çöp kovası', 'Etrafı temiz tutmanız için.', 3.95, '2018-08-02 12:16:08', '2018-12-07 18:20:14', 'cop.jpg', 3),
(6, 'Mouse', 'Bilgisayar kullanmayı sevenler için.', 11.35, '2018-08-02 12:17:58', '2018-12-07 18:12:48', 'mouse.jpg', 1),
(7, 'Kulaklık', 'Müzik sevenler için', 7, '2018-08-02 12:18:21', '2018-12-07 18:13:48', 'kulaklik.jpg', 1),
(8, 'Yastık', 'İyi bir uyku için.', 25.5, '2018-08-02 12:18:56', '2018-12-07 18:10:54', 'yastik.jpg', 5),
(11, 'Masa saati', 'Analog masa saati', 99, '2018-11-30 10:24:14', '2018-11-30 09:24:14', '5c0101beb9cc7-p5.jpg', 1),
(12, 'Kol saati', 'Erkek kol saati', 249, '2018-11-30 10:25:20', '2018-11-30 09:25:20', '5c01020046124-p3.jpg', 1),
(13, 'Sırt çantası', 'Spor çantası', 199, '2018-11-30 10:26:15', '2018-11-30 09:26:15', '5c010237a24cd-p10.jpg', 2),
(14, 'Vazo', 'Küre şekilli vazo', 66, '2018-11-30 10:26:45', '2018-11-30 09:26:45', '5c0102552510e-p9.jpg', 5),
(15, 'Bayan çantası', 'Siyah omuz çantası', 349, '2018-11-30 10:27:52', '2018-11-30 09:27:52', '5c01029846f20-p2.jpg', 5),
(16, 'Avize', 'Ahşap avize', 35, '2018-11-30 10:29:25', '2018-11-30 09:29:25', '5c0102f59f7b9-p7.jpg', 3),
(17, 'Sandalye', 'Şık metal ayaklı sandalye', 179.99, '2018-11-30 10:30:24', '2018-11-30 09:30:24', '5c0103307ca61-p6.jpg', 3),
(18, 'Frizbi', 'Saat desenli frizbi', 9.99, '2018-11-30 10:33:29', '2018-11-30 09:33:29', '5c0103e99a005-p12.jpg', 4);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `urunler`
--
ALTER TABLE `urunler`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `kategoriler`
--
ALTER TABLE `kategoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `urunler`
--
ALTER TABLE `urunler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
