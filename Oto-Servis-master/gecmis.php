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

$gecmis = $db->prepare(
    "SELECT a.id, a.marka_model, a.plaka, m.ad AS musteri_ad, c.ad AS calisan_ad,
            GROUP_CONCAT(DISTINCT i.ad ORDER BY i.id SEPARATOR ', ') AS yapilacaklar,
            (
                (SELECT IFNULL(SUM(isler.fiyat), 0) FROM yapilacaklar LEFT JOIN isler ON yapilacaklar.is_id = isler.id WHERE yapilacaklar.arac_id = a.id) + 
                (SELECT IFNULL(SUM(arac_parcalar.fiyat), 0) FROM arac_parcalar WHERE arac_parcalar.arac_id = a.id)
            ) as toplam_fiyat
     FROM araclar a
     JOIN musteriler m ON a.musteri_id = m.id
     JOIN durumlar d ON a.durum_id = d.id
     LEFT JOIN calisanlar c ON a.calisan_id = c.id
     LEFT JOIN yapilacaklar y ON y.arac_id = a.id
     LEFT JOIN isler i ON y.is_id = i.id
     WHERE d.ad = 'tamamlandi'
     GROUP BY a.id, a.marka_model, a.plaka, m.ad, c.ad
     ORDER BY a.id DESC"
);
$gecmis->execute();
$gecmis_list = $gecmis->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamamlanan Araçlar Geçmişi</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav>
        <h1>Oto-Servis Modülü</h1>
        <ul>
            <li><a href="isler.php">İşler</a></li>
            <li><a href="musteri.php">Müşteri Ekle</a></li>
            <li><a href="gecmis.php" class="active">Geçmiş</a></li>
            <?php if (!empty($calisan['rol']) && $calisan['rol'] === 'usta'): ?>
                <li><a href="duzenle.php">Düzenle</a></li>
            <?php endif; ?>
            <li><a href="cikis.php">Çıkış</a></li>
        </ul>
        <?php if (!empty($calisan['ad'])): ?>
            <p class="calisan-bilgi">Giriş yapan: <?php echo htmlspecialchars($calisan['ad'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </nav>
    <section>
        <?php if ($success_message): ?>
            <div class="message success"><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="message error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">
            <h2 style="margin: 0;">Tamamlanan Araçlar Geçmişi</h2>
            <span class="calisan-bilgi"><?php echo count($gecmis_list); ?> araç tamamlandı</span>
        </div>
        
        <?php if (count($gecmis_list) === 0): ?>
            <div class="message" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border); color: var(--text-muted); justify-content: center; padding: 40px; border-radius: var(--radius-lg);">
                Henüz tamamlanmış araç bulunmamaktadır.
            </div>
        <?php else: ?>
            <div class="history-grid">
                <?php foreach ($gecmis_list as $arac): ?>
                    <div class="arac" style="cursor: default;">
                        <h3><?php echo htmlspecialchars($arac['marka_model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <span class="plaka-badge"><?php echo htmlspecialchars($arac['plaka'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <p><strong>Müşteri:</strong> <?php echo htmlspecialchars($arac['musteri_ad'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>İşlemi Yapan:</strong> <span style="color: var(--text); font-weight: 500;"><?php echo htmlspecialchars($arac['calisan_ad'] ?: 'Bilinmiyor', ENT_QUOTES, 'UTF-8'); ?></span></p>
                        <p><strong>Yapılan İşler:</strong> <?php echo htmlspecialchars($arac['yapilacaklar'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="fiyat-tag"><?php echo htmlspecialchars(number_format($arac['toplam_fiyat'], 0, ',', '.'), ENT_QUOTES, 'UTF-8'); ?>₺</div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <footer>
        <p>&copy; 2026 Araç İşlem Kabul. Tüm hakları saklıdır.</p>
    </footer>
</body>
</html>
