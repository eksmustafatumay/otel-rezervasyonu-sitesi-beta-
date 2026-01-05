<?php
// fix_admin.php
include 'db.php';

// 1. Eski admin varsa silelim (temiz sayfa)
$conn->query("DELETE FROM users WHERE email='admin@hotel.com'");

// 2. Yeni şifreyi senin sunucunda hashleyelim
$pass = password_hash("1234", PASSWORD_DEFAULT);

// 3. Admini yeniden oluşturalım
$sql = "INSERT INTO users (username, email, password, role) VALUES ('Big Boss', 'admin@hotel.com', '$pass', 'admin')";

if ($conn->query($sql)) {
    echo "<h1>✅ Admin Resetlendi!</h1>";
    echo "<p>Artık giriş yapabilirsin. <br>Email: admin@hotel.com <br>Şifre: 1234</p>";
    echo "<a href='login.php'>Giriş Yapmaya Git</a>";
} else {
    echo "Hata: " . $conn->error;
}
?>