<?php
session_start();
include 'db.php';

// Güvenlik Duvarı
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php"); exit();
}

// ODA İŞLEMLERİ (Admin.php en üst kısım)
if (isset($_POST['add_room'])) {
    $n = $_POST['name'];
    $p = $_POST['price'];
    // Resim linkini alıyoruz, boşsa varsayılanı atıyoruz
    $img = !empty($_POST['image_url']) ? $_POST['image_url'] : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80';
    
    // Veritabanına image_url sütununu da ekleyerek kaydediyoruz
    $stmt = $conn->prepare("INSERT INTO rooms (name, price, image_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $n, $p, $img);
    $stmt->execute();
}

// MANUEL REZERVASYON
if (isset($_POST['manual_book'])) {
    $uid = $_POST['user_id']; $rn = $_POST['rname']; $in = $_POST['in']; $out = $_POST['out']; $pr = $_POST['pr'];
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_name, check_in, check_out, total_price) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssd", $uid, $rn, $in, $out, $pr);
    $stmt->execute();
    $msg = "Rezervasyon fişi kesildi!";
}

include 'header.php';
?>

<div class="container">
    <div style="text-align:center; margin-bottom:40px;">
        <i class="fa-solid fa-user-secret" style="font-size: 3rem; color: #f1c40f;"></i>
        <h1 style="margin:10px 0;">Yönetim Paneli</h1>
        <p style="color:#777;">Sistemin bütün anahtarları sende.</p>
    </div>

    <?php if(isset($msg)): ?>
        <div style="background:#d4edda; color:#155724; padding:15px; border-radius:10px; margin-bottom:20px;">
            <i class="fa-solid fa-check"></i> <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
        
       <div class="admin-card">
            <h3><i class="fa-solid fa-plus-circle"></i> Yeni Oda Ekle</h3>
            <form method="POST">
                <label><i class="fa-solid fa-tag"></i> Oda Adı</label>
                <input type="text" name="name" placeholder="Örn: King Suite" required>
                
                <label><i class="fa-solid fa-lira-sign"></i> Gecelik Fiyat</label>
                <input type="number" name="price" placeholder="Örn: 5000" required>

                <label><i class="fa-solid fa-image"></i> Resim Linki (Opsiyonel)</label>
                <input type="text" name="image_url" placeholder="https://..." value="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80">
                
                <button type="submit" name="add_room" style="background:#27ae60;">
                    <i class="fa-solid fa-save"></i> Odayı Kaydet
                </button>
            </form>
        </div>

        <div class="admin-card" style="background:#f8f9fa;">
            <h3><i class="fa-solid fa-pen-nib"></i> Manuel Rezervasyon</h3>
            <form method="POST">
                <label>Müşteri Seç</label>
                <select name="user_id">
                    <?php $uu = $conn->query("SELECT * FROM users WHERE role='user'"); while($u = $uu->fetch_assoc()): ?>
                        <option value="<?php echo $u['id']; ?>"><?php echo $u['username']; ?> (<?php echo $u['email']; ?>)</option>
                    <?php endwhile; ?>
                </select>
                
                <input type="text" name="rname" placeholder="Oda Adı" required>
                
                <div style="display:flex; gap:10px;">
                    <input type="date" name="in" required>
                    <input type="date" name="out" required>
                </div>
                
                <input type="number" name="pr" placeholder="Anlaşılan Fiyat (TL)" required>
                
                <button type="submit" name="manual_book" style="background:#8e44ad;">
                    <i class="fa-solid fa-check-double"></i> Fişi Kes
                </button>
            </form>
        </div>
    </div>

    <h3 style="margin-top:40px;"><i class="fa-solid fa-list"></i> Mevcut Oda Listesi</h3>
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Oda Bilgisi</th>
                <th>Fiyatlandırma</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php $rr = $conn->query("SELECT * FROM rooms"); while($r = $rr->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $r['id']; ?></td>
                <td>
                    <strong><i class="fa-solid fa-bed icon-box"></i> <?php echo $r['name']; ?></strong>
                </td>
                <td>
                    <span class="badge badge-price"><?php echo $r['price']; ?> ₺</span>
                </td>
                <td>
                    <a href="admin.php?del=<?php echo $r['id']; ?>" onclick="return confirm('Silmek istediğine emin misin?')" style="color:#e74c3c; text-decoration:none; font-weight:bold;">
                        <i class="fa-solid fa-trash"></i> Sil
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>