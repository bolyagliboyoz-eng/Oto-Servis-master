<?php
include 'auth.php';

$calisan = calisan_bilgisi();

$kategoriler = $db->prepare("SELECT * FROM kategoriler ORDER BY id");
$kategoriler->execute();

$isler = $db->prepare("SELECT * FROM isler ORDER BY kategori, ad");
$isler->execute();
$isler_list = $isler->fetchAll(PDO::FETCH_ASSOC);

$markalar = $db->prepare("SELECT * FROM markalar ORDER BY ad ASC");
$markalar->execute();
$markalar_list = $markalar->fetchAll(PDO::FETCH_ASSOC);

$modeller = $db->prepare("SELECT m.*, k.ad AS marka_ad FROM modeller m LEFT JOIN markalar k ON k.id = m.marka_id ORDER BY k.ad ASC, m.motor_hacmi ASC, m.ad ASC");
$modeller->execute();
$modeller_list = $modeller->fetchAll(PDO::FETCH_ASSOC);

$part_categories = $db->query("SELECT * FROM parca_kategoriler ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$parts_list = $db->query("SELECT p.*, pk.ad AS kategori_ad FROM parcalar p LEFT JOIN parca_kategoriler pk ON p.kategori_id = pk.id ORDER BY p.kategori_id, p.ad")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri ve İşlem Ekleme</title>
    <link rel="stylesheet" href="musteri.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="musteri_form.css?v=<?php echo time(); ?>">
    <script src="musteri.js?v=<?php echo time(); ?>" defer></script>
</head>
<body>
    <nav>
        <h1>Oto-Servis Modülü</h1>
        <ul>
            <li><a href="isler.php">İşler</a></li>
            <li><a href="musteri.php" class="active">Müşteri Ekle</a></li>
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
    
    <h1>Müşteri ve İşlem Kaydı</h1>
    
    <section>
        <form action="musteri_ekle.php" method="post" style="max-width: 900px; flex: 2;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="ad"><strong>Ad Soyad:</strong></label>
                    <input type="text" id="ad" name="ad" required>
                </div>

                <div class="form-group">
                    <label for="email"><strong>E-posta Adresi:</strong></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="telefon"><strong>Telefon Numarası:</strong></label>
                    <input type="tel" id="telefon" name="telefon" required>
                </div>

                <div class="form-group">
                    <label for="plaka"><strong>Plaka:</strong></label>
                    <input type="text" id="plaka" name="plaka" placeholder="34AAA000" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 10px;">
                <div class="form-group">
                    <label for="marka_id"><strong>Araç Markası:</strong></label>
                    <select id="marka_id" name="marka_id" required>
                        <option value="">Marka seçin</option>
                        <?php foreach ($markalar_list as $marka): ?>
                            <option value="<?php echo $marka['id']; ?>"><?php echo htmlspecialchars($marka['ad'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="model_id"><strong>Araç Modeli:</strong></label>
                    <select id="model_id" name="model_id" required disabled>
                        <option value="">Önce marka seçin</option>
                        <?php foreach ($modeller_list as $model): ?>
                            <option value="<?php echo $model['id']; ?>" data-marka-id="<?php echo $model['marka_id']; ?>" data-motor-hacmi="<?php echo $model['motor_hacmi']; ?>">
                                <?php echo htmlspecialchars($model['ad'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <input type="hidden" id="marka_model" name="marka_model" value="">
            
            <div class="form-group" style="margin-top: 10px;">
                <label for="arac"><strong>Aracın Hasar/Şikayet Detayı:</strong></label>
                <input type="text" id="arac" name="arac" placeholder="Örn: Ön takımdan ses geliyor, periyodik bakım yapılacak" required>
            </div>

            <!-- İşlemler ve Parçalar Seçim Grubu - Yan Yana Düzen -->
            <div class="selection-side-by-side" style="margin-top: 25px;">
                <!-- Sol Kolon: Yapılacak İşler -->
                <div class="selection-column">
                    <h3 style="font-size: 1.25rem; border-bottom: 1px solid var(--border); padding-bottom: 8px;">Yapılacak İşlemler</h3>
                    <p class="kategori-aciklama" style="margin-bottom: 15px;">Lütfen kategorilere göre yapılacak işlemleri işaretleyin:</p>
                    
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <?php foreach ($kategoriler as $kategori): ?>
                            <div class="kategori-section">
                                <input type="radio" name="kategori_sec" id="kat-<?php echo $kategori['id']; ?>" value="<?php echo $kategori['id']; ?>" class="kategori-radio">
                                <label for="kat-<?php echo $kategori['id']; ?>">📁 <?php echo htmlspecialchars($kategori['ad'], ENT_QUOTES, 'UTF-8'); ?></label>
                                
                                <div class="isler-container">
                                    <?php 
                                    $kategori_isleri = array_filter($isler_list, function($is) use ($kategori) {
                                        return $is['kategori'] == $kategori['id'];
                                    });
                                    ?>
                                    <?php if (count($kategori_isleri) > 0): ?>
                                        <?php foreach ($kategori_isleri as $is): ?>
                                            <div class="is-item">
                                                <input type="checkbox" name="selected_jobs[]" value="<?php echo $is['id']; ?>" id="is-<?php echo $is['id']; ?>" class="is-checkbox" data-fiyat="<?php echo $is['fiyat']; ?>" data-ad="<?php echo htmlspecialchars($is['ad'], ENT_QUOTES, 'UTF-8'); ?>" data-kategori="<?php echo htmlspecialchars($kategori['ad'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <label for="is-<?php echo $is['id']; ?>"><?php echo htmlspecialchars($is['ad'], ENT_QUOTES, 'UTF-8'); ?> - <span class="fiyat"><?php echo $is['fiyat']; ?>₺</span></label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="is-item">
                                            <p class="bos-kategori">Bu kategoride iş bulunmamaktadır.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Özel İşlem Ekleme -->
                    <div style="margin-top: 18px; border-top: 1px dashed var(--border); padding-top: 14px;">
                        <button type="button" id="ozel-is-ekle-btn" class="btn-ozel-ekle">
                            ➕ Özel İşlem Ekle
                        </button>
                        <div id="ozel-isler-container" style="display: flex; flex-direction: column; gap: 8px; margin-top: 10px;"></div>
                    </div>
                </div>

                <!-- Sağ Kolon: Kullanılacak Yedek Parçalar -->
                <div class="selection-column">
                    <h3 style="font-size: 1.25rem; border-bottom: 1px solid var(--border); padding-bottom: 8px;">Kullanılacak Yedek Parçalar</h3>
                    <p class="kategori-aciklama" style="margin-bottom: 15px;">Kategori seçip parça listesinden parçaları ekleyin:</p>

                    <!-- Parça Arama / Filtreleme -->
                    <div class="parca-arama-wrapper">
                        <input type="text" id="parca_arama" placeholder="🔍 Parça ara..." autocomplete="off"
                            style="background: rgba(0,0,0,0.2); border: 1px solid var(--border); color: var(--text); border-radius: var(--radius-sm); padding: 10px 14px; width: 100%; margin-bottom: 10px; font-size: 0.9rem; outline: none;">
                    </div>

                    <!-- Parça Listesi (Kategorilere Göre, Her Birinde + Butonu) -->
                    <div id="parca-kategori-listesi" style="display: flex; flex-direction: column; gap: 10px; max-height: 380px; overflow-y: auto; padding-right: 4px;">
                        <?php foreach ($part_categories as $pcat): ?>
                            <?php 
                            $kategori_parcalari = array_filter($parts_list, function($part) use ($pcat) {
                                return $part['kategori_id'] == $pcat['id'];
                            });
                            if (empty($kategori_parcalari)) continue;
                            ?>
                            <div class="parca-kategori-grup" data-kategori-id="<?php echo $pcat['id']; ?>">
                                <div class="parca-kategori-baslik">🔧 <?php echo htmlspecialchars($pcat['ad'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="parca-kategori-items">
                                    <?php foreach ($kategori_parcalari as $part): ?>
                                        <div class="parca-list-item" 
                                             data-part-id="<?php echo $part['id']; ?>"
                                             data-part-ad="<?php echo htmlspecialchars($part['ad'], ENT_QUOTES, 'UTF-8'); ?>"
                                             data-kategori-ad="<?php echo htmlspecialchars($pcat['ad'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="parca-ad"><?php echo htmlspecialchars($part['ad'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <button type="button" class="parca-ekle-btn" title="Ekle">＋</button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Seçilen Parçalar Listesi ve Fiyat Giriş Alanları -->
                    <div class="selected-parts-input-list" id="selected-parts-inputs-container" style="display: none; margin-top: 18px; border-top: 1px dashed var(--border); padding-top: 14px;">
                        <h4 style="font-size: 1rem; color: var(--text); margin-bottom: 12px;">Eklenen Parçalar ve Fiyatları</h4>
                        <div id="parts-input-rows" style="display: flex; flex-direction: column; gap: 10px;"></div>
                    </div>
                </div>
            </div>

            <input type="submit" value="Müşteri ve İşlemleri Ekle" class="eklebtn" style="margin-top: 30px;">
        </form>

        <!-- Seçili İşlemler ve Fiyat Hesaplama Kartı -->
        <div class="secili-isler" id="secili-isler-container" style="display: none; position: sticky; top: 100px; flex: 0.9;">
            <h3>✓ Seçili İşlemler ve Yedek Parçalar</h3>
            <div id="secili-isler-list"></div>
            <div id="secili-ozel-list" style="margin-top: 10px; border-top: 1px dashed rgba(255,255,255,0.08); padding-top: 10px;"></div>
            <div id="secili-parcalar-list" style="margin-top: 10px; border-top: 1px dashed rgba(255, 255, 255, 0.08); padding-top: 10px;"></div>
            <div class="secili-isler-toplam">
                Toplam Tutar: <span id="toplam-fiyat">0</span>₺
            </div>
        </div>
    </section>
</body>
</html>