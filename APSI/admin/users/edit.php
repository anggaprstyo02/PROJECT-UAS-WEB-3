<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    .sidebar h4 {
      font-weight: bold;
    }
    .sidebar a {
      color: #adb5bd;
      display: block;
      padding: 14px 20px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      color: #fff;
    }
    .content {
      margin-left: 250px;
      padding: 40px 30px;
    }
    .navbar {
      margin-left: 250px;
    }
    footer {
      position: fixed; bottom: 0; left: 250px; right: 0;
      background-color: #212529; color: #fff; text-align: center; padding: 16px 0; font-size: 0.9rem;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="p-4 text-center border-bottom border-secondary">
    <h4><i class="fas fa-school me-2"></i>TK Al Haraki</h4>
  </div>
  
  <a href="../index.php"><i class="fas fa-home me-2"></i>Home</a>
  <a href="index.php" class="active"><i class="fas fa-users me-2"></i>Users</a>
  <a href="../materi/index.php"><i class="fas fa-book me-2"></i>Material</a>
  <a href="../logout/index.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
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
  <h2 class="fw-bold mb-4">Edit User</h2>

  <div class="card shadow-sm p-4">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password (opsional)</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
      </div>

      <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
          <option value="guru" <?= $data['role']=='guru'?'selected':'' ?>>Guru</option>
          <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>
      </div>

      <button class="btn btn-success" name="update"><i class="fas fa-save me-2"></i>Update</button>
      <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $username = $_POST['username'];
        $role     = $_POST['role'];
        $password = $_POST['password'];

        if ($password != "") {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id");
        } else {
            $conn->query("UPDATE users SET username='$username', role='$role' WHERE id=$id");
        }

        echo "<script>location='index.php';</script>";
    }
    ?>
  </div>
</div>

<!-- Footer -->
<!-- <footer>
  <div class="container">
    <span>&copy; <?= date('Y') ?> TK Al Haraki | Sistem Informasi Pembelajaran</span>
  </div>
</footer> -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
