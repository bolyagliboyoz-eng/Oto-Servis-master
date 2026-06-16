<?php
include 'auth.php';
oturum_kontrol();

if (!calisan_usta_mi()) {
    header('Location: isler.php');
    exit;
}

$calisan = calisan_bilgisi();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'add_category') {
            $kategori_ad = trim($_POST['kategori_ad'] ?? '');
            if ($kategori_ad === '') {
                throw new Exception('Kategori adı boş olamaz.');
            }
            $stmt = $db->prepare('INSERT INTO kategoriler (ad) VALUES (?)');
            $stmt->execute([$kategori_ad]);
            $message = 'Kategori eklendi.';
        } elseif ($action === 'update_category') {
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            $kategori_ad = trim($_POST['kategori_ad'] ?? '');
            if ($kategori_id <= 0 || $kategori_ad === '') {
                throw new Exception('Geçersiz kategori bilgisi.');
            }
            $stmt = $db->prepare('UPDATE kategoriler SET ad = ? WHERE id = ?');
            $stmt->execute([$kategori_ad, $kategori_id]);
            $message = 'Kategori güncellendi.';
        } elseif ($action === 'delete_category') {
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            if ($kategori_id <= 0) {
                throw new Exception('Geçersiz kategori seçildi.');
            }
            $check = $db->prepare('SELECT COUNT(*) FROM isler WHERE kategori = ?');
            $check->execute([$kategori_id]);
            if ($check->fetchColumn() > 0) {
                throw new Exception('Bu kategorinin bağlı işlemleri var. Önce işlemleri silin veya farklı bir kategoriye taşıyın.');
            }
            $stmt = $db->prepare('DELETE FROM kategoriler WHERE id = ?');
            $stmt->execute([$kategori_id]);
            $message = 'Kategori silindi.';
        } elseif ($action === 'add_job') {
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            $is_ad = trim($_POST['is_ad'] ?? '');
            $fiyat = intval($_POST['fiyat'] ?? 0);
            if ($kategori_id <= 0 || $is_ad === '' || $fiyat <= 0) {
                throw new Exception('Lütfen geçerli kategori, iş adı ve fiyat girin.');
            }
            $stmt = $db->prepare('INSERT INTO isler (kategori, ad, fiyat) VALUES (?, ?, ?)');
            $stmt->execute([$kategori_id, $is_ad, $fiyat]);
            $message = 'İş eklendi.';
        } elseif ($action === 'update_job') {
            $is_id = intval($_POST['is_id'] ?? 0);
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            $is_ad = trim($_POST['is_ad'] ?? '');
            $fiyat = intval($_POST['fiyat'] ?? 0);
            if ($is_id <= 0 || $kategori_id <= 0 || $is_ad === '' || $fiyat <= 0) {
                throw new Exception('Geçersiz iş bilgisi.');
            }
            $stmt = $db->prepare('UPDATE isler SET kategori = ?, ad = ?, fiyat = ? WHERE id = ?');
            $stmt->execute([$kategori_id, $is_ad, $fiyat, $is_id]);
            $message = 'İş güncellendi.';
        } elseif ($action === 'delete_job') {
            $is_id = intval($_POST['is_id'] ?? 0);
            if ($is_id <= 0) {
                throw new Exception('Geçersiz iş seçildi.');
            }
            $db->prepare('DELETE FROM yapilacaklar WHERE is_id = ?')->execute([$is_id]);
            $stmt = $db->prepare('DELETE FROM isler WHERE id = ?');
            $stmt->execute([$is_id]);
            $message = 'İş silindi.';
        } elseif ($action === 'update_vehicle') {
            $arac_id = intval($_POST['arac_id'] ?? 0);
            $marka_model = trim($_POST['marka_model'] ?? '');
            $plaka = trim($_POST['plaka'] ?? '');
            $durum_id = intval($_POST['durum_id'] ?? 0);
            $calisan_id = intval($_POST['calisan_id'] ?? 0);
            if ($arac_id <= 0 || $marka_model === '' || $plaka === '' || $durum_id <= 0) {
                throw new Exception('Geçersiz araç bilgisi.');
            }
            $stmt = $db->prepare('UPDATE araclar SET marka_model = ?, plaka = ?, durum_id = ?, calisan_id = ? WHERE id = ?');
            $stmt->execute([$marka_model, $plaka, $durum_id, $calisan_id > 0 ? $calisan_id : null, $arac_id]);
            $message = 'Araç bilgileri güncellendi.';
        } elseif ($action === 'delete_vehicle') {
            $arac_id = intval($_POST['arac_id'] ?? 0);
            if ($arac_id <= 0) {
                throw new Exception('Geçersiz araç seçildi.');
            }
            $db->prepare('DELETE FROM yapilacaklar WHERE arac_id = ?')->execute([$arac_id]);
            $db->prepare('DELETE FROM araclar WHERE id = ?')->execute([$arac_id]);
            $message = 'Araç silindi.';
        } elseif ($action === 'add_employee') {
            $ad = trim($_POST['ad'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $sifre = trim($_POST['sifre'] ?? '');
            $rol = trim($_POST['rol'] ?? 'calisan');
            if ($ad === '' || $email === '' || $sifre === '') {
                throw new Exception('Ad, e-posta ve şifre gerekli.');
            }
            $hash = password_hash($sifre, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO calisanlar (ad, email, sifre, rol) VALUES (?, ?, ?, ?)');
            $stmt->execute([$ad, $email, $hash, $rol]);
            $message = 'Çalışan eklendi.';
        } elseif ($action === 'update_employee') {
            $employee_id = intval($_POST['employee_id'] ?? 0);
            $ad = trim($_POST['ad'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $rol = trim($_POST['rol'] ?? 'calisan');
            if ($employee_id <= 0 || $ad === '' || $email === '') {
                throw new Exception('Geçersiz çalışan bilgisi.');
            }
            $stmt = $db->prepare('UPDATE calisanlar SET ad = ?, email = ?, rol = ? WHERE id = ?');
            $stmt->execute([$ad, $email, $rol, $employee_id]);
            $message = 'Çalışan bilgileri güncellendi.';
        } elseif ($action === 'delete_employee') {
            $employee_id = intval($_POST['employee_id'] ?? 0);
            if ($employee_id <= 0) {
                throw new Exception('Geçersiz çalışan seçildi.');
            }
            if ($employee_id === $calisan['id']) {
                throw new Exception('Kendinizi silemezsiniz.');
            }
            $stmt = $db->prepare('UPDATE araclar SET calisan_id = NULL WHERE calisan_id = ?');
            $stmt->execute([$employee_id]);
            $stmt = $db->prepare('DELETE FROM calisanlar WHERE id = ?');
            $stmt->execute([$employee_id]);
            $message = 'Çalışan silindi.';
        } elseif ($action === 'add_part') {
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            $part_ad = trim($_POST['part_ad'] ?? '');
            $fiyat = trim($_POST['fiyat'] ?? '');
            
            if ($part_ad === '') {
                throw new Exception('Parça adı boş olamaz.');
            }
            if ($kategori_id <= 0) {
                throw new Exception('Lütfen parça kategorisi seçin.');
            }
            if ($fiyat === '') {
                throw new Exception('Parça fiyatı yazılmadan ekleme yapılamaz.');
            }
            $fiyat_val = intval($fiyat);
            if ($fiyat_val <= 0) {
                throw new Exception('Parça fiyatı sıfırdan büyük olmalıdır.');
            }
            
            $stmt = $db->prepare('INSERT INTO parcalar (ad, fiyat, kategori_id) VALUES (?, ?, ?)');
            $stmt->execute([$part_ad, $fiyat_val, $kategori_id]);
            $message = 'Parça eklendi.';
        } elseif ($action === 'update_part') {
            $part_id = intval($_POST['part_id'] ?? 0);
            $kategori_id = intval($_POST['kategori_id'] ?? 0);
            $part_ad = trim($_POST['part_ad'] ?? '');
            $fiyat = trim($_POST['fiyat'] ?? '');
            
            if ($part_id <= 0 || $part_ad === '' || $kategori_id <= 0) {
                throw new Exception('Geçersiz parça bilgileri.');
            }
            if ($fiyat === '') {
                throw new Exception('Parça fiyatı yazılmadan güncelleme yapılamaz.');
            }
            $fiyat_val = intval($fiyat);
            if ($fiyat_val <= 0) {
                throw new Exception('Parça fiyatı sıfırdan büyük olmalıdır.');
            }
            
            $stmt = $db->prepare('UPDATE parcalar SET ad = ?, fiyat = ?, kategori_id = ? WHERE id = ?');
            $stmt->execute([$part_ad, $fiyat_val, $kategori_id, $part_id]);
            $message = 'Parça güncellendi.';
        } elseif ($action === 'delete_part') {
            $part_id = intval($_POST['part_id'] ?? 0);
            if ($part_id <= 0) {
                throw new Exception('Geçersiz parça seçildi.');
            }
            $db->prepare('DELETE FROM arac_parcalar WHERE parca_id = ?')->execute([$part_id]);
            $stmt = $db->prepare('DELETE FROM parcalar WHERE id = ?');
            $stmt->execute([$part_id]);
            $message = 'Parça silindi.';
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$durumlar = $db->query('SELECT id, ad FROM durumlar ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$kategoriler = $db->query('SELECT id, ad FROM kategoriler ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$isler = $db->query('SELECT i.id, i.ad, i.fiyat, i.kategori, k.ad AS kategori_adi FROM isler i LEFT JOIN kategoriler k ON i.kategori = k.id ORDER BY i.kategori, i.ad')->fetchAll(PDO::FETCH_ASSOC);
$araclar = $db->query(
    'SELECT a.id, a.marka_model, a.plaka, a.durum_id, a.calisan_id, m.ad AS musteri_ad, d.ad AS durum, c.ad AS calisan_ad
     FROM araclar a
     LEFT JOIN musteriler m ON a.musteri_id = m.id
     LEFT JOIN durumlar d ON a.durum_id = d.id
     LEFT JOIN calisanlar c ON a.calisan_id = c.id
     ORDER BY a.id DESC'
)->fetchAll(PDO::FETCH_ASSOC);
$calisanlar = $db->query('SELECT id, ad, email, rol FROM calisanlar ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$parca_kategoriler = $db->query('SELECT id, ad FROM parca_kategoriler ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$parcalar_liste = $db->query('SELECT p.id, p.ad, p.fiyat, p.kategori_id, pk.ad AS kategori_adi FROM parcalar p LEFT JOIN parca_kategoriler pk ON p.kategori_id = pk.id ORDER BY p.kategori_id, p.ad')->fetchAll(PDO::FETCH_ASSOC);

function selectedRole($value, $current)
{
    return $value === $current ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Düzenle</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav>
        <h1>Oto-Servis Modülü</h1>
        <ul>
            <li><a href="isler.php">İşler</a></li>
            <li><a href="musteri.php">Müşteri Ekle</a></li>
            <li><a href="gecmis.php">Geçmiş</a></li>
            <li><a href="duzenle.php" class="active">Düzenle</a></li>
            <li><a href="cikis.php">Çıkış</a></li>
        </ul>
        <?php if (!empty($calisan['ad'])): ?>
            <p class="calisan-bilgi">Giriş yapan: <?php echo htmlspecialchars($calisan['ad'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </nav>
    <div class="panel">
        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="section-card">
            <h2>Kategoriler</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Ad</th><th>Güncelle</th><th>Sil</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategoriler as $kategori): ?>
                            <tr>
                                <form method="post">
                                    <td><?php echo $kategori['id']; ?></td>
                                    <td><input type="text" name="kategori_ad" value="<?php echo htmlspecialchars($kategori['ad'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td>
                                        <input type="hidden" name="action" value="update_category">
                                        <input type="hidden" name="kategori_id" value="<?php echo $kategori['id']; ?>">
                                        <button type="submit" class="button-primary">Güncelle</button>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="delete_category">
                                        <input type="hidden" name="kategori_id" value="<?php echo $kategori['id']; ?>">
                                        <button type="submit" class="button-danger" onclick="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">Sil</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <form method="post">
                                <td>Yeni</td>
                                <td><input type="text" name="kategori_ad" placeholder="Yeni kategori adı"></td>
                                <td colspan="2">
                                    <input type="hidden" name="action" value="add_category">
                                    <button type="submit" class="button-primary">Kategori Ekle</button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card">
            <h2>İşler</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Kategori</th><th>Ad</th><th>Fiyat</th><th>Güncelle</th><th>Sil</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($isler as $is): ?>
                            <tr>
                                <form method="post">
                                    <td><?php echo $is['id']; ?></td>
                                    <td>
                                        <select name="kategori_id">
                                            <?php foreach ($kategoriler as $kategori): ?>
                                                <option value="<?php echo $kategori['id']; ?>" <?php echo $kategori['id'] == $is['kategori'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($kategori['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="text" name="is_ad" value="<?php echo htmlspecialchars($is['ad'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td><input type="number" min="0" name="fiyat" value="<?php echo htmlspecialchars($is['fiyat'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td>
                                        <input type="hidden" name="action" value="update_job">
                                        <input type="hidden" name="is_id" value="<?php echo $is['id']; ?>">
                                        <button type="submit" class="button-primary">Güncelle</button>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="delete_job">
                                        <input type="hidden" name="is_id" value="<?php echo $is['id']; ?>">
                                        <button type="submit" class="button-danger" onclick="return confirm('Bu işi silmek istediğinize emin misiniz?');">Sil</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <form method="post">
                                <td>Yeni</td>
                                <td>
                                    <select name="kategori_id">
                                        <option value="">Kategori seç</option>
                                        <?php foreach ($kategoriler as $kategori): ?>
                                            <option value="<?php echo $kategori['id']; ?>"><?php echo htmlspecialchars($kategori['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="text" name="is_ad" placeholder="İş adı"></td>
                                <td><input type="number" min="0" name="fiyat" placeholder="Fiyat"></td>
                                <td colspan="2">
                                    <input type="hidden" name="action" value="add_job">
                                    <button type="submit" class="button-primary">İş Ekle</button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card">
            <h2>Araçlar</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Marka/Model</th><th>Plaka</th><th>Müşteri</th><th>Durum</th><th>Çalışan</th><th>Güncelle</th><th>Sil</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($araclar as $arac): ?>
                            <tr>
                                <form method="post">
                                    <td><?php echo $arac['id']; ?></td>
                                    <td><input type="text" name="marka_model" value="<?php echo htmlspecialchars($arac['marka_model'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td><input type="text" name="plaka" value="<?php echo htmlspecialchars($arac['plaka'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td><?php echo htmlspecialchars($arac['musteri_ad'] ?? 'Bilinmiyor', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <select name="durum_id">
                                            <?php foreach ($durumlar as $durum): ?>
                                                <option value="<?php echo $durum['id']; ?>" <?php echo $durum['id'] === intval($arac['durum_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($durum['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="calisan_id">
                                            <option value="0">Atanmamış</option>
                                            <?php foreach ($calisanlar as $c): ?>
                                                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] === intval($arac['calisan_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="update_vehicle">
                                        <input type="hidden" name="arac_id" value="<?php echo $arac['id']; ?>">
                                        <button type="submit" class="button-primary">Güncelle</button>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="delete_vehicle">
                                        <input type="hidden" name="arac_id" value="<?php echo $arac['id']; ?>">
                                        <button type="submit" class="button-danger" onclick="return confirm('Bu aracı silmek istediğinize emin misiniz?');">Sil</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card">
            <h2>Çalışanlar</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Ad</th><th>E-posta</th><th>Rol</th><th>Güncelle</th><th>Sil</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($calisanlar as $personel): ?>
                            <tr>
                                <form method="post">
                                    <td><?php echo $personel['id']; ?></td>
                                    <td><input type="text" name="ad" value="<?php echo htmlspecialchars($personel['ad'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td><input type="email" name="email" value="<?php echo htmlspecialchars($personel['email'], ENT_QUOTES, 'UTF-8'); ?>"></td>
                                    <td>
                                        <select name="rol">
                                            <option value="calisan" <?php echo selectedRole('calisan', $personel['rol']); ?>>Çalışan</option>
                                            <option value="usta" <?php echo selectedRole('usta', $personel['rol']); ?>>Usta</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="update_employee">
                                        <input type="hidden" name="employee_id" value="<?php echo $personel['id']; ?>">
                                        <button type="submit" class="button-primary">Güncelle</button>
                                    </td>
                                    <td>
                                        <?php if ($personel['id'] !== $calisan['id']): ?>
                                            <input type="hidden" name="action" value="delete_employee">
                                            <input type="hidden" name="employee_id" value="<?php echo $personel['id']; ?>">
                                            <button type="submit" class="button-danger" onclick="return confirm('Bu çalışanı silmek istediğinize emin misiniz?');">Sil</button>
                                        <?php else: ?>
                                            <span style="color:#6c757d;">Kendi hesabın</span>
                                        <?php endif; ?>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <form method="post">
                                <td>Yeni</td>
                                <td><input type="text" name="ad" placeholder="Ad" required></td>
                                <td><input type="email" name="email" placeholder="E-posta" required></td>
                                <td>
                                    <select name="rol">
                                        <option value="calisan">Çalışan</option>
                                        <option value="usta">Usta</option>
                                    </select>
                                </td>
                                <td colspan="2">
                                    <input type="hidden" name="action" value="add_employee">
                                    <input type="password" name="sifre" placeholder="Şifre" required>
                                    <button type="submit" class="button-primary">Çalışan Ekle</button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card">
            <h2>Yedek Parça Kataloğu</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Kategori</th><th>Parça Adı</th><th>Fiyat</th><th>Güncelle</th><th>Sil</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parcalar_liste as $part): ?>
                            <tr>
                                <form method="post">
                                    <td><?php echo $part['id']; ?></td>
                                    <td>
                                        <select name="kategori_id" required>
                                            <?php foreach ($parca_kategoriler as $pcat): ?>
                                                <option value="<?php echo $pcat['id']; ?>" <?php echo $pcat['id'] == $part['kategori_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($pcat['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="text" name="part_ad" value="<?php echo htmlspecialchars($part['ad'], ENT_QUOTES, 'UTF-8'); ?>" required></td>
                                    <td><input type="number" min="1" name="fiyat" value="<?php echo htmlspecialchars($part['fiyat'], ENT_QUOTES, 'UTF-8'); ?>" required></td>
                                    <td>
                                        <input type="hidden" name="action" value="update_part">
                                        <input type="hidden" name="part_id" value="<?php echo $part['id']; ?>">
                                        <button type="submit" class="button-primary">Güncelle</button>
                                    </td>
                                    <td>
                                        <input type="hidden" name="action" value="delete_part">
                                        <input type="hidden" name="part_id" value="<?php echo $part['id']; ?>">
                                        <button type="submit" class="button-danger" onclick="return confirm('Bu parçayı silmek istediğinize emin misiniz?');">Sil</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <form method="post">
                                <td>Yeni</td>
                                <td>
                                    <select name="kategori_id" required>
                                        <option value="">Kategori seç</option>
                                        <?php foreach ($parca_kategoriler as $pcat): ?>
                                            <option value="<?php echo $pcat['id']; ?>"><?php echo htmlspecialchars($pcat['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="text" name="part_ad" placeholder="Parça adı" required></td>
                                <td><input type="number" min="1" name="fiyat" placeholder="Fiyat (Zorunlu)" required></td>
                                <td colspan="2">
                                    <input type="hidden" name="action" value="add_part">
                                    <button type="submit" class="button-primary">Parça Ekle</button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
