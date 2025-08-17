<?php
include 'koneksi.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: index.php');
    exit;
}

$result = mysqli_query($conn, "SELECT k.*, kt.nama as kategori_nama 
                              FROM kamera k 
                              LEFT JOIN kategori kt ON k.id_kategori = kt.id 
                              WHERE k.id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Sewa - <?php echo htmlspecialchars($row['nama']); ?></title>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            color: #1e293b;
            line-height: 1.5;
        }

        nav {
            background-color: #1e293b;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .camera-details {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            gap: 2rem;
        }

        .camera-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .camera-info {
            flex: 1;
        }

        .camera-info h2 {
            margin: 0 0 0.5rem 0;
            color: #1e293b;
        }

        .camera-info p {
            margin: 0.5rem 0;
            color: #64748b;
        }

        .price {
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: 600;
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
        input[type="date"],
        input[type="number"],
        input[type="tel"],
        input[type="email"] {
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

        input:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }

        .total-section {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .total-section p {
            display: flex;
            justify-content: space-between;
            margin: 0.5rem 0;
            font-weight: 500;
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
            margin-bottom: 1rem;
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

        .back-button:hover {
            background-color: #2c3e50;
            color: white;
        }

        @media (max-width: 640px) {
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .camera-details {
                flex-direction: column;
                padding: 1rem;
            }

            .camera-image {
                width: 100%;
                height: 200px;
            }

            form {
                padding: 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            input {
                padding: 0.625rem;
            }
        }
    </style>
</head>
<body>
    <nav>
        <h1>Persewaan Kamera</h1>
    </nav>

    <div class="container">
        <div class="camera-details">
            <img src="assets/<?php echo htmlspecialchars($row['gambar']); ?>" 
                 alt="<?php echo htmlspecialchars($row['nama']); ?>"
                 class="camera-image">
            <div class="camera-info">
                <h2><?php echo htmlspecialchars($row['nama']); ?></h2>
                <p>Kategori: <?php echo htmlspecialchars($row['kategori_nama']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
                <p class="price">Rp <?php echo number_format($row['harga_sewa'], 0, ',', '.'); ?>/hari</p>
            </div>
        </div>

        <form action="proses_sewa.php" method="post" id="rentalForm">
            <h1>Formulir Sewa</h1>
            <input type="hidden" name="id_kamera" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="harga_per_hari" value="<?php echo $row['harga_sewa']; ?>">
            
            <div class="form-group">
                <label for="nama_penyewa">Nama Lengkap</label>
                <input type="text" id="nama_penyewa" name="nama_penyewa" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>
                <input type="tel" id="telepon" name="telepon" required>
            </div>

            <div class="form-group">
                <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                <input type="date" id="tanggal_sewa" name="tanggal_sewa" required
                       min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="lama_sewa">Lama Sewa (hari)</label>
                <input type="number" id="lama_sewa" name="lama_sewa" min="1" value="1" required>
            </div>

            <div class="total-section">
                <p>
                    <span>Harga per hari:</span>
                    <span>Rp <?php echo number_format($row['harga_sewa'], 0, ',', '.'); ?></span>
                </p>
                <p>
                    <span>Total harga:</span>
                    <span id="totalHarga">Rp <?php echo number_format($row['harga_sewa'], 0, ',', '.'); ?></span>
                </p>
            </div>

            <button type="submit">Sewa Sekarang</button>
            <a href="javascript:history.back()" class="back-button">Kembali</a>
        </form>
    </div>

    <script>
        document.getElementById('lama_sewa').addEventListener('input', function() {
            const hargaPerHari = <?php echo $row['harga_sewa']; ?>;
            const lamaSewa = this.value;
            const totalHarga = hargaPerHari * lamaSewa;
            document.getElementById('totalHarga').textContent = 
                'Rp ' + totalHarga.toLocaleString('id-ID');
        });
    </script>
</body>
</html>