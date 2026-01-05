<?php
// Placeholder for backend integration (database, session, etc.)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TK Alharaki - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* --- ANIMASI LANDING PAGE (FADE IN) --- */
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            animation: fadeIn 1s ease-in;   /* <<< TRANSISI MENDARAT DI SINI */
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        html {
            height: 100%;
        }

        header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 15px 40px;
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Logo tetap di kiri */
            z-index: 10;
            background: none;           /* Hapus kotak */
            backdrop-filter: none;      /* Hapus blur */
            animation: fadeIn 1.6s ease-in; /* Smooth tetap */
        }

        .main-bg {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            animation: fadeIn 1.5s ease-in; /* Background ikut efek */
        }

        /* --- TOMBOL AYO BELAJAR (GRADIENT ORANYE + HOVER EFEK HALUS) --- */
        .btn-ayo-belajar {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 15px 40px;
            border-radius: 40px;
            font-size: 24px;
            font-weight: 600;
            background: linear-gradient(45deg, #4A90E2, #87CEEB);
            color: white;
            border: none;
            transition: 0.3s ease;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.35);
            animation: fadeIn 2s ease-in; /* Tombol muncul paling akhir */
        }

        .btn-ayo-belajar:hover {
            transform: translate(-50%, -50%) scale(1.05);
            background: linear-gradient(45deg, #3A78C2, #6EB9E0); /* GRADIEN BIRU HOVER */
            box-shadow: 0 8px 20px rgba(74,144,226,0.5);
        }
    </style>
</head>
<body>

<header>
    <!-- Logo Kiri -->
    <img src="img/logo_tk.png" alt="Logo TK Alharaki" style="height:60px; border-radius:0%;">
</header>

<!-- Background Foto Full -->
<img src="img/background.jpg" class="main-bg" alt="Background TK Alharaki">

<!-- Tombol Ayo Belajar di Tengah -->
<a href="validasi_login.php" class="btn-ayo-belajar">Login</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
