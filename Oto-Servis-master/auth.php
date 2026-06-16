<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

$db->exec("CREATE TABLE IF NOT EXISTS calisanlar (
    id INT NOT NULL AUTO_INCREMENT,
    ad VARCHAR(150) DEFAULT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    rol VARCHAR(50) NOT NULL DEFAULT 'calisan',
    PRIMARY KEY(id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$db->exec("CREATE TABLE IF NOT EXISTS markalar (
    id INT NOT NULL AUTO_INCREMENT,
    ad VARCHAR(150) DEFAULT NULL,
    PRIMARY KEY(id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$db->exec("CREATE TABLE IF NOT EXISTS modeller (
    id INT NOT NULL AUTO_INCREMENT,
    marka_id INT DEFAULT NULL,
    ad VARCHAR(150) DEFAULT NULL,
    motor_hacmi INT DEFAULT NULL,
    PRIMARY KEY(id),
    KEY (marka_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$db->exec("CREATE TABLE IF NOT EXISTS parca_kategoriler (
    id INT NOT NULL AUTO_INCREMENT,
    ad VARCHAR(150) NOT NULL UNIQUE,
    PRIMARY KEY(id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$db->exec("CREATE TABLE IF NOT EXISTS parcalar (
    id INT NOT NULL AUTO_INCREMENT,
    ad VARCHAR(200) DEFAULT NULL,
    fiyat INT DEFAULT NULL,
    kategori_id INT DEFAULT NULL,
    PRIMARY KEY(id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$parcaKategoriCheck = $db->query("SHOW COLUMNS FROM parcalar LIKE 'kategori_id'")->fetch(PDO::FETCH_ASSOC);
if (!$parcaKategoriCheck) {
    $db->exec("ALTER TABLE parcalar ADD COLUMN kategori_id INT DEFAULT NULL");
}

$catCount = $db->query("SELECT COUNT(*) FROM parca_kategoriler")->fetchColumn();
if ($catCount == 0) {
    $db->exec("INSERT INTO parca_kategoriler (ad) VALUES 
        ('İç Aksam'),
        ('Aktarım Organları'),
        ('Fren Sistemi'),
        ('Süspansiyon ve Direksiyon'),
        ('Elektrik ve Aydınlatma'),
        ('Motor Parçaları')");
}

$partCount = $db->query("SELECT COUNT(*) FROM parcalar")->fetchColumn();
if ($partCount == 0) {
    $cats = $db->query("SELECT ad, id FROM parca_kategoriler")->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $defaultParts = [
        ['Direksiyon Kılıfı', 150, 'İç Aksam'],
        ['Vites Topuzu', 200, 'İç Aksam'],
        ['Paspas Seti', 350, 'İç Aksam'],
        ['Debriyaj Seti', 2500, 'Aktarım Organları'],
        ['Aks Mili', 1200, 'Aktarım Organları'],
        ['Şanzıman Yağı', 600, 'Aktarım Organları'],
        ['Ön Fren Balatası', 800, 'Fren Sistemi'],
        ['Arka Fren Diskleri', 1500, 'Fren Sistemi'],
        ['Fren Hidroliği', 250, 'Fren Sistemi'],
        ['Amortisör Ön', 1800, 'Süspansiyon ve Direksiyon'],
        ['Rot Kolu', 450, 'Süspansiyon ve Direksiyon'],
        ['Salıncak Sol', 900, 'Süspansiyon ve Direksiyon'],
        ['Far Ampulü H7 LED', 400, 'Elektrik ve Aydınlatma'],
        ['Stop Lambası Sol', 1100, 'Elektrik ve Aydınlatma'],
        ['Arka Park Sensörü', 750, 'Elektrik ve Aydınlatma'],
        ['Buji Takımı', 600, 'Motor Parçaları'],
        ['V Kayışı', 400, 'Motor Parçaları'],
        ['Yağ Filtresi', 300, 'Motor Parçaları']
    ];
    
    $stmt = $db->prepare("INSERT INTO parcalar (ad, fiyat, kategori_id) VALUES (?, ?, ?)");
    foreach ($defaultParts as $p) {
        $catName = $p[2];
        $catId = $cats[$catName] ?? null;
        $stmt->execute([$p[0], $p[1], $catId]);
    }
}

$db->exec("CREATE TABLE IF NOT EXISTS arac_parcalar (
    id INT NOT NULL AUTO_INCREMENT,
    arac_id INT DEFAULT NULL,
    parca_id INT DEFAULT NULL,
    fiyat INT DEFAULT NULL,
    PRIMARY KEY(id),
    KEY (arac_id),
    KEY (parca_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;");

$columnCheck = $db->query("SHOW COLUMNS FROM araclar LIKE 'calisan_id'")->fetch(PDO::FETCH_ASSOC);
if (!$columnCheck) {
    $db->exec("ALTER TABLE araclar ADD COLUMN calisan_id INT DEFAULT NULL");
}

$roleColumnCheck = $db->query("SHOW COLUMNS FROM calisanlar LIKE 'rol'")->fetch(PDO::FETCH_ASSOC);
if (!$roleColumnCheck) {
    $db->exec("ALTER TABLE calisanlar ADD COLUMN rol VARCHAR(50) NOT NULL DEFAULT 'calisan'");
}

function calisan_giris_yapildi()
{
    return !empty($_SESSION['calisan_id']);
}

function oturum_kontrol()
{
    if (!calisan_giris_yapildi()) {
        header('Location: giris.php');
        exit;
    }
}

function calisan_bilgisi()
{
    global $db;
    if (!calisan_giris_yapildi()) {
        return null;
    }

    $stmt = $db->prepare("SELECT id, ad, email, rol FROM calisanlar WHERE id = ? LIMIT 1");
    $stmt->execute([$_SESSION['calisan_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function calisan_usta_mi()
{
    $calisan = calisan_bilgisi();
    return $calisan && isset($calisan['rol']) && $calisan['rol'] === 'usta';
}
