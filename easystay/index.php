<?php 
include 'db.php'; 
include 'header.php';
$rooms = $conn->query("SELECT * FROM rooms WHERE status='active'");
?>

<div class="container">
    <div style="text-align:center; padding: 20px 0 40px;">
        <h1 style="font-size: 2.5rem; color: #2c3e50;">Hoş Geldin, <span style="color:#f1c40f;">Yıldız</span> Sensin.</h1>
        <p style="color:#777; font-size:1.1rem;">Lüksün ve konforun buluştuğu nokta.</p>
    </div>
    
   <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 50px;">
        <?php while($r = $rooms->fetch_assoc()): ?>
        <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 10px 20px rgba(0,0,0,0.05); transition:transform 0.3s;">
            <div style="height:200px; overflow:hidden;">
                <img src="<?php echo $r['image_url']; ?>" alt="<?php echo $r['name']; ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="padding:20px;">
                <h3 style="margin:0 0 10px; color:#2c3e50;">
                    <i class="fa-solid fa-star" style="color:#f1c40f; font-size:0.8em;"></i> <?php echo $r['name']; ?>
                </h3>
                <p style="color:#777; font-size:0.9em; margin-bottom:15px;">Ultra lüks yatak, deniz manzarası ve sınırsız Wi-Fi keyfi.</p>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="badge badge-price" style="font-size:1rem;"><?php echo $r['price']; ?> ₺</span>
                    <span style="font-size:0.8em; color:#aaa;">/ Gece</span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="admin-card" style="border-left: 5px solid #27ae60;">
        <h2 style="margin-top:0;"><i class="fa-solid fa-calendar-check icon-box"></i> Rezervasyon Yap</h2>
        <p style="color:#666; margin-bottom:20px;">Hayalindeki tatil bir tık uzakta.</p>
        
        <form action="book.php" method="POST">
            <?php $rooms->data_seek(0); // Döngüyü başa sar ?>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div style="grid-column: span 2;">
                    <label style="font-weight:600; color:#555;"><i class="fa-solid fa-bed"></i> Odanı Seç</label>
                    <select name="room_data" required style="background:#f9f9f9;">
                        <option value="">Seçim Yapınız...</option>
                        <?php while($r = $rooms->fetch_assoc()): ?>
                            <option value="<?php echo $r['name'].'|'.$r['price']; ?>">
                                <?php echo $r['name']; ?> (<?php echo $r['price']; ?> TL)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label style="font-weight:600; color:#555;"><i class="fa-solid fa-calendar-plus"></i> Giriş Tarihi</label>
                    <input type="date" name="check_in" required style="background:#f9f9f9;">
                </div>

                <div>
                    <label style="font-weight:600; color:#555;"><i class="fa-solid fa-calendar-minus"></i> Çıkış Tarihi</label>
                    <input type="date" name="check_out" required style="background:#f9f9f9;">
                </div>
            </div>

            <div style="margin-top:20px;">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button type="submit" style="background:#27ae60; padding:18px; font-size:1.1rem;">
                        REZERVASYONU TAMAMLA <i class="fa-solid fa-arrow-right"></i>
                    </button>
                <?php else: ?>
                    <div style="background:#fff3cd; color:#856404; padding:15px; text-align:center; border-radius:10px; font-weight:bold;">
                        <i class="fa-solid fa-lock"></i> Rezervasyon yapmak için <a href="login.php" style="color:#856404; text-decoration:underline;">Giriş Yapmalısın</a>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>