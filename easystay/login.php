<?php
include 'db.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if($row['role'] === 'admin') header("Location: admin.php");
            else header("Location: index.php");
            exit();
        } else {
            $err = "Şifre yanlış homie.";
        }
    } else {
        $err = "Kullanıcı bulunamadı.";
    }
}
?>
<div class="container" style="max-width:500px;">
    <h2>🔑 Giriş Yap</h2>
    <?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="E-Posta" required>
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit">Giriş</button>
    </form>
</div>
<?php include 'footer.php'; ?>