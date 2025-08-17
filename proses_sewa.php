<?php
// proses_sewa.php
include 'koneksi.php';

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Validate and sanitize inputs
$id_kamera = isset($_POST['id_kamera']) ? intval($_POST['id_kamera']) : 0;
$nama_penyewa = isset($_POST['nama_penyewa']) ? trim($_POST['nama_penyewa']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
$tanggal_sewa = isset($_POST['tanggal_sewa']) ? $_POST['tanggal_sewa'] : '';
$lama_sewa = isset($_POST['lama_sewa']) ? intval($_POST['lama_sewa']) : 0;

// Validate inputs
if (!$id_kamera || empty($nama_penyewa) || empty($email) || empty($telepon) || 
    empty($tanggal_sewa) || $lama_sewa < 1 || $lama_sewa > 30) {
    die("Data tidak valid");
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid");
}

// Validate phone number (basic format)
if (!preg_match("/^[0-9]{10,15}$/", str_replace(['-', ' '], '', $telepon))) {
    die("Format nomor telepon tidak valid");
}

// Check camera availability
$stmt = $conn->prepare("SELECT id FROM sewa WHERE id_kamera = ? AND 
                       tanggal_sewa <= DATE_ADD(?, INTERVAL ? DAY) AND 
                       DATE_ADD(tanggal_sewa, INTERVAL lama_sewa DAY) >= ?");
$stmt->bind_param("isii", $id_kamera, $tanggal_sewa, $lama_sewa, $tanggal_sewa);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    die("Kamera tidak tersedia pada tanggal yang dipilih");
}

// Use prepared statement for insert
$stmt = $conn->prepare("INSERT INTO sewa (id_kamera, nama_penyewa, email, telepon, tanggal_sewa, lama_sewa) 
                       VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssi", $id_kamera, $nama_penyewa, $email, $telepon, $tanggal_sewa, $lama_sewa);

if ($stmt->execute()) {
    $id_sewa = $conn->insert_id;
    
    // Get camera details
    $stmt = $conn->prepare("SELECT nama FROM kamera WHERE id = ?");
    $stmt->bind_param("i", $id_kamera);
    $stmt->execute();
    $result = $stmt->get_result();
    $kamera = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Berhasil</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 600px;
            text-align: center;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .success-icon {
            font-size: 48px;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        p {
            color: #4a5568;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        strong {
            color: #2c3e50;
        }

        .rental-details {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }

        .rental-details p {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }

        .home-button {
            display: inline-block;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .home-button:hover {
            background: #34495e;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Sewa Berhasil!</h1>
        <p>Terima kasih, <strong><?php echo htmlspecialchars($nama_penyewa); ?></strong>.</p>
        
        <div class="rental-details">
            <p>
                <span>Kamera:</span>
                <strong><?php echo htmlspecialchars($kamera['nama']); ?></strong>
            </p>
            <p>
                <span>Tanggal Sewa:</span>
                <strong><?php echo date('d/m/Y', strtotime($tanggal_sewa)); ?></strong>
            </p>
            <p>
                <span>Lama Sewa:</span>
                <strong><?php echo htmlspecialchars($lama_sewa); ?> hari</strong>
            </p>
            <p>
                <span>Email:</span>
                <strong><?php echo htmlspecialchars($email); ?></strong>
            </p>
            <p>
                <span>Telepon:</span>
                <strong><?php echo htmlspecialchars($telepon); ?></strong>
            </p>
        </div>

        <a href="index.php" class="home-button">Kembali ke Beranda</a>
    </div>
</body>
</html>
<?php
} else {
    die("Error: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>