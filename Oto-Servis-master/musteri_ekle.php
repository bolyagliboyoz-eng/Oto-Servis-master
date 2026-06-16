<?php
include 'db.php';
include 'smtp_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_POST) {
    $ad = $_POST['ad'];
    $email = $_POST['email'];
    $tel = $_POST['telefon'];
    $marka_id = isset($_POST['marka_id']) ? intval($_POST['marka_id']) : null;
    $model_id = isset($_POST['model_id']) ? intval($_POST['model_id']) : null;
    $plaka = $_POST['plaka'];
    $marka_model = '';

    if ($marka_id && $model_id) {
        $stmt = $db->prepare("SELECT k.ad AS marka, m.ad AS model, m.motor_hacmi FROM modeller m LEFT JOIN markalar k ON k.id = m.marka_id WHERE m.id = ? LIMIT 1");
        $stmt->execute([$model_id]);
        $model = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($model) {
            $marka_model = $model['marka'] . ' ' . $model['model'] . ' (' . $model['motor_hacmi'] . ' cc)';
        }
    }

    if (empty($marka_model)) {
        $marka_model = trim(($_POST['marka_model'] ?? '')) ?: 'Bilinmeyen Marka/Model';
    }

    // 1. Müşteri ekle
    $musteri_ekle = $db->prepare("INSERT INTO musteriler (ad, email, tel) VALUES (?, ?, ?)");
    $musteri_ekle->execute([$ad, $email, $tel]);
    $musteri_id = $db->lastInsertId();

    // 2. Araç ekle (durum: bekliyor, id=1)
    $arac_ekle = $db->prepare("INSERT INTO araclar (marka_model, plaka, musteri_id, durum_id) VALUES (?, ?, ?, 1)");
    $arac_ekle->execute([$marka_model, $plaka, $musteri_id]);
    $arac_id = $db->lastInsertId();

    // 3. Seçili standart işleri yapilacaklar tablosuna ekle
    $selected_jobs = [];
    if (isset($_POST['selected_jobs']) && is_array($_POST['selected_jobs'])) {
        foreach ($_POST['selected_jobs'] as $jobValue) {
            $is_id = intval($jobValue);
            if ($is_id > 0) {
                $selected_jobs[] = $is_id;
            }
        }
        foreach ($selected_jobs as $is_id) {
            $is_ekle = $db->prepare("INSERT INTO yapilacaklar (is_id, arac_id) VALUES (?, ?)");
            $is_ekle->execute([$is_id, $arac_id]);
        }
    }

    // 3.2. Özel işlemleri yapilacaklar tablosuna ekle (ozel_ad + ozel_fiyat)
    $ozel_isler = [];
    if (isset($_POST['ozel_isler']) && is_array($_POST['ozel_isler'])) {
        foreach ($_POST['ozel_isler'] as $ozel) {
            $ozel_ad = trim($ozel['ad'] ?? '');
            $ozel_fiyat = intval($ozel['fiyat'] ?? 0);
            if ($ozel_ad !== '') {
                $ozel_ekle = $db->prepare("INSERT INTO yapilacaklar (is_id, arac_id, ozel_ad, ozel_fiyat) VALUES (NULL, ?, ?, ?)");
                $ozel_ekle->execute([$arac_id, $ozel_ad, $ozel_fiyat]);
                $ozel_isler[] = ['ad' => $ozel_ad, 'fiyat' => $ozel_fiyat];
            }
        }
    }

    // 3.5. Seçili parçaları arac_parcalar tablosuna ekle (kullanıcı girdiği fiyatla)
    $selected_parts = [];
    $part_prices_post = isset($_POST['part_prices']) && is_array($_POST['part_prices']) ? $_POST['part_prices'] : [];
    if (isset($_POST['selected_parts']) && is_array($_POST['selected_parts'])) {
        $selected_parts = array_map('intval', $_POST['selected_parts']);
        foreach ($selected_parts as $parca_id) {
            $user_price = isset($part_prices_post[$parca_id]) ? intval($part_prices_post[$parca_id]) : 0;
            $parca_ekle = $db->prepare("INSERT INTO arac_parcalar (arac_id, parca_id, fiyat) VALUES (?, ?, ?)");
            $parca_ekle->execute([$arac_id, $parca_id, $user_price]);
        }
    }

    // 4. E-posta içeriği: standart işler, özel işler, parçalar
    $is_satirlari = '';
    $toplam_fiyat = 0;

    // Standart işler
    if (!empty($selected_jobs)) {
        $is_satirlari .= "<tr><td colspan='2' style='padding: 12px; background-color: #f0f4ff; font-weight: bold; border-bottom: 1px solid #dee2e6;'>Yapılacak İşlemler</td></tr>";
        $placeholders = implode(',', array_fill(0, count($selected_jobs), '?'));
        $jobs_stmt = $db->prepare("SELECT ad, fiyat FROM isler WHERE id IN ($placeholders) ORDER BY ad ASC");
        $jobs_stmt->execute($selected_jobs);
        $jobs = $jobs_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($jobs as $job) {
            $is_satirlari .= "<tr>"
                . "<td style='padding: 12px; border-bottom: 1px solid #dee2e6; padding-left: 20px;'>" . htmlspecialchars($job['ad'], ENT_QUOTES, 'UTF-8') . "</td>"
                . "<td style='padding: 12px; text-align: right; border-bottom: 1px solid #dee2e6;'>" . number_format($job['fiyat'], 2, ',', '.') . " TL</td>"
                . "</tr>";
            $toplam_fiyat += $job['fiyat'];
        }
    }

    // Özel işler
    if (!empty($ozel_isler)) {
        $is_satirlari .= "<tr><td colspan='2' style='padding: 12px; background-color: #f5f0ff; font-weight: bold; border-top: 8px solid #ffffff; border-bottom: 1px solid #dee2e6;'>Özel İşlemler</td></tr>";
        foreach ($ozel_isler as $ozel) {
            $is_satirlari .= "<tr>"
                . "<td style='padding: 12px; border-bottom: 1px solid #dee2e6; padding-left: 20px;'>" . htmlspecialchars($ozel['ad'], ENT_QUOTES, 'UTF-8') . " <em style='color:#888;'>(Özel İşlem)</em></td>"
                . "<td style='padding: 12px; text-align: right; border-bottom: 1px solid #dee2e6;'>" . number_format($ozel['fiyat'], 2, ',', '.') . " TL</td>"
                . "</tr>";
            $toplam_fiyat += $ozel['fiyat'];
        }
    }

    // Yedek parçalar (kullanıcı fiyatıyla)
    if (!empty($selected_parts)) {
        $is_satirlari .= "<tr><td colspan='2' style='padding: 12px; background-color: #f0fff4; font-weight: bold; border-top: 8px solid #ffffff; border-bottom: 1px solid #dee2e6;'>Kullanılacak Yedek Parçalar</td></tr>";
        $placeholders = implode(',', array_fill(0, count($selected_parts), '?'));
        $parts_stmt = $db->prepare("SELECT p.id, p.ad FROM parcalar p WHERE p.id IN ($placeholders) ORDER BY p.ad ASC");
        $parts_stmt->execute($selected_parts);
        $parts = $parts_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($parts as $part) {
            $part_fiyat = isset($part_prices_post[$part['id']]) ? intval($part_prices_post[$part['id']]) : 0;
            $is_satirlari .= "<tr>"
                . "<td style='padding: 12px; border-bottom: 1px solid #dee2e6; padding-left: 20px;'>" . htmlspecialchars($part['ad'], ENT_QUOTES, 'UTF-8') . " <em style='color:#888;'>(Yedek Parça)</em></td>"
                . "<td style='padding: 12px; text-align: right; border-bottom: 1px solid #dee2e6;'>" . number_format($part_fiyat, 2, ',', '.') . " TL</td>"
                . "</tr>";
            $toplam_fiyat += $part_fiyat;
        }
    }

    if (empty($selected_jobs) && empty($ozel_isler) && empty($selected_parts)) {
        $is_satirlari = "<tr><td colspan='2' style='padding: 12px; text-align: center;'>Seçili işlem veya yedek parça bulunmamaktadır.</td></tr>";
    }

    try {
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
        $mail->addAddress($email, $ad);
        $mail->isHTML(true);
        $mail->Subject = 'Aracınzın Hasar Tespiti Tamamlandı Detaylı Bilgi İçin İçeriği Okuyunuz';
        $mail->Body = "
        <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; overflow: hidden;'>
        <div style='background-color: #2c3e50; color: white; padding: 20px; text-align: center;'>
            <h1>Servis Arıza Tespiti Tamamlandı</h1>
        </div>
        
        <div style='padding: 20px;'>
            <p>Sayın <b>" . htmlspecialchars($ad, ENT_QUOTES, 'UTF-8') . "</b>,</p>
            <p><b>" . htmlspecialchars($marka_model, ENT_QUOTES, 'UTF-8') . "</b> marka, <b>" . htmlspecialchars($plaka, ENT_QUOTES, 'UTF-8') . "</b> plakalı aracınızın servisimizdeki arıza tespiti tamamlanmıştır. Yapılması planlanan işlemler ve maliyet tablosu aşağıdadır:</p>
            
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <thead>
                    <tr style='background-color: #f8f9fa;'>
                        <th style='text-align: left; padding: 12px; border-bottom: 2px solid #dee2e6;'>İşlem Adı</th>
                        <th style='text-align: right; padding: 12px; border-bottom: 2px solid #dee2e6;'>Fiyat</th>
                    </tr>
                </thead>
                <tbody>" . $is_satirlari . "</tbody>
                <tfoot>
                    <tr>
                        <td style='padding: 12px; font-weight: bold; font-size: 18px;'>TOPLAM TUTAR</td>
                        <td style='padding: 12px; text-align: right; font-weight: bold; font-size: 18px; color: #e74c3c;'>" . number_format($toplam_fiyat, 2, ',', '.') . " TL</td>
                    </tr>
                </tfoot>
            </table>

            <p style='text-align: center; margin-top: 30px;'>
                <a href='" . BASE_URL . "/onay.php?id=$arac_id&durum_id=2' 
                   style='background-color: #27ae60; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;'>
                   İŞLEMLERİ ONAYLA
                </a>
                
                <a href='" . BASE_URL . "/onay.php?id=$arac_id&durum_id=3' 
                   style='background-color: #c0392b; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                   REDDET
                </a>
            </p>
            
            <p style='font-size: 12px; color: #7f8c8d; margin-top: 40px; text-align: center;'>
                Bu mail otomatik olarak gönderilmiştir. Sorularınız için bizimle iletişime geçebilirsiniz.
            </p>
        </div>
    </div>";
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['success_message'] = "Müşteri ve araç kaydı başarıyla eklendi, detaylar e-posta ile gönderildi.";
        $mail->send();
    } catch (Exception $e) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['error_message'] = "Müşteri ve araç kaydı eklendi fakat e-posta gönderilemedi. Hata: {$mail->ErrorInfo}";
    }

    header("Location: isler.php");
    exit;
}
?>