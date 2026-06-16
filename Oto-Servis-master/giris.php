<?php
include 'auth.php';

if (calisan_giris_yapildi()) {
    header('Location: isler.php');
    exit;
}

$error = '';
$ilk_calisan = false;
$countStmt = $db->query('SELECT COUNT(*) FROM calisanlar');
if ($countStmt !== false) {
    $ilk_calisan = intval($countStmt->fetchColumn()) === 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $ad = trim($_POST['ad'] ?? '');

    if ($ilk_calisan) {
        if ($email === '' || $sifre === '' || $ad === '') {
            $error = 'Lütfen isim, e-posta ve şifre girin.';
        } else {
            $hash = password_hash($sifre, PASSWORD_DEFAULT);
            $insert = $db->prepare('INSERT INTO calisanlar (ad, email, sifre, rol) VALUES (?, ?, ?, ?)');
            $insert->execute([$ad, $email, $hash, 'usta']);
            $_SESSION['calisan_id'] = $db->lastInsertId();
            header('Location: isler.php');
            exit;
        }
    } else {
        if ($email === '' || $sifre === '') {
            $error = 'Lütfen e-posta ve şifre girin.';
        } else {
            $stmt = $db->prepare('SELECT id, ad, sifre FROM calisanlar WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $calisan = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($calisan && password_verify($sifre, $calisan['sifre'])) {
                $_SESSION['calisan_id'] = $calisan['id'];
                header('Location: isler.php');
                exit;
            }

            $error = 'E-posta veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çalışan Girişi</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="login-wrapper">
        <section class="login-card">
            <h1><?php echo $ilk_calisan ? 'Hesap Oluştur' : 'Çalışan Girişi'; ?></h1>
            <?php if ($error): ?>
                <div class="message error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post">
                <?php if ($ilk_calisan): ?>
                    <div class="form-group">
                        <label for="ad">İsim</label>
                        <input type="text" id="ad" name="ad" required>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="email">E-posta</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="sifre">Şifre</label>
                    <input type="password" id="sifre" name="sifre" required>
                </div>

                <button type="submit" class="button-primary" style="width: 100%; margin-top: 10px; padding: 12px; font-size: 1rem;"><?php echo $ilk_calisan ? 'Hesap Oluştur ve Giriş Yap' : 'Giriş Yap'; ?></button>
            </form>
        </section>
    </div>
</body>
</html>