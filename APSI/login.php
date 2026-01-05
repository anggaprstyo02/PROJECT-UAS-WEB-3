<?php
session_start();
include 'config/koneksi.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role'])) {
    $_SESSION['role'] = $_POST['role'];
}

if (!isset($_SESSION['role'])) {
    header("Location: validasi_login.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $role = $_SESSION['role'];
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($password, $user['password'])) {  // <--- ganti di sini
            $_SESSION['username'] = $user['username'];
            if ($role === 'guru') {
                header("Location: landing_page_guru.php");
                exit;
            } else {
                header("Location: admin/index.php");
                exit;
            }
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan untuk role ini.";
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Guru TK AlHaraki - Login</title>
<style>
/* BODY & FADE-IN SEMUA */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}

/* BACKGROUND IMAGE + FADE */
body::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: url('img/background.jpg') no-repeat center center;
    background-size: cover;
    z-index: -1;
    opacity: 0;
    animation: fadeIn 1.2s ease-in forwards;
}

@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }

/* LOGIN FORM */
.login-form {
    width: 320px;
    padding: 30px;
    background: rgba(255,255,255,0.95);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
    align-items: stretch;
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
    z-index: 1;
    opacity: 0;
    animation: fadeIn 1.2s ease-in forwards;
}

.login-form:hover {
    transform: scale(1.02);
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}

/* LOGO */
.logo {
    width: 80px;
    height: 80px;
    background: url('img/logo_tk_portal.jpg') no-repeat center;
    background-size: cover;
    border-radius: 50%;
    margin: 0 auto 20px auto;
    border: 3px solid #4A90E2;
    animation: pulse 2s infinite;
}
@keyframes pulse {0%,100%{transform:scale(1);}50%{transform:scale(1.05);}}

/* JUDUL & PARAGRAF */
h2 {
    color:#4A90E2;
    font-size:1.8em;
    margin-bottom:0px;
    text-align:center;
    animation: slideInLeft 1.5s ease-out;
}
p {
    color:#666;
    font-size:1em;
    margin-bottom:20px;
    text-align:center;
    animation: slideInLeft 1.5s ease-in-out;
}
@keyframes slideInLeft {
    from { transform: translateY(-50px); opacity:0; }
    to { transform: translateY(0); opacity:1; }
}

/* INPUT */
input {
    width: 100%;
    padding: 15px;
    font-size: 1em;
    border-radius: 8px;
    border: 1px solid #DDD;
    transition: border-color 0.3s, box-shadow 0.3s;
    margin-bottom: 10px;
    box-sizing: border-box;
}
input:focus {
    border-color:#4A90E2;
    box-shadow:0 0 10px rgba(74,144,226,0.3);
    outline:none;
}

/* TOMBOL MASUK & KEMBALI */
form button {
    width: 100%;
    padding: 14px;       /* sedikit lebih besar */
    font-size: 1.05em;   /* sedikit lebih besar */
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    margin-top: 8px;     /* jarak dari input di atas */
}

/* Jarak antar tombol lebih rapat */
form button + button {
    margin-top: 7px;     /* lebih dekat antar tombol */
}

/* Tombol Masuk */
form button[type="submit"] {
    background: linear-gradient(45deg, #4A90E2, #87CEEB);
    color: #fff;
    animation: fadeIn 2s ease-in; /* Tombol muncul paling akhir */
    transition: 0.3s ease;
}
form button[type="submit"]:hover {
    background: linear-gradient(45deg, #3A78C2, #6EB9E0);
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(74,144,226,0.5);
}

/* Tombol Kembali */
form button[type="button"] {
    background: linear-gradient(45deg, #AAAAAA, #CCCCCC);
    color: #fff;
    animation: fadeIn 2s ease-in; /* Tombol muncul paling akhir */
    transition: 0.3s ease;
}

form button[type="button"]:hover {
    background: linear-gradient(45deg, #888888, #BBBBBB);
    transform: translateY(-1px);
    box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}


/* ERROR */
.error {
    color:#FF6347;
    font-size:0.9em;
    text-align:center;
    margin-top:10px;
}

/* SHAKE ANIMATION */
@keyframes shake {
    0%,100%{transform:translateX(0);}
    10%,30%,50%,70%,90%{transform:translateX(-5px);}
    20%,40%,60%,80%{transform:translateX(5px);}
}
</style>
</head>
<body>

<div class="login-form">
    <div class="logo"></div>
    <h2>Login sebagai <?php echo ucfirst($_SESSION['role']); ?></h2>
    <p>Masukkan kredensial Anda untuk melanjutkan.</p>

    <form id="loginForm" method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        
        <!-- Tombol Masuk -->
        <button type="submit">Masuk</button>
        
        <!-- Tombol Kembali -->
        <button type="button" onclick="window.location.href='validasi_login.php';">Kembali</button>
    </form>

    <?php if($error): ?>
        <div class="error" id="errorMsg"><?php echo $error; ?></div>
    <?php else: ?>
        <div class="error" id="errorMsg" style="display:none;"></div>
    <?php endif; ?>
</div>

<script>
const form = document.querySelector('.login-form');
const errorMsg = document.getElementById('errorMsg');
if(errorMsg.innerText !== '') {
    form.style.animation = 'shake 0.5s';
    setTimeout(()=>form.style.animation='',500);
}

</script>

</body>
</html>
