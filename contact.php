<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami</title>
    <style>
        body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f0f2f5;
    margin: 0;
    padding: 0;
    color: #333;
    line-height: 1.6;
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

nav .menu a {
    color: white;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

nav .menu a:hover {
    background-color: rgba(255,255,255,0.1);
}

.container {
    max-width: 800px;
    margin: 40px auto;
    padding: 40px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #2c3e50;
    font-size: 32px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
}

h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background-color: #3498db;
    border-radius: 2px;
}

p {
    font-size: 16px;
    line-height: 1.8;
    color: #4a5568;
    margin-bottom: 20px;
}

p strong {
    color: #2c3e50;
    font-weight: 600;
    display: inline-block;
    width: 80px;
}

.contact-info {
    background-color: #f8f9fa;
    padding: 25px;
    border-radius: 8px;
    margin: 30px 0;
    border-left: 4px solid #3498db;
}

.back-link {
    display: inline-block;
    text-align: center;
    margin-top: 30px;
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
    padding: 10px 20px;
    border: 2px solid #3498db;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.back-link:hover {
    background-color: #3498db;
    color: white;
    transform: translateX(-5px);
}
    </style>
</head>
<body>
    <nav>
        <h1>Kontak Kami</h1>
        <div class="menu">
            <a href="index.php">Halaman Utama</a>
        </div>
    </nav>
    <div class="container">
        <h2>Hubungi Kami</h2>
        <p>
            Jika Anda memiliki pertanyaan atau butuh bantuan, silakan hubungi kami melalui:
        </p>
        <p><strong>Email:</strong> support@persewaankamera.com</p>
        <p><strong>Telepon:</strong> +62 123 4567 890</p>
        <p><strong>Alamat:</strong> Jalan Mawar No. 123, Surabaya, Jawa Timur</p>
        <a href="index.php" class="back-link">← Kembali ke Home</a>
    </div>
</body>
</html>
