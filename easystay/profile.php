<?php
include 'db.php';
include 'header.php';

// Güvenlik: Giriş yapmamışsa login'e postala
if (!isset($_SESSION['user_id'])) { 
    echo "<script>window.location='login.php';</script>";
    exit(); 
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Verileri çekelim
$bookings = $conn->query("SELECT * FROM bookings WHERE user_id = $user_id ORDER BY id DESC");
?>

<style>
    .profile-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .profile-header h2 {
        font-size: 2rem;
        margin-bottom: 5px;
        color: #2c3e50;
    }
    .profile-header p {
        color: #7f8c8d;
    }

    /* Tablo Tasarımı - Kart Stili */
    .custom-table {
        width: 100%;
        border-collapse: separate; /* Hücreler bitişik olmasın */
        border-spacing: 0 15px; /* Satırlar arası boşluk (Gap) */
    }
    
    .custom-table thead th {
        text-align: left;
        padding: 0 20px;
        color: #555;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .custom-table tbody tr {
        background: #ffffff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); /* Hafif gölge */
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .custom-table tbody tr:hover {
        transform: translateY(-3px); /* Hoverda yukarı kalksın */
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .custom-table td {
        padding: 25px 20px;
        border: none;
        vertical-align: middle;
        color: #333;
    }

    /* Köşeleri Yuvarlatma İşlemi */
    .custom-table td:first-child {
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }
    .custom-table td:last-child {
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    /* Süslemeler */
    .room-name {
        font-weight: bold;
        font-size: 1.1rem;
        color: #2c3e50;
    }
    .date-badge {
        background: #f8f9fa;
        padding: 5px 10px;
        border-radius: 5px;
        border: 1px solid #eee;
        font-size: 0.9rem;
        color: #555;
    }
    .price-badge {
        background: #e0f2f1;
        color: #00695c;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }
    
    /* İkon renkleri */
    .icon-box {
        color: #3498db;
        margin-right: 8px;
        width: 20px;
        text-align: center;
    }
</style>

<div class="container">
    <div class="profile-header">
        <i class="fa-solid fa-circle-user" style="font-size: 4rem; color: #2c3e50; margin-bottom: 10px;"></i>
        <h2>Selam, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Tour Bus Geçmişin ve Biletlerin Burada</p>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert" style="background:#d4edda; color:#155724; border-left: 5px solid #28a745;">
            <i class="fa-solid fa-check-circle"></i> Rezervasyonun başarıyla alındı kral! Valizleri hazırla.
        </div>
    <?php endif; ?>

    <h3 style="margin-top: 30px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
        <i class="fa-solid fa-clock-rotate-left"></i> Kiralama Geçmişi
    </h3>

    <?php if ($bookings->num_rows > 0): ?>
    
    <div style="overflow-x:auto;"> <table class="custom-table">
            <thead>
                <tr>
                    <th>Oda Bilgisi</th>
                    <th>Giriş Tarihi</th>
                    <th>Çıkış Tarihi</th>
                    <th>Ödenen Tutar</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="room-name">
                            <i class="fa-solid fa-bed icon-box"></i> 
                            <?php echo htmlspecialchars($row['room_name']); ?>
                        </div>
                    </td>

                    <td>
                        <span class="date-badge">
                            <i class="fa-solid fa-calendar-check icon-box" style="color:#27ae60;"></i>
                            <?php echo date("d.m.Y", strtotime($row['check_in'])); ?>
                        </span>
                    </td>

                    <td>
                        <span class="date-badge">
                            <i class="fa-solid fa-calendar-xmark icon-box" style="color:#e74c3c;"></i>
                            <?php echo date("d.m.Y", strtotime($row['check_out'])); ?>
                        </span>
                    </td>

                    <td>
                        <span class="price-badge">
                            <?php echo number_format($row['total_price'], 0, ',', '.'); ?> ₺
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php else: ?>
        <div style="text-align:center; padding: 40px; color: #7f8c8d;">
            <i class="fa-solid fa-ticket" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
            <p>Henüz bir rezervasyonun yok homie.</p>
            <a href="index.php" style="display:inline-block; margin-top:10px; text-decoration:none; color:#3498db; font-weight:bold;">Hemen bir oda kirala &rarr;</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>