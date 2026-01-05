<?php 
session_start();
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Guru TK Ceria - Login</title>
<style>
/* ===================== BODY & BACKGROUND ===================== */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    overflow: hidden;
    animation: fadeIn 1s ease-in;
}

body::before {
    content: '';
    position: absolute;
    top:0; left:0; width:100%; height:100%;
    background: url('img/background.jpg') no-repeat center center;
    background-size: cover;
    z-index: -1;
}

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

/* ===================== CONTAINER ===================== */
.container {
    display: flex;
    width: 100%;
    height: 100%;
}

/* ===================== WALLPAPER KIRI ===================== */
.wallpaper {
    flex: 0 0 70%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Floating icons */
.floating-icons { position: absolute; width: 100%; height: 100%; }
.icon {
    position: absolute;
    width: 50px; height: 50px;
    background: url('https://via.placeholder.com/50x50?text=Icon') no-repeat center;
    background-size: cover;
    animation: float 5s ease-in-out infinite;
}
.icon:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
.icon:nth-child(2) { top: 50%; left: 20%; animation-delay: 1s; }
.icon:nth-child(3) { top: 70%; left: 30%; animation-delay: 2s; }
@keyframes float { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-20px);} }

/* ===================== LOGIN KANAN ===================== */
.login {
    flex: 0 0 30%;
    background: #ffffff;
    padding: 40px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* FORM LOGIN */
.login-form {
    width: 100%;
    max-width: 320px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: stretch;
}

/* LOGO */
.logo {
    width: 80px; height: 80px;
    background: url('img/logo_tk_portal.jpg') no-repeat center;
    background-size: cover;
    border-radius: 50%;
    margin: 0 auto 20px auto;
    border: 3px solid #4A90E2;
    animation: pulse 2s infinite;
}
@keyframes pulse {0%,100%{transform:scale(1);}50%{transform:scale(1.05);}}

/* JUDUL & PARAGRAF */
h2 { color: #4A90E2;; font-size: 2em; margin-bottom: 10px; }
p { color: #666; margin-bottom: 20px; }

/* INPUT & BUTTON */
input {
    width: 100%; padding: 15px; margin: 10px 0;
    border-radius: 8px; border: 1px solid #ddd;
    font-size: 1em; transition: 0.3s; box-sizing: border-box;
}
input:focus { border-color:#4A90E2; 
    box-shadow:0 0 10px rgba(74,144,226,0.3); 
    outline:none; 
}

.buttons {
    display: flex; 
    flex-direction: column; 
    gap: 10px; 
    margin-top: 20px; 
    animation: fadeIn 2s ease-in; /* Tombol muncul paling akhir */
    transition: 0.3s ease;
}
button {
    padding: 15px;
    width: 100%;
    background: linear-gradient(45deg, #4A90E2, #87CEEB);
    border: none; color: #fff; font-size: 1.1em;
    border-radius: 8px; cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(45deg, #3A78C2, #6EB9E0); /* GRADIEN BIRU HOVER */
    transform: translateY(-4px);
    box-shadow: 0 5px 15px rgba(74,144,226,0.5);
}

/* ERROR */
.error { color: #FF6347; margin-top: 10px; display: none; font-size: 0.9em; }

/* SHAKE */
@keyframes shake {
    0%,100% { transform: translateX(0); }
    10%,30%,50%,70%,90% { transform: translateX(-5px); }
    20%,40%,60%,80% { transform: translateX(5px); }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container { flex-direction: column; }
    .wallpaper { flex: 0 0 50%; height: 50vh; }
    .login { flex: 0 0 50%; height: 50vh; }
}
</style>
</head>
<body>
<div class="container">
    <!-- WALLPAPER KIRI -->
    <div class="wallpaper">
        <div class="floating-icons">
            <div class="icon"></div>
            <div class="icon"></div>
            <div class="icon"></div>
        </div>
    </div>

    <!-- LOGIN KANAN -->
    <div class="login">
        <div class="login-form">
            <div class="logo"></div>
            <h2>Login Portal</h2>
            <p>Masukkan kredensial Anda dan pilih role.</p>

            <form method="POST" action="login.php" id="loginForm">
                <div class="buttons">
                    <button type="submit" name="role" value="guru">Masuk sebagai Guru</button>
                    <button type="submit" name="role" value="admin">Masuk sebagai Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
