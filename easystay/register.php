<?php
include 'db.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$u', '$e', '$p', 'user')";
    if ($conn->query($sql)) {
        echo "<script>alert('Kayıt Başarılı! Giriş Yap.'); window.location='login.php';</script>";
    } else {
        $err = "Bu mail zaten kullanılıyor.";
    }
}
?>
<div class="container" style="max-width:500px;">
    <h2>📝 Kayıt Ol</h2>
    <?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Ad Soyad" required>
        <input type="email" name="email" placeholder="E-Posta" required>
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit">Kayıt Ol</button>
    </form>
</div>
<?php include 'footer.php'; ?>