<?php 
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM materi WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Materi</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body { background-color: #f1f4f9; min-height: 100vh; padding-bottom: 80px; font-family: 'Poppins', sans-serif; }
    .sidebar { width: 250px; min-height: 100vh; background-color: #212529; position: fixed; color: #fff; }
    .sidebar a { color: #adb5bd; display: block; padding: 14px 20px; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; color: #fff; }
    .content { margin-left: 250px; padding: 40px 30px; }
    .navbar { margin-left: 250px; }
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
    <h4><i class="fas fa-book me-2"></i>TK Alharaki</h4>
  </div>
  <a href="../index.php"><i class="fas fa-home me-2"></i>Home</a>
  <a href="../users/index.php"><i class="fas fa-users me-2"></i>Users</a>
  <a href="index.php" class="active"><i class="fas fa-folder-open me-2"></i>Material</a>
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
  <h2 class="fw-bold mb-4">Edit Materi</h2>

  <div class="card shadow-sm p-4">

    <form method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label class="form-label">Judul Materi</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($data['author']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">File Lama</label><br>
        <?php if (!empty($data['file_path']) && file_exists($data['file_path'])): ?>
          <a href="<?= $data['file_path'] ?>" target="_blank">Lihat File</a>
        <?php else: ?>
          <span class="text-danger">File tidak ditemukan</span>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Upload File Baru (opsional)</label>
        <input type="file" name="file" class="form-control">
      </div>

      <button class="btn btn-success" name="update"><i class="fas fa-save me-2"></i>Update</button>
      <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>

    </form>

    <?php
    if (isset($_POST['update'])) {

        $judul  = $_POST['judul'];
        $author = $_POST['author'];
        $filePath = $data['file_path']; 
        $fileType = $data['file_type'];

        // Jika ada file baru diupload
        if (!empty($_FILES['file']['name'])) {
            $fileName = $_FILES['file']['name'];
            $tmp      = $_FILES['file']['tmp_name'];

            $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
            $filePath = "uploads/" . time() . "_" . $fileName;

            move_uploaded_file($tmp, $filePath);
        }

        $conn->query("
          UPDATE materi SET 
            judul='$judul',
            file_path='$filePath',
            file_type='$fileType',
            author='$author'
          WHERE id=$id
        ");

        echo "<script>location='index.php';</script>";
    }
    ?>

  </div>
</div>


</body>
</html>
