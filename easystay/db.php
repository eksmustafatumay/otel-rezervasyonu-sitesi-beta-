<?php
// db.php - DEBUG MODE ON 🔴
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = ""; // XAMPP'te genelde boştur. MAMP kullanıyorsan 'root' olabilir.
$db   = "otel_db";

// Bağlantıyı dene
$conn = new mysqli($host, $user, $pass, $db);

// Hata varsa ekrana bas
if ($conn->connect_error) {
    die("<h1>BAĞLANTI HATASI:</h1> " . $conn->connect_error . "<br><br>Veritabanı adı, kullanıcı adı veya şifre yanlış olabilir homie.");
}

// Türkçe karakter ayarı
$conn->set_charset("utf8");

// Eğer buraya kadar geldiyse bağlantı başarılıdır
// echo "Bağlantı başarılı (Test amaçlı, bu yazıyı sonra sil)"; 
?>