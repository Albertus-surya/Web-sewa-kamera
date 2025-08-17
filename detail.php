<?php
// Menyertakan file koneksi untuk menghubungkan ke database
include 'koneksi.php';

// Fungsi untuk mengecek apakah file gambar tersedia di folder 'assets'
function checkImageExists($filename) {
    return file_exists('assets/' . $filename); // Mengembalikan true jika file ada, false jika tidak
}

// Mendapatkan ID kamera dari parameter URL, jika tidak ada ID default-nya adalah 0
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Menggunakan prepared statement untuk menghindari SQL injection
$stmt = $conn->prepare("SELECT kamera.*, kategori.nama AS kategori 
                       FROM kamera 
                       LEFT JOIN kategori ON kamera.id_kategori = kategori.id 
                       WHERE kamera.id = ?");
$stmt->bind_param("i", $id); // Mengikat parameter ID sebagai integer
$stmt->execute(); // Menjalankan query
$result = $stmt->get_result(); // Mendapatkan hasil query
$row = $result->fetch_assoc(); // Mengambil satu baris data hasil query

// Jika data kamera tidak ditemukan berdasarkan ID, redirect ke halaman utama
if (!$row) {
    header("Location: index.php"); // Mengalihkan pengguna ke halaman utama
    exit(); // Menghentikan eksekusi script untuk mencegah proses lebih lanjut
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamera - <?php echo htmlspecialchars($row['nama']); ?></title>
    <style>
        /* CSS untuk mengatur tampilan halaman */
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        nav {
            background-color: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        nav h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        nav .menu {
            display: flex;
            list-style: none;
            gap: 20px;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        nav .menu li a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        nav .menu li a:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .detail-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 20px;
        }

        .detail-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .detail-header h2 {
            color: #2c3e50;
            font-size: 28px;
            margin: 0 0 10px 0;
        }

        .detail-category {
            color: #666;
            font-size: 16px;
        }

        .detail-image {
            text-align: center;
            margin: 20px 0;
        }

        .detail-image img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 8px;
        }

        .detail-description {
            color: #4a5568;
            font-size: 16px;
            line-height: 1.6;
            margin: 20px 0;
            text-align: justify;
        }

        .detail-price {
            text-align: center;
            font-size: 24px;
            color: #2c3e50;
            font-weight: 600;
            margin: 25px 0;
        }

        .rent-button {
            display: block;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            margin: 30px auto;
            max-width: 200px;
            transition: all 0.3s ease;
        }

        .rent-button:hover {
            background-color: #34495e;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            color: #2c3e50;
            text-decoration: none;
            margin-top: 20px;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Header navigasi -->
    <nav>
        <h1>Persewaan Kamera</h1>
        <ul class="menu">
            <li><a href="index.php">Halaman Utama</a></li>
        </ul>
    </nav>

    <!-- Kontainer utama -->
    <div class="container">
        <!-- Kartu detail kamera -->
        <div class="detail-card">
            <div class="detail-header">
                <h2><?php echo htmlspecialchars($row['nama']); ?></h2> <!-- Menampilkan nama kamera -->
                <div class="detail-category">
                    Kategori: <?php echo !empty($row['kategori']) ? htmlspecialchars($row['kategori']) : 'Tidak Ada Kategori'; ?>
                </div>
            </div>

            <!-- Bagian gambar kamera -->
            <div class="detail-image">
                <?php if (checkImageExists($row['gambar'])): ?>
                    <!-- Jika gambar ada, tampilkan gambar -->
                    <img src="assets/<?php echo htmlspecialchars($row['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($row['nama']); ?>">
                <?php else: ?>
                    <!-- Jika gambar tidak ada, tampilkan gambar default -->
                    <img src="assets/default.jpg" alt="Default Image">
                <?php endif; ?>
            </div>

            <!-- Deskripsi kamera -->
            <div class="detail-description">
                <?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?>
            </div>

            <!-- Harga sewa kamera -->
            <div class="detail-price">
                Rp <?php echo number_format($row['harga_sewa'], 0, ',', '.'); ?>/hari
            </div>

            <!-- Tombol untuk menyewa kamera -->
            <a href="form_sewa.php?id=<?php echo $row['id']; ?>" class="rent-button">Sewa Sekarang</a>
        </div>

        <!-- Tautan kembali ke daftar kamera -->
        <a href="index.php" class="back-link">← Kembali ke Daftar Kamera</a>
    </div>
</body>
</html>
