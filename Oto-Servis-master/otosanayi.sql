-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 05 May 2026, 18:32:19
-- Sunucu sürümü: 9.1.0
-- PHP Sürümü: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `otosanayi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `araclar`
--

DROP TABLE IF EXISTS `araclar`;
CREATE TABLE IF NOT EXISTS `araclar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marka_model` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `plaka` varchar(20) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `musteri_id` int DEFAULT NULL,
  `durum_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `durum_id` (`durum_id`),
  KEY `musteri_id` (`musteri_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `durumlar`
--

DROP TABLE IF EXISTS `durumlar`;
CREATE TABLE IF NOT EXISTS `durumlar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` enum('kabul edildi','bekliyor','rededildi','tamamlandi') COLLATE utf8mb4_turkish_ci DEFAULT 'bekliyor',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `durumlar`
--

INSERT INTO `durumlar` (`id`, `ad`) VALUES
(1, 'bekliyor'),
(2, 'kabul edildi'),
(3, 'rededildi'),
(4, 'tamamlandi');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `isler`
--

DROP TABLE IF EXISTS `isler`;
CREATE TABLE IF NOT EXISTS `isler` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kategori` int DEFAULT NULL,
  `ad` varchar(100) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `fiyat` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kategori` (`kategori`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `isler`
--

INSERT INTO `isler` (`id`, `kategori`, `ad`, `fiyat`) VALUES
(1, 1, 'Yağ ve Filtre Değişimi', 1500),
(2, 1, 'Antifriz ve Sıvı Kontrolü', 500),
(3, 2, 'Fren Balatası Değişimi', 1200),
(4, 2, 'Triger Seti Değişimi', 4500),
(5, 2, 'Amortisör Değişimi', 3000),
(6, 3, 'Akü Değişimi', 2500),
(7, 3, 'Arıza Tespit (OBD)', 600),
(8, 3, 'Klima Gazı Dolumu', 1000),
(9, 4, 'Lokal Boya ve Pasta Cila', 2000),
(10, 4, 'Tampon Onarımı', 1500),
(11, 5, 'Rot-Balans Ayarı', 600),
(12, 5, 'Lastik Değişimi', 800);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

DROP TABLE IF EXISTS `kategoriler`;
CREATE TABLE IF NOT EXISTS `kategoriler` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` varchar(50) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `kategoriler`
--

INSERT INTO `kategoriler` (`id`, `ad`) VALUES
(1, 'Periyodik Bakım'),
(2, 'Mekanik ve Motor'),
(3, 'Elektrik ve Elektronik'),
(4, 'Kaporta ve Boya'),
(5, 'Lastik ve Jant');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `musteriler`
--

DROP TABLE IF EXISTS `musteriler`;
CREATE TABLE IF NOT EXISTS `musteriler` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` varchar(255) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `tel` varchar(20) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yapilacaklar`
--

DROP TABLE IF EXISTS `yapilacaklar`;
CREATE TABLE IF NOT EXISTS `yapilacaklar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `is_id` int DEFAULT NULL,
  `arac_id` int DEFAULT NULL,
  `ozel_ad` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `ozel_fiyat` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `is_id` (`is_id`),
  KEY `arac_id` (`arac_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `calisanlar`
--

DROP TABLE IF EXISTS `calisanlar`;
CREATE TABLE IF NOT EXISTS `calisanlar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `sifre` varchar(255) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `rol` enum('admin','usta','calisan') COLLATE utf8mb4_turkish_ci DEFAULT 'calisan',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `markalar`
--

DROP TABLE IF EXISTS `markalar`;
CREATE TABLE IF NOT EXISTS `markalar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `modeller`
--

DROP TABLE IF EXISTS `modeller`;
CREATE TABLE IF NOT EXISTS `modeller` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marka_id` int DEFAULT NULL,
  `ad` varchar(150) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `motor_hacmi` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `marka_id` (`marka_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `parcalar`
--

DROP TABLE IF EXISTS `parcalar`;
CREATE TABLE IF NOT EXISTS `parcalar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ad` varchar(200) COLLATE utf8mb4_turkish_ci DEFAULT NULL,
  `fiyat` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `arac_parcalar`
--

DROP TABLE IF EXISTS `arac_parcalar`;
CREATE TABLE IF NOT EXISTS `arac_parcalar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `arac_id` int DEFAULT NULL,
  `parca_id` int DEFAULT NULL,
  `fiyat` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `arac_id` (`arac_id`),
  KEY `parca_id` (`parca_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo döküm verisi `markalar`
--

INSERT INTO `markalar` (`id`, `ad`) VALUES
(1, 'Fiat'),
(2, 'Renault'),
(3, 'Volkswagen'),
(4, 'Ford'),
(5, 'Toyota'),
(6, 'Hyundai'),
(7, 'Opel'),
(8, 'Peugeot'),
(9, 'Honda'),
(10, 'BMW');

-- --------------------------------------------------------

--
-- Tablo döküm verisi `modeller`
--

INSERT INTO `modeller` (`marka_id`, `ad`, `motor_hacmi`) VALUES
(1, 'Egea Easy', 1200),
(1, 'Egea Urban', 1200),
(1, 'Egea Lounge', 1200),
(1, 'Egea Cross', 1300),
(1, 'Linea Active', 1200),
(1, 'Linea Pop', 1200),
(1, 'Linea Easy', 1200),
(1, 'Linea Lounge', 1300),
(1, 'Punto Pop', 1100),
(1, 'Punto Easy', 1100),
(1, 'Punto Lounge', 1200),
(1, 'Punto Evo', 1200),
(1, 'Panda Urban', 1000),
(1, 'Panda Cross', 1100),
(1, 'Panda City Cross', 1100),
(1, '500 Cult', 1100),
(1, '500 Dolcevita', 1200),
(1, '500 Sport', 1300),
(1, 'Doblo Easy', 1500),
(1, 'Doblo Safeline', 1500),
(1, 'Doblo Premio', 1600),
(1, 'Doblo Trekking', 1600),
(1, 'Fiorino Pop', 1300),
(1, 'Fiorino Pop Plus', 1300),
(1, 'Fiorino Premio', 1400),
(1, 'Albea Sole', 1100),
(1, 'Albea Dynamic', 1100),
(1, 'Albea Active', 1200),
(1, 'Uno S', 1000),
(1, 'Uno SX', 1000),
(1, 'Uno Trend', 1100),
(1, 'Palio Sole', 1000),
(1, 'Palio EL', 1000),
(1, 'Palio ELX', 1100),
(1, 'Palio Sporting', 1200),
(2, 'Clio Equilibre', 1200),
(2, 'Clio Evolution', 1200),
(2, 'Clio Techno', 1300),
(2, 'Clio Esprit Alpine', 1400),
(2, 'Megane Joy', 1400),
(2, 'Megane Joy Plus', 1400),
(2, 'Megane Touch', 1500),
(2, 'Megane Icon', 1600),
(2, 'Fluence Authentique', 1600),
(2, 'Fluence Touch', 1600),
(2, 'Fluence Icon', 1700),
(2, 'Fluence Privilege', 1800),
(2, 'Symbol Joy', 1200),
(2, 'Symbol Touch', 1200),
(2, 'Symbol Expression', 1300),
(2, 'Captur Touch', 1200),
(2, 'Captur Icon', 1300),
(2, 'Captur R.S. Line', 1500),
(2, 'Kadjar Touch', 1600),
(2, 'Kadjar Touch Roof', 1600),
(2, 'Kadjar Icon', 1900),
(2, 'Taliant Joy', 1200),
(2, 'Taliant Touch', 1300),
(2, 'Austral Techno', 2000),
(2, 'Austral Techno Esprit Alpine', 2100),
(2, 'Austral Iconic', 2200),
(2, 'Laguna Authentique', 1600),
(2, 'Laguna Expression', 1700),
(2, 'Laguna Privilege', 1900),
(2, 'Laguna Initiale', 2000),
(2, 'Scenic Authentique', 1600),
(2, 'Scenic Expression', 1700),
(2, 'Scenic Privilege', 1900),
(3, 'Golf Impression', 1400),
(3, 'Golf Life', 1400),
(3, 'Golf Style', 1500),
(3, 'Golf R-Line', 1600),
(3, 'Passat Trendline', 1600),
(3, 'Passat Comfortline', 1700),
(3, 'Passat Highline', 1800),
(3, 'Passat Elegance', 2000),
(3, 'Polo Trendline', 1100),
(3, 'Polo Comfortline', 1200),
(3, 'Polo Style', 1300),
(3, 'Polo R-Line', 1400),
(3, 'Jetta Trendline', 1400),
(3, 'Jetta Comfortline', 1500),
(3, 'Jetta Highline', 1600),
(3, 'Tiguan Life', 1400),
(3, 'Tiguan Elegance', 1600),
(3, 'Tiguan R-Line', 2000),
(3, 'T-Roc Life', 1200),
(3, 'T-Roc Style', 1300),
(3, 'T-Roc R-Line', 1500),
(3, 'Caddy Trendline', 1400),
(3, 'Caddy Comfortline', 1500),
(3, 'Caddy Style', 1600),
(3, 'Arteon Elegance', 1600),
(3, 'Arteon R-Line', 2000),
(3, 'Scirocco Sportline', 1400),
(3, 'Scirocco GTS', 1600),
(3, 'Scirocco R', 2000),
(3, 'Touareg Premium', 2500),
(3, 'Touareg Elegance', 2800),
(3, 'Touareg R-Line', 3000),
(4, 'Focus Trend X', 1200),
(4, 'Focus Titanium', 1400),
(4, 'Focus Titanium X', 1500),
(4, 'Focus Active', 1500),
(4, 'Focus ST-Line', 1600),
(4, 'Fiesta Trend', 1200),
(4, 'Fiesta Titanium', 1300),
(4, 'Fiesta ST-Line', 1500),
(4, 'Mondeo Trend', 1600),
(4, 'Mondeo Titanium', 1700),
(4, 'Mondeo Vignale', 2000),
(4, 'Kuga Trend', 1500),
(4, 'Kuga Titanium', 1600),
(4, 'Kuga ST-Line', 1700),
(4, 'Kuga Vignale', 2000),
(4, 'Puma Style', 1200),
(4, 'Puma Titanium', 1300),
(4, 'Puma ST-Line', 1500),
(4, 'Courier Trend', 1300),
(4, 'Courier Deluxe', 1400),
(4, 'Courier Titanium', 1400),
(4, 'Courier Titanium Plus', 1400),
(4, 'Connect Trend', 1500),
(4, 'Connect Deluxe', 1600),
(4, 'Connect Titanium', 1600),
(4, 'Transit Trend', 1600),
(4, 'Transit Deluxe', 2400),
(4, 'C-Max Trend', 1600),
(4, 'C-Max Titanium', 1600),
(4, 'Ranger XLT', 2200),
(4, 'Ranger Wildtrak', 2800),
(4, 'Ranger Raptor', 3200),
(5, 'Corolla Vision', 1300),
(5, 'Corolla Dream', 1400),
(5, 'Corolla Flame', 1500),
(5, 'Corolla Passion', 1600),
(5, 'Yaris Vision', 1000),
(5, 'Yaris Dream', 1100),
(5, 'Yaris Flame', 1200),
(5, 'Yaris Passion', 1300),
(5, 'Auris Life', 1300),
(5, 'Auris Active', 1400),
(5, 'Auris Advance', 1500),
(5, 'Auris Premium', 1600),
(5, 'C-HR Flame', 1200),
(5, 'C-HR Passion', 1600),
(5, 'C-HR GR Sport', 1800),
(5, 'RAV4 Flame', 2000),
(5, 'RAV4 Passion', 2500),
(5, 'Avensis Elegant', 1600),
(5, 'Avensis Elegant Extra', 1700),
(5, 'Avensis Premium', 2000),
(5, 'Proace City', 1600),
(5, 'Proace Cargo', 2400),
(5, 'Camry Elegance', 2000),
(5, 'Camry Passion', 2500),
(5, 'Hilux Adventure', 2400),
(5, 'Hilux Elegant', 2600),
(5, 'Hilux Invincible', 2800),
(5, 'Verso Comfort', 1600),
(5, 'Verso Elegant', 1700),
(5, 'Verso Premium', 1800),
(6, 'i20 Jump', 1000),
(6, 'i20 Style', 1000),
(6, 'i20 Style Plus', 1100),
(6, 'i20 Elite', 1200),
(6, 'i10 Jump', 800),
(6, 'i10 Style', 900),
(6, 'i10 Elite', 1100),
(6, 'i30 Elite', 1200),
(6, 'i30 Elite Plus', 1400),
(6, 'i30 N-Line', 1600),
(6, 'Elantra Style', 1600),
(6, 'Elantra Style Comfort', 1600),
(6, 'Elantra Elite', 1800),
(6, 'Elantra Elite Plus', 2000),
(6, 'Tucson Comfort', 1600),
(6, 'Tucson Prime', 1600),
(6, 'Tucson Elite', 1800),
(6, 'Tucson Elite Plus', 2000),
(6, 'Accent Blue Mode', 1400),
(6, 'Accent Blue Mode Plus', 1400),
(6, 'Accent Blue Prime', 1400),
(6, 'Bayon Jump', 1200),
(6, 'Bayon Style', 1200),
(6, 'Bayon Elite', 1300),
(6, 'Santa Fe Progressive', 1600),
(6, 'Santa Fe Elite', 2400),
(6, 'Getz Cool', 1000),
(6, 'Getz Classic', 1100),
(6, 'Getz Hytech', 1100),
(6, 'Kona Style', 1200),
(6, 'Kona Smart', 1400),
(6, 'Kona Elite', 1600),
(7, 'Astra Edition', 1400),
(7, 'Astra Elegance', 1400),
(7, 'Astra GS', 1500),
(7, 'Astra Ultimate', 1600),
(7, 'Corsa Edition', 1200),
(7, 'Corsa Elegance', 1200),
(7, 'Corsa GS', 1300),
(7, 'Corsa Ultimate', 1400),
(7, 'Insignia Edition', 1600),
(7, 'Insignia Enjoy', 1600),
(7, 'Insignia Excellence', 1700),
(7, 'Insignia Exclusive', 2000),
(7, 'Mokka Elegance', 1400),
(7, 'Mokka GS', 1500),
(7, 'Mokka Ultimate', 1600),
(7, 'Crossland Essential', 1200),
(7, 'Crossland Edition', 1300),
(7, 'Crossland Elegance', 1400),
(7, 'Crossland Ultimate', 1400),
(7, 'Grandland Elegance', 1500),
(7, 'Grandland GS', 1500),
(7, 'Grandland Ultimate', 1600),
(7, 'Vectra Comfort', 1600),
(7, 'Vectra Elegance', 1700),
(7, 'Vectra Cosmo', 1800),
(7, 'Meriva Enjoy', 1400),
(7, 'Meriva Cosmo', 1600),
(7, 'Zafira Enjoy', 1600),
(7, 'Zafira Cosmo', 1900),
(7, 'Combo Edition', 1300),
(7, 'Combo Elegance', 1500),
(7, 'Combo Ultimate', 1600),
(8, '206 X-Line', 1100),
(8, '206 XR', 1200),
(8, '206 XT', 1300),
(8, '206 GTI', 1600),
(8, '207 Trendy', 1200),
(8, '207 Premium', 1300),
(8, '207 Allure', 1400),
(8, '207 RC', 1600),
(8, '208 Active', 1200),
(8, '208 Active Prime', 1200),
(8, '208 Allure', 1400),
(8, '208 GT', 1500),
(8, '301 Access', 1200),
(8, '301 Active', 1200),
(8, '301 Allure', 1300),
(8, '307 XR', 1200),
(8, '307 XT', 1400),
(8, '307 Premium', 1600),
(8, '308 Active Prime', 1200),
(8, '308 Allure', 1400),
(8, '308 GT', 1600),
(8, '508 Prime', 1600),
(8, '508 Allure', 1800),
(8, '508 GT', 2000),
(8, '2008 Active Prime', 1200),
(8, '2008 Allure', 1400),
(8, '2008 GT', 1600),
(8, '3008 Active Prime', 1400),
(8, '3008 Allure', 1500),
(8, '3008 GT', 1600),
(8, '5008 Allure', 1600),
(8, '5008 GT', 2000),
(9, 'Civic Premium', 1300),
(9, 'Civic Elegance', 1500),
(9, 'Civic Executive', 1600),
(9, 'Civic Executive Plus', 1800),
(9, 'City Elegance', 1200),
(9, 'City Executive', 1400),
(9, 'Jazz Elegance', 1200),
(9, 'Jazz Executive', 1400),
(9, 'Jazz Crosstar', 1500),
(9, 'CR-V Elegance', 1500),
(9, 'CR-V Executive', 1800),
(9, 'CR-V Executive Plus', 2000),
(9, 'HR-V Elegance', 1500),
(9, 'HR-V Advance', 1500),
(9, 'HR-V Style', 1500),
(9, 'Accord Executive', 1800),
(9, 'Accord Executive Plus', 2000),
(9, 'Integra LS', 1600),
(9, 'Integra GS', 1800),
(9, 'Integra Type R', 2000),
(9, 'Prelude Si', 2000),
(9, 'Prelude VTEC', 2200),
(9, 'S2000 Standart', 1997),
(9, 'S2000 VSA', 2200),
(9, 'NSX Standart', 3500),
(10, '3 Serisi First Edition Sport Line', 1600),
(10, '3 Serisi Luxury Line', 1800),
(10, '3 Serisi M Sport', 2000),
(10, '5 Serisi Luxury Line', 2000),
(10, '5 Serisi M Sport', 2500),
(10, '5 Serisi Edition M Sport', 3000),
(10, '1 Serisi Sport Line', 1400),
(10, '1 Serisi Urban Line', 1600),
(10, '1 Serisi M Sport', 1800),
(10, '4 Serisi Sport Line', 1600),
(10, '4 Serisi Luxury Line', 1800),
(10, '4 Serisi M Sport', 2000),
(10, '7 Serisi Pure Excellence', 2500),
(10, '7 Serisi M Excellence', 4000),
(10, 'X1 Sport Line', 1500),
(10, 'X1 xLine', 1800),
(10, 'X1 M Sport', 2000),
(10, 'X3 xLine', 1800),
(10, 'X3 M Sport', 2200),
(10, 'X5 Premium', 2500),
(10, 'X5 xLine', 3000),
(10, 'X5 M Sport', 4000),
(10, 'Z4 sDrive Sport Line', 2000),
(10, 'Z4 M Sport', 3000),
(10, 'i4 eDrive40 M Sport', 2000);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
