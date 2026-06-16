<?php
include 'auth.php';
oturum_kontrol();
$calisan = calisan_bilgisi();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error_message = $_SESSION['error_message'] ?? '';
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['error_message'], $_SESSION['success_message']);

// Silme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sil_arac_id'])) {
    $arac_id = intval($_POST['sil_arac_id']);

    // Önce yapilacaklar tablosundan ilgili kayıtları sil
    $sil_yapilacaklar = $db->prepare("DELETE FROM yapilacaklar WHERE arac_id = ?");
    $sil_yapilacaklar->execute([$arac_id]);

    // Sonra aracı sil
    $sil_arac = $db->prepare("DELETE FROM araclar WHERE id = ?");
    $sil_arac->execute([$arac_id]);
    
    // Ayrıca arac_parcalar kaydını temizle
    $sil_parcalar = $db->prepare("DELETE FROM arac_parcalar WHERE arac_id = ?");
    $sil_parcalar->execute([$arac_id]);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['success_message'] = "Araç kaydı başarıyla silindi.";

    // Sayfayı yeniden yükle
    header("Location: isler.php");
    exit;
}

// Araçları durumlarına göre çek
$araclar = $db->prepare("
    SELECT a.id, a.marka_model, a.plaka, m.ad as musteri_ad, m.email, m.tel, d.ad as durum, 
           GROUP_CONCAT(DISTINCT i.ad SEPARATOR ', ') as yapilacaklar,
           (
               (SELECT IFNULL(SUM(isler.fiyat), 0) FROM yapilacaklar LEFT JOIN isler ON yapilacaklar.is_id = isler.id WHERE yapilacaklar.arac_id = a.id) + 
               (SELECT IFNULL(SUM(arac_parcalar.fiyat), 0) FROM arac_parcalar WHERE arac_parcalar.arac_id = a.id)
           ) as toplam_fiyat
    FROM araclar a
    JOIN musteriler m ON a.musteri_id = m.id
    JOIN durumlar d ON a.durum_id = d.id
    LEFT JOIN yapilacaklar y ON y.arac_id = a.id
    LEFT JOIN isler i ON y.is_id = i.id
    GROUP BY a.id
    ORDER BY a.id DESC
");
$araclar->execute();
$arac_list = $araclar->fetchAll(PDO::FETCH_ASSOC);

// Durumlara göre grupla
$kabul_edildi = array_filter($arac_list, fn($a) => $a['durum'] == 'kabul edildi');
$bekliyor = array_filter($arac_list, fn($a) => $a['durum'] == 'bekliyor');
$reddedildi = array_filter($arac_list, fn($a) => $a['durum'] == 'rededildi');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araç İşlem Kabul</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav>
        <h1>Oto-Servis Modülü</h1>
        <ul>
            <li><a href="isler.php" class="active">İşler</a></li>
            <li><a href="musteri.php">Müşteri Ekle</a></li>
            <li><a href="gecmis.php">Geçmiş</a></li>
            <?php if (!empty($calisan['rol']) && $calisan['rol'] === 'usta'): ?>
                <li><a href="duzenle.php">Düzenle</a></li>
            <?php endif; ?>
            <li><a href="cikis.php">Çıkış</a></li>
        </ul>
        <?php if (!empty($calisan['ad'])): ?>
            <p class="calisan-bilgi">Giriş yapan: <?php echo htmlspecialchars($calisan['ad'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </nav>
    <section class="dashboard-grid">
        <!-- Flash Messages -->
        <div style="grid-column: 1 / -1; width: 100%;">
            <?php if ($success_message): ?>
                <div class="message success"><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <div class="message error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
        </div>
        <div class="kabul-edildi">
            <h2>Kabul Edildi</h2>
            <?php foreach ($kabul_edildi as $arac): ?>
                <div class="arac">
                    <h3><?php echo htmlspecialchars($arac['marka_model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="plaka-badge"><?php echo htmlspecialchars($arac['plaka'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <p><strong>Müşteri:</strong> <?php echo htmlspecialchars($arac['musteri_ad'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Telefon:</strong> <?php echo htmlspecialchars($arac['tel'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>E-posta:</strong> <?php echo htmlspecialchars($arac['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="fiyat-tag"><?php echo htmlspecialchars(number_format($arac['toplam_fiyat'] ?? 0, 0, ',', '.'), ENT_QUOTES, 'UTF-8'); ?>₺</div>
                    <div class="yapilacaklar">
                        <p class="islem"><strong>Yapılacaklar:</strong> <?php echo htmlspecialchars($arac['yapilacaklar'] ?: 'İşlem seçilmemiş', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 12px; align-items: center;">
                        <a href="tamamla.php?id=<?php echo $arac['id']; ?>" class="tamamla-link">Tamamla</a>
                        <form method="post" style="margin: 0; display: inline;">
                            <input type="hidden" name="sil_arac_id" value="<?php echo $arac['id']; ?>">
                            <button type="submit" class="sil-buton" onclick="return confirm('Bu aracı silmek istediğinizden emin misiniz?')">Sil</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="bekliyor">
            <h2>Bekliyor</h2>
            <?php foreach ($bekliyor as $arac): ?>
                <div class="arac">
                    <h3><?php echo htmlspecialchars($arac['marka_model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="plaka-badge"><?php echo htmlspecialchars($arac['plaka'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <p><strong>Müşteri:</strong> <?php echo htmlspecialchars($arac['musteri_ad'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Telefon:</strong> <?php echo htmlspecialchars($arac['tel'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>E-posta:</strong> <?php echo htmlspecialchars($arac['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="fiyat-tag"><?php echo htmlspecialchars(number_format($arac['toplam_fiyat'] ?? 0, 0, ',', '.'), ENT_QUOTES, 'UTF-8'); ?>₺</div>
                    <div class="yapilacaklar">
                        <p class="islem"><strong>Yapılacaklar:</strong> <?php echo htmlspecialchars($arac['yapilacaklar'] ?: 'İşlem seçilmemiş', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <form method="post" style="margin-top: 12px;">
                        <input type="hidden" name="sil_arac_id" value="<?php echo $arac['id']; ?>">
                        <button type="submit" class="sil-buton" onclick="return confirm('Bu aracı silmek istediğinizden emin misiniz?')">Sil</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="reddeildi">
            <h2>Reddedildi</h2>
            <?php foreach ($reddedildi as $arac): ?>
                <div class="arac">
                    <h3><?php echo htmlspecialchars($arac['marka_model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="plaka-badge"><?php echo htmlspecialchars($arac['plaka'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <p><strong>Müşteri:</strong> <?php echo htmlspecialchars($arac['musteri_ad'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Telefon:</strong> <?php echo htmlspecialchars($arac['tel'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>E-posta:</strong> <?php echo htmlspecialchars($arac['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="fiyat-tag"><?php echo htmlspecialchars(number_format($arac['toplam_fiyat'] ?? 0, 0, ',', '.'), ENT_QUOTES, 'UTF-8'); ?>₺</div>
                    <div class="yapilacaklar">
                        <p class="islem"><strong>Yapılacaklar:</strong> <?php echo htmlspecialchars($arac['yapilacaklar'] ?: 'İşlem seçilmemiş', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <form method="post" style="margin-top: 12px;">
                        <input type="hidden" name="sil_arac_id" value="<?php echo $arac['id']; ?>">
                        <button type="submit" class="sil-buton" onclick="return confirm('Bu aracı silmek istediğinizden emin misiniz?')">Sil</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <footer>
        <p>&copy; 2026 Araç İşlem Kabul. Tüm hakları saklıdır.</p>
    </footer>
</body>
</html>