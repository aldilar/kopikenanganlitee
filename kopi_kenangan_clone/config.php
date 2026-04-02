<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kopi_kenangan";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

$conn->query("CREATE DATABASE IF NOT EXISTS $db");
$conn->select_db($db);

// Tabel products
$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price INT NOT NULL,
    category VARCHAR(100),
    image_url VARCHAR(255)
)");

// Cek apakah tabel product kosong, jika iya isi dengan data dummy menarik
$res = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $res->fetch_assoc();
if($row['count'] == 0) {
    $conn->query("INSERT INTO products (name, description, price, category, image_url) VALUES 
    ('Kopi Kenangan Mantan', 'Kopi susu sapi murni dengan gula aren asli yang rasanya bikin susah move on.', 19000, 'Kopi', 'https://images.unsplash.com/photo-1550937405-7288bc27732d?auto=format&fit=crop&w=800&q=80'),
    ('Kopi Mantan Menikah', 'Kopi hitam tanpa gula, sepahit melihat dia di pelaminan.', 15000, 'Kopi', 'https://images.unsplash.com/photo-1541167760496-1aa856e7e174?auto=format&fit=crop&w=800&q=80'),
    ('Caramel Macchiato', 'Perpaduan espresso, susu, dan sirup karamel manis yang legit.', 24000, 'Kopi', 'https://images.unsplash.com/photo-1485600571167-9d750ea7ef94?auto=format&fit=crop&w=800&q=80'),
    ('Matcha Espresso Fusion', 'Pahitnya matcha jepang dipadu dengan espresso pekat dan susu sapi.', 27000, 'Non-Kopi', 'https://images.unsplash.com/photo-1515823064-d6e0c04616a4?auto=format&fit=crop&w=800&q=80'),
    ('Cokelat Klasik', 'Cokelat panas kental dengan tekstur selembut sutra.', 22000, 'Non-Kopi', 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?auto=format&fit=crop&w=800&q=80'),
    ('Roti Daging Asap', 'Roti tebal dengan isian daging sapi asap premium.', 25000, 'Makanan', 'https://images.unsplash.com/photo-1619535860434-ba1d8fa12536?auto=format&fit=crop&w=800&q=80')
    ");
}

// Tabel orders untuk riwayat pembayaran
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50),
    total_amount INT NOT NULL,
    payment_method VARCHAR(50),
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
