<?php
// Memulai sesi untuk menyimpan data pengguna yang login
session_start();

// Menyertakan file koneksi database
include 'koneksi.php';

// Mengecek apakah admin sudah login, jika belum diarahkan ke halaman login admin
if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

// Fungsi untuk mengecek apakah file gambar ada di direktori assets
function checkImageExists($filename) {
    return file_exists('assets/' . $filename);
}

// Fungsi untuk mengupload file gambar ke direktori assets
function uploadFile($file) {
    $dir = 'assets/';
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif']; // Tipe file yang diperbolehkan
    $file_type = mime_content_type($file['tmp_name']); // Mendapatkan tipe file
    $file_size = $file['size']; // Mendapatkan ukuran file
    
    // Memeriksa apakah tipe file valid
    if (!in_array($file_type, $allowed_types)) {
        throw new Exception("Jenis file tidak valid (hanya JPEG, PNG, GIF).");
    }
    // Memeriksa apakah ukuran file tidak melebihi 2 MB
    if ($file_size > 2 * 1024 * 1024) {
        throw new Exception("Ukuran file maksimal adalah 2 MB.");
    }

    // Membuat direktori jika belum ada
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    // Membuat nama file yang unik untuk menghindari bentrok nama file
    $file_name = uniqid() . '_' . basename($file['name']);
    $target_file = $dir . $file_name;

    // Memindahkan file yang diupload ke direktori tujuan
    if (!move_uploaded_file($file['tmp_name'], $target_file)) {
        throw new Exception("Gagal mengupload file.");
    }
    return $file_name; // Mengembalikan nama file untuk disimpan di database
}

// Mengambil nilai action dan id dari URL
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

// Inisialisasi variabel untuk form
$nama = '';
$deskripsi = '';
$harga_sewa = '';
$gambar_lama = '';
$id_kategori = '';

// Mengambil daftar kategori dari database untuk dropdown
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori");

// Jika action adalah edit, mengambil data kamera berdasarkan id
if ($action === 'edit' && $id) {
    $result = mysqli_query($conn, "SELECT * FROM kamera WHERE id = $id");
    $kamera = mysqli_fetch_assoc($result);

    // Mengisi variabel dengan data kamera
    $nama = htmlspecialchars($kamera['nama']);
    $deskripsi = htmlspecialchars($kamera['deskripsi']);
    $harga_sewa = htmlspecialchars($kamera['harga_sewa']);
    $gambar_lama = htmlspecialchars($kamera['gambar']);
    $id_kategori = $kamera['id_kategori'];
}

// Memproses form ketika dikirim dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data dari form dan membersihkannya
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_sewa = (float) $_POST['harga_sewa'];
    $id_kategori = (int) $_POST['id_kategori'];
    $gambar = $gambar_lama;

    try {
        // Jika ada file gambar baru yang diupload, upload file tersebut
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = uploadFile($_FILES['gambar']);
            // Menghapus gambar lama jika ada
            if ($gambar_lama && file_exists('assets/' . $gambar_lama)) {
                unlink('assets/' . $gambar_lama);
            }
        }

        // Jika action adalah edit, perbarui data kamera di database
        if ($action === 'edit' && $id) {
            $stmt = $conn->prepare("UPDATE kamera SET nama=?, deskripsi=?, harga_sewa=?, gambar=?, id_kategori=? WHERE id=?");
            $stmt->bind_param("ssdssi", $nama, $deskripsi, $harga_sewa, $gambar, $id_kategori, $id);
        } else {
            // Jika action adalah tambah, masukkan data kamera baru ke database
            $stmt = $conn->prepare("INSERT INTO kamera (nama, deskripsi, harga_sewa, gambar, id_kategori) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsi", $nama, $deskripsi, $harga_sewa, $gambar, $id_kategori);
        }

        // Menjalankan query dan mengecek apakah berhasil
        if ($stmt->execute()) {
            header('Location: admin.php'); // Mengarahkan ke halaman admin setelah sukses
            exit;
        } else {
            throw new Exception("Gagal menyimpan data.");
        }
    } catch (Exception $e) {
        die("Error: " . $e->getMessage()); // Menampilkan pesan error jika ada
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $action === 'edit' ? 'Edit Kamera' : 'Tambah Kamera'; ?> | Admin</title>
    <style>
        /* Gaya untuk tampilan halaman admin */
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            color: #1e293b;
            line-height: 1.5;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        nav {
            background-color: #1e293b;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        nav h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }

        form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #1e293b;
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 2rem;
            letter-spacing: -0.025em;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #1e293b;
            font-weight: 500;
            font-size: 0.875rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fff;
            color: #1e293b;
            box-sizing: border-box;
        }

        input[type="file"] {
            padding: 0.5rem;
            background-color: #f8fafc;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }

        button {
            width: 100%;
            padding: 0.75rem 1.5rem;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: #34495e;
            transform: translateY(-1px);
        }

        .back-button {
            display: inline-block;
            width: 100%;
            padding: 0.75rem 1.5rem;
            background-color: white;
            color: #2c3e50;
            border: 1px solid #2c3e50;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .preview-image {
            max-width: 200px;
            border-radius: 8px;
            margin-top: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        @media (max-width: 640px) {
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            form {
                padding: 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            input[type="text"],
            input[type="number"],
            input[type="file"],
            textarea,
            select {
                padding: 0.625rem;
            }
        }
    </style>
</head>
<body>
    <nav>
        <h1>Panel Admin</h1>
    </nav>
    
    <div class="container">
        <form method="POST" enctype="multipart/form-data">
            <h1><?php echo $action === 'edit' ? 'Edit Kamera' : 'Tambah Kamera'; ?></h1>
            
            <div class="form-group">
                <label for="nama">Nama Kamera</label>
                <input type="text" id="nama" name="nama" value="<?php echo $nama; ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" required><?php echo $deskripsi; ?></textarea>
            </div>

            <div class="form-group">
                <label for="harga_sewa">Harga Sewa (per hari)</label>
                <input type="number" id="harga_sewa" name="harga_sewa" value="<?php echo $harga_sewa; ?>" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="id_kategori" required>
                    <option value="" disabled <?php echo empty($id_kategori) ? 'selected' : ''; ?>>Pilih Kategori</option>
                    <?php while ($kategori = mysqli_fetch_assoc($kategori_list)): ?>
                        <option value="<?php echo $kategori['id']; ?>"
                            <?php echo $id_kategori == $kategori['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($kategori['nama']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" <?php echo $action === 'edit' ? '' : 'required'; ?>>
                <?php if ($gambar_lama && checkImageExists($gambar_lama)): ?>
                    <img src="assets/<?php echo $gambar_lama; ?>" alt="Preview" class="preview-image">
                <?php endif; ?>
            </div>

            <button type="submit">
                <?php echo $action === 'edit' ? 'Update Kamera' : 'Tambah Kamera'; ?>
            </button>
            <a href="javascript:history.back()" class="back-button">Kembali</a>
        </form>
    </div>
</body>
</html>
