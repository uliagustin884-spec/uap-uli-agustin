<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - VetCare Clinic</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #0d9488 0%, #059669 50%, #0e7490 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
            padding: 36px 32px;
        }
        .logo-box {
            width: 64px;
            height: 64px;
            background: #ccfbf1;
            color: #0d9488;
            font-size: 32px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        h1 { margin: 0; text-align: center; color: #1e293b; font-size: 24px; }
        .subtitle { text-align: center; color: #64748b; font-size: 13px; margin: 6px 0 24px; }
        .alert {
            display: none;
            background: #ffe4e6;
            border: 1px solid #fecdd3;
            color: #e11d48;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 16px;
        }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }
        input:focus { border-color: #0d9488; box-shadow: 0 0 0 3px rgba(13,148,136,0.15); }
        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #0d9488, #059669);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(13,148,136,0.25);
            transition: 0.2s;
        }
        button:hover { opacity: 0.92; transform: translateY(-1px); }
        .footer-note { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 22px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-box">🐾</div>
        <h1>VetCare Clinic</h1>
        <p class="subtitle">Sistem Antrean & Rekam Medis Klinik Hewan</p>

        <div id="alertBox" class="alert"></div>

        <form id="loginForm">
            <div class="form-group">
                <label>Nama Pengguna (Petugas)</label>
                <input type="text" id="username" required placeholder="Contoh: staf atau dokter">
            </div>
            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" id="password" required placeholder="••••••••">
            </div>
            <button type="submit">Masuk ke Sistem</button>
        </form>
        <p class="footer-note">Khusus Staf & Dokter Klinik Hewan</p>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const alertBox = document.getElementById('alertBox');
            alertBox.style.display = 'none';

            try {
                const res = await fetch('api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        username: document.getElementById('username').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await res.json();
                if (data.status) {
                    window.location.href = 'index.php';
                } else {
                    alertBox.textContent = data.message;
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.textContent = 'Gagal terhubung ke server API.';
                alertBox.style.display = 'block';
            }
        });
    </script>
</body>
</html>