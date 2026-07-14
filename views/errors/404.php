<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-box {
            text-align: center;
            padding: 60px 40px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            max-width: 500px;
            width: 100%;
        }

        .error-box .error-icon {
            font-size: 80px;
            color: #C89B52;
            margin-bottom: 20px;
        }

        .error-box h1 {
            font-family: 'Playfair Display', serif;
            font-size: 72px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0;
        }

        .error-box h2 {
            font-size: 24px;
            color: #1a1a2e;
            margin-bottom: 12px;
        }

        .error-box p {
            color: #6c757d;
            margin-bottom: 24px;
        }

        .error-box .btn-primary {
            background: #C89B52;
            border: none;
            padding: 12px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .error-box .btn-primary:hover {
            background: #B8863B;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(200, 155, 82, 0.35);
        }
    </style>
</head>

<body>
    <div class="error-box">
        <div class="error-icon">
            <i class="bi bi-compass"></i>
        </div>
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
        <a href="<?= getenv('BASE_URL') ?>jinsei-clothing" class="btn btn-primary">
            <i class="bi bi-house"></i> Kembali ke Beranda
        </a>
    </div>
</body>

</html>