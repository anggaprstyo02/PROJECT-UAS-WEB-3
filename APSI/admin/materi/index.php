<?php include '../../config/koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Materi</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background-color: #f1f4f9;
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
    .sidebar a {
      color: #adb5bd;
      display: block;
      padding: 14px 20px;
      text-decoration: none;
      transition: 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      color: #fff;
    }
    .content {
      margin-left: 250px;
      padding: 40px 30px;
    }
    .navbar { margin-left: 250px; }
    footer {
      position: fixed; bottom: 0; left: 250px; right: 0;
      background-color: #212529; color: #fff; text-align: center; padding: 16px 0; font-size: 0.9rem;
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="p-4 text-center border-bottom border-secondary">
    <h4><i class="fas fa-school me-2"></i>TK Al Haraki</h4>
  </div>

  <a href="../index.php"><i class="fas fa-home me-2"></i>Home</a>
  <a href="../users/index.php"><i class="fas fa-users me-2"></i>Users</a>
  <a href="index.php" class="active"><i class="fas fa-folder-open me-2"></i>Material</a>
  <a href="../logout/index.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow" style="margin-left:250px;">
  <div class="container-fluid">
    <span class="navbar-brand mx-auto text-center w-100">
      Sistem Informasi Pembelajaran
    </span>
  </div>
</nav>

<!-- CONTENT -->
<div class="content">
  <h2 class="fw-bold mb-4">Data Materi</h2>

  <a href="tambah.php" class="btn btn-primary mb-4"><i class="fas fa-plus me-2"></i>Tambah Materi</a>

  <div class="card shadow-sm p-4">
    <div class="table-responsive">
      <table class="table table-bordered table-hover table-striped text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Tipe File</th>
            <th>Penulis</th>
            <th>Tanggal Upload</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT * FROM materi ORDER BY id DESC");
            while ($row = $result->fetch_assoc()) {
              echo "
                <tr>
                  <td>{$row['id']}</td>
                  <td>{$row['judul']}</td>
                  <td>{$row['file_type']}</td>
                  <td>{$row['author']}</td>
                  <td>{$row['upload_date']}</td>
                  <td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm me-1'>
                        <i class='fas fa-edit'></i>
                    </a>
                    <a href='hapus.php?id={$row['id']}' 
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Hapus materi ini?');\">
                       <i class='fas fa-trash-alt'></i>
                    </a>
                  </td>
                </tr>
              ";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


</body>
</html>
