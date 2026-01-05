-- 1. Veritabanını oluşturuyoruz (Eğer sunucuda yoksa hata vermesin diye IF NOT EXISTS)
CREATE DATABASE IF NOT EXISTS otel_db;

-- 2. İşlemleri bu veritabanı içinde yapacağız
USE otel_db;

-- 3. Temiz kurulum için eski tabloları siliyoruz (Çakışma olmasın)
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

-- 4. KULLANICILAR TABLOSU (Users)
-- Role sütunu 'admin' ve 'user' ayrımı yapar.
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Her kullanıcıya özel benzersiz numara
    username VARCHAR(50) NOT NULL,     -- Kullanıcı adı
    email VARCHAR(100) NOT NULL UNIQUE, -- Email adresi (Tekrar edemez)
    password VARCHAR(255) NOT NULL,    -- Şifreler hashlenerek (kriptolu) saklanır
    role ENUM('admin', 'user') DEFAULT 'user', -- Yetki seviyesi
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Kayıt olma tarihi
);

-- 5. ODALAR TABLOSU (Rooms)
-- Resim linklerini (image_url) artık veritabanında tutuyoruz.
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,        -- Odanın adı (Örn: King Suite)
    price DECIMAL(10,2) NOT NULL,      -- Fiyat (Kuruşlu olabilir)
    image_url VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80', -- Varsayılan resim
    status ENUM('active', 'maintenance') DEFAULT 'active' -- Odanın durumu
);

-- 6. REZERVASYONLAR TABLOSU (Bookings)
-- Foreign Key ile User tablosuna bağlanıyoruz.
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,              -- Rezervasyonu kim yaptı? (Users tablosuna bağlı)
    room_name VARCHAR(100) NOT NULL,   -- Hangi odayı kiraladı?
    check_in DATE NOT NULL,            -- Giriş tarihi
    check_out DATE NOT NULL,           -- Çıkış tarihi
    total_price DECIMAL(10,2) NOT NULL,-- Toplam tutar
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE -- Kullanıcı silinirse rezervasyonları da silinsin
);

-- 7. ÖRNEK VERİLER (Seed Data)
-- Admin Hesabı (Şifre: 1234 - Hashlenmiş hali)
INSERT INTO users (username, email, password, role) 
VALUES ('Big Boss', 'admin@hotel.com', '$2y$10$ae.J.r.u.p.w.z.y.x.1.u.5.t.k.l.e.m.n.o.p.q.r.s.t.u', 'admin');

-- Örnek Odalar (Sabit Resim Linkleriyle)
INSERT INTO rooms (name, price, image_url) VALUES 
('Ekonomik Oda', 1500, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80'), 
('Deluxe Manzaralı', 3000, 'https://images.unsplash.com/photo-1590490360182-c33d57733527?auto=format&fit=crop&w=800&q=80'), 
('King Suite', 7500, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80');