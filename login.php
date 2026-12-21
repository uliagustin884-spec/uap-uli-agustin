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
        * { box-sizing: border-box; font-family: Inter, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body::before, body::after { content: ""; position: fixed; border-radius: 50%; pointer-events: none; }
        body::before { width: 420px; height: 420px; top: -190px; right: -120px; background: rgba(215, 229, 205, .42); }
        body::after { width: 330px; height: 330px; bottom: -180px; left: -100px; background: rgba(235, 224, 193, .38); }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(ellipse at 20% 12%, #f2f5e9 0, transparent 38%), linear-gradient(145deg, #e8efe5, #f8f6ed 55%, #e8eee7);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,.94);
            border: 1px solid rgba(223, 231, 220, .95);
            border-radius: 24px;
            box-shadow: 0 24px 70px rgba(47, 74, 54, .12);
            width: 100%;
            max-width: 430px;
            padding: 40px 38px 32px;
        }
        .logo-box {
            width: 68px;
            height: 68px;
            background: #e8f0e7;
            color: #426d53;
            font-size: 31px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            box-shadow: inset 0 0 0 1px rgba(80, 120, 87, .08);
        }
        h1 { margin: 0; text-align: center; color: #263d30; font-size: 25px; letter-spacing: -.6px; }
        .subtitle { text-align: center; color: #7a897e; font-size: 13px; margin: 7px 0 27px; }
        .alert {
            display: none;
            background: #fff3f0;
            border: 1px solid #efd0c9;
            color: #a44f43;
            padding: 11px 14px;
            border-radius: 11px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 16px;
        }
        .form-group { margin-bottom: 19px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #59695e; margin-bottom: 8px; letter-spacing: .3px; }
        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dfe6dc;
            border-radius: 12px;
            background: #fdfefc;
            color: #26352e;
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        input::placeholder { color: #a0aaa1; }
        input:focus { border-color: #83a48a; background: #fff; box-shadow: 0 0 0 4px rgba(83, 130, 91, .11); }
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: #477258;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 17px rgba(57, 101, 69, .2);
            transition: .2s;
        }
        button:hover { background: #365d45; transform: translateY(-1px); box-shadow: 0 11px 20px rgba(57, 101, 69, .24); }
        button:focus-visible, input:focus-visible { outline: 3px solid rgba(83, 130, 91, .25); outline-offset: 3px; }
        .footer-note { text-align: center; font-size: 11px; color: #98a39a; margin: 22px 0 0; }
        @media (max-width: 480px) {
            .card { padding: 34px 23px 27px; border-radius: 21px; }
            .logo-box { width: 62px; height: 62px; border-radius: 18px; }
            h1 { font-size: 23px; }
        }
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