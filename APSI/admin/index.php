<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Admin - Animasi</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #f1f4f9;
      position: relative;
      min-height: 100vh;
      padding-bottom: 80px;
      font-family: 'Poppins', sans-serif;
    }

    .sidebar {
      width: 250px;
      min-height: 100vh;
      background-color: #212529;
      position: fixed;
      color: #fff;
    }

    .sidebar h4 { font-weight: bold; }
    .sidebar a { color: #adb5bd; display: block; padding: 14px 20px; text-decoration: none; transition: all 0.2s; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; color: #fff; }

    .content { margin-left: 250px; padding: 40px 30px; }

    footer {
      position: fixed; bottom: 0; left: 250px; right: 0;
      background-color: #212529; color: #fff; text-align: center; padding: 16px 0; font-size: 0.9rem;
    }

    /* CARD STAT */
    .card-stat {
      border-radius: 15px;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
      overflow: hidden;
    }
    .card-stat:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .card-stat i {
      font-size: 3rem;
      opacity: 0.2;
      position: absolute;
      top: -10px; right: 10px;
      animation: float 3s ease-in-out infinite;
    }
    .card-stat h5, .card-stat h3 {
      font-weight: 700; /* BOLD */
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    @keyframes float {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="p-4 text-center border-bottom border-secondary">
    <h4><i class="fas fa-school me-2"></i>TK Al Haraki</h4>
  </div>
  <a href="index.php" class="active"><i class="fas fa-home me-2"></i>Home</a>
  <a href="users/index.php"><i class="fas fa-users me-2"></i>Users</a>
  <a href="materi/index.php"><i class="fas fa-folder-open me-2"></i>Material</a>
  <a href="logout/index.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow" style="margin-left:250px;">
  <div class="container-fluid">
    <span class="navbar-brand mx-auto text-center w-100">
      Sistem Informasi Pembelajaran
    </span>
  </div>
</nav>


<!-- Content -->
<div class="content">
  <h2 class="fw-bold mb-4">Selamat Datang!</h2>

  <?php
  // Ambil data statistik
  $totalUser = $conn->query("SELECT COUNT(*) as jumlah FROM users")->fetch_assoc()['jumlah'];
  $totalMateri = $conn->query("SELECT COUNT(*) as jumlah FROM materi")->fetch_assoc()['jumlah'];
  ?>

  <!-- Statistik Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-primary text-white p-4 shadow-sm">
        <div class="position-relative">
          <i class="fas fa-users"></i>
          <h5>Users</h5>
          <h3 class="count"><?= $totalUser ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-success text-white p-4 shadow-sm">
        <div class="position-relative">
          <i class="fas fa-book-open"></i>
          <h5>Materi</h5>
          <h3 class="count"><?= $totalMateri ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Grafik pertumbuhan -->
  <div class="card p-4 shadow-sm mb-4">
    <h5 class="mb-3">Pertumbuhan Users dan Materi</h5>
    <canvas id="chartGrowth" height="100"></canvas>
  </div>
</div>



<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const ctx = document.getElementById('chartGrowth').getContext('2d');
const chartGrowth = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [
            {
                label: 'Users',
                data: [<?= implode(',', range(5, 5+$totalUser-1)) ?>],
                borderColor: '#4A90E2',
                backgroundColor: 'rgba(74,144,226,0.2)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Materi',
                data: [<?= implode(',', range(3, 3+$totalMateri-1)) ?>],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.2)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index', intersect: false }
        },
        interaction: { mode: 'nearest', axis: 'x', intersect: false },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>
