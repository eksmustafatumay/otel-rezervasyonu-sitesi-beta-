<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$page = basename($_SERVER['PHP_SELF']);
$bg_class = "home-bg"; // Varsayılan

if ($page == 'profile.php') $bg_class = "profile-bg";
if ($page == 'admin.php') $bg_class = "admin-bg";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hotel Gangsta | Lüks Konaklama</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="<?php echo $bg_class; ?>">

<nav class="navbar">
    <div class="logo"><i class="fa-solid fa-hotel"></i> Hotel Gangsta</div>
    <div class="nav-links">
        <a href="index.php" class="<?php echo ($page=='index.php')?'active':''; ?>"><i class="fa-solid fa-house"></i> Ana Sayfa</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="<?php echo ($page=='admin.php')?'active':''; ?>" style="color:#f1c40f;"><i class="fa-solid fa-crown"></i> Admin Paneli</a>
            <?php endif; ?>
            
            <a href="profile.php" class="<?php echo ($page=='profile.php')?'active':''; ?>"><i class="fa-solid fa-user"></i> Profil</a>
            <a href="logout.php" style="color:#e74c3c;"><i class="fa-solid fa-right-from-bracket"></i> Çıkış</a>
        <?php else: ?>
            <a href="login.php">Giriş</a>
            <a href="register.php" style="background:var(--accent); color:#000; padding:5px 15px; border-radius:20px;">Kayıt Ol</a>
        <?php endif; ?>
    </div>
</nav>