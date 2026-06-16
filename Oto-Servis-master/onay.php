<?php
include 'db.php';
if(isset($_GET['id']) && isset($_GET['durum_id'])) {
    $arac_id = intval($_GET['id']);
    $durum_id = intval($_GET['durum_id']);

    // Durumu güncelle
    $update = $db->prepare("UPDATE araclar SET durum_id = ? WHERE id = ?");
    $update->execute([$durum_id, $arac_id]);
    header("Location: tamam.php");
    exit;
}
?>