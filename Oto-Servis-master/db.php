<?php
try {
    $db=new PDO('mysql:host=localhost;dbname=otosanayi','root','');
} catch (PDOException $e) {
    echo "Bağlantı hatası: " . $e->getMessage();
}
?>