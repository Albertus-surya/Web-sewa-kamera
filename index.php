<?php
include 'koneksi.php';

// Validasi dan penanganan filter kategori
$category_filter = '';
$search_query = '';
if (isset($_GET['category']) && is_numeric($_GET['category'])) {
    $category_filter = intval($_GET['category']);
    $stmt = $conn->prepare("SELECT * FROM kamera WHERE id_kategori = ?");
    $stmt->bind_param("i", $category_filter);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif (isset($_GET['search'])) {
    $search_query = "%" . $_GET['search'] . "%";
    $stmt = $conn->prepare("SELECT * FROM kamera WHERE nama LIKE ?");
    $stmt->bind_param("s", $search_query);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, "SELECT * FROM kamera");
}

// Ambil daftar kategori
$categories = mysqli_query($conn, "SELECT * FROM kategori");

// Fungsi untuk mengecek keberadaan gambar
function checkImageExists($filename) {
    return file_exists('assets/' . $filename);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persewaan Kamera</title>
    <style>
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

        nav .menu li select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 8px 35px 8px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
            position: relative;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: calc(100% - 10px) center;
            min-width: 160px;
        }

        nav .menu li select:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        nav .menu li select:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3);
        }

        nav .menu li select option {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
        }

        nav .menu li input[type="text"] {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            width: 200px;
            font-size: 14px;
            background-color: rgba(255,255,255,0.9);
        }

        nav .menu li input[type="submit"] {
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        nav .menu li input[type="submit"]:hover {
            background-color: #34495e;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .camera-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding-top: 20px;
        }

        .camera-item {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .camera-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .camera-item img {
            max-width: 100%;
            height: 220px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .camera-name {
            font-size: 20px;
            font-weight: 600;
            margin: 15px 0;
            color: #2c3e50;
        }

        .camera-price {
            color: #2c3e50;
            font-weight: 600;
            font-size: 18px;
            margin: 10px 0;
        }

        .camera-item a {
            display: inline-block;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 6px;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .camera-item a:hover {
            background-color: #34495e;
        }
    </style>
</head>
<body>
    <nav>
        <h1>Persewaan Kamera</h1>
        <ul class="menu">
            <li><a href="index.php">Halaman Utama</a></li>
            <li><a href="contact.php">Kontak</a></li>
            <li>
                <form action="index.php" method="get">
                    <input type="text" name="search" placeholder="Cari kamera" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <input type="submit" value="Cari">
                </form>
            </li>
            <li>
                <select onchange="location.href = this.value;">
                    <option value="index.php">Semua Kategori</option>
                    <?php if (mysqli_num_rows($categories) > 0): ?>
                        <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                            <option value="index.php?category=<?php echo $category['id']; ?>" 
                                <?php echo ($category_filter == $category['id'] ? 'selected' : ''); ?>>
                                <?php echo htmlspecialchars($category['nama']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </li>
            <li><a href="admin.php">Admin Panel</a></li>
        </ul>
    </nav>
    <div class="container">
        <div class="camera-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="camera-item">
                        <?php if (checkImageExists($row['gambar'])): ?>
                            <img src="assets/<?php echo htmlspecialchars($row['gambar']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['nama']); ?>">
                        <?php else: ?>
                            <img src="assets/default.jpg" alt="Default Image">
                        <?php endif; ?>
                        <h3 class="camera-name"><?php echo htmlspecialchars($row['nama']); ?></h3>
                        <p class="camera-price">Rp <?php echo number_format($row['harga_sewa'], 0, ',', '.'); ?>/hari</p>
                        <a href="detail.php?id=<?php echo $row['id']; ?>">Lihat Detail</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Tidak ada kamera untuk kategori ini.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>