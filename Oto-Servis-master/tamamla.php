<?php
include 'auth.php';
include 'smtp_config.php';
include 'PHPMailer-master/src/Exception.php';
include 'PHPMailer-master/src/PHPMailer.php';
include 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

oturum_kontrol();
$calisan = calisan_bilgisi();

$musteri_ad = '';
$plaka = '';
$musteri_email = '';
$guncellendi = false;
if (isset($_GET['id'])) {
    $arac_id = intval($_GET['id']);

    $stmt = $db->prepare(
        "SELECT a.plaka, a.marka_model, m.ad AS musteri_ad, m.email AS musteri_email
         FROM araclar a
         JOIN musteriler m ON a.musteri_id = m.id
         WHERE a.id = ?"
    );
    $stmt->execute([$arac_id]);
    $arac = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($arac) {
        $musteri_ad = $arac['musteri_ad'];
        $plaka = $arac['plaka'];
        $musteri_email = $arac['musteri_email'];

        $durum_stmt = $db->prepare("SELECT id FROM durumlar WHERE ad = ? LIMIT 1");
        $durum_stmt->execute(['tamamlandi']);
        $durum = $durum_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$durum) {
            $insert_durum = $db->prepare("INSERT INTO durumlar (ad) VALUES (?)");
            $insert_durum->execute(['tamamlandi']);
            $durum_id = $db->lastInsertId();
        } else {
            $durum_id = $durum['id'];
        }

        $update_stmt = $db->prepare("UPDATE araclar SET durum_id = ?, calisan_id = ? WHERE id = ?");
        $update_stmt->execute([$durum_id, $calisan['id'], $arac_id]);
        $guncellendi = true;
    }
}

try {
    if (!empty($musteri_email) && !empty($calisan['ad'])) {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($musteri_email, $musteri_ad);
        $mail->isHTML(true);
        $mail->Subject = 'Aracınızın işlemleri tamamlandı, gelip teslim alabilirsiniz';
        $mail->Body = "<div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>"
            . "<h1>Merhaba " . htmlspecialchars($musteri_ad, ENT_QUOTES, 'UTF-8') . ",</h1>"
            . "<p>Plakası " . htmlspecialchars($plaka, ENT_QUOTES, 'UTF-8') . " olan aracınız için işlemler tamamlandı.</p>"
            . "<p><strong>İşlemi yapan çalışan:</strong> " . htmlspecialchars($calisan['ad'], ENT_QUOTES, 'UTF-8') . "</p>"
            . "<p>Aracınızı gelip teslim alabilirsiniz.</p>"
            . "<p>Teşekkürler,<br>Oto-Servis Ekibi</p>"
            . "</div>";
        $mail->send();
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['success_message'] = "Araç başarıyla tamamlandı ve e-posta bildirimi gönderildi.";
    }
} catch (Exception $e) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['error_message'] = "Araç tamamlandı fakat e-posta gönderilemedi. Hata: {$mail->ErrorInfo}";
}

if ($guncellendi) {
    header('Location: gecmis.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İşlem Tamamlandı</title>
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
    <section style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
        <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h1 style="color: #28a745; margin-bottom: 20px;">✓ İşlem Başarıyla Tamamlandı!</h1>
            <p style="font-size: 18px; margin-bottom: 20px;">Aracınızın durumu "tamamlandı" olarak güncellendi.</p>
            <?php if (!empty($calisan['ad'])): ?>
                <p><strong>İşlemi yapan çalışan:</strong> <?php echo htmlspecialchars($calisan['ad'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <a href="isler.php" style="background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;">Ana Sayfaya Dön</a>
        </div>
    </section>
    <footer>
        <p>&copy; 2023 Araç İşlem Kabul. Tüm hakları saklıdır.</p>
    </footer>
</body>
</html>
