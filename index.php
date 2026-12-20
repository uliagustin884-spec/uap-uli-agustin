<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Antrean - VetCare Clinic</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background: #f1f5f9; color: #1e293b; }
        .navbar { background: linear-gradient(90deg, #0f766e, #047857); color: white; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 20; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon { background: rgba(255,255,255,0.2); padding: 8px 10px; border-radius: 12px; font-size: 22px; }
        .brand h1 { margin: 0; font-size: 18px; }
        .brand p { margin: 2px 0 0; font-size: 12px; color: #ccfbf1; }
        .nav-right { display: flex; align-items: center; gap: 12px; }
        .user-pill { background: rgba(255,255,255,0.15); padding: 6px 14px; border-radius: 99px; font-size: 13px; }
        .btn-logout { background: #e11d48; color: white; border: none; padding: 8px 16px; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 13px; }
        .container { max-width: 1280px; margin: 28px auto; padding: 0 20px; display: grid; grid-template-columns: 5fr 7fr; gap: 24px; }
        @media (max-width: 900px) { .container { grid-template-columns: 1fr; } }
        .panel { background: white; border-radius: 18px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; }
        .panel-title { margin: 0 0 18px; font-size: 18px; display: flex; align-items: center; gap: 10px; color: #0f172a; }
        .accent-bar { width: 5px; height: 22px; background: #0d9488; border-radius: 4px; display: inline-block; }
        label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 13.5px; outline: none; margin-bottom: 12px; }
        input:focus, select:focus, textarea:focus { border-color: #0d9488; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; }
        .flex-gap { display: flex; gap: 8px; }
        .btn { border: none; border-radius: 10px; padding: 10px 16px; font-weight: 600; font-size: 13px; cursor: pointer; }
        .btn-dark { background: #1e293b; color: white; height: 39px; }
        .btn-ai { width: 100%; background: #eef2ff; color: #4338ca; border: 1.5px solid #c7d2fe; margin-bottom: 14px; }
        .btn-primary { width: 100%; background: #0d9488; color: white; padding: 13px; font-size: 15px; }
        .sub-box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 14px; border-radius: 12px; margin-bottom: 14px; }
        .selected-badge { display: none; background: #ccfbf1; border: 1px solid #5eead4; color: #115e59; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 600; }
        .warn-box { display: none; background: #fef3c7; border: 1px solid #fde68a; color: #92400e; padding: 10px 12px; border-radius: 10px; font-size: 12px; margin-bottom: 12px; }
        .search-item { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; margin-bottom: 6px; }
        .btn-xs { padding: 6px 12px; border-radius: 7px; font-size: 12px; border: none; cursor: pointer; font-weight: 600; }
        .antrean-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .antrean-card { border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 14px; background: white; }
        .antrean-card.darurat { border: 2px solid #fb7185; background: #fff1f2; }
        .card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
        .num-tag { background: #0f766e; color: white; padding: 2px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; margin-right: 6px; }
        .badge { padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        .b-darurat { background: #ffe4e6; color: #be123c; border: 1px solid #fda4af; }
        .b-sedang { background: #fef3c7; color: #b45309; }
        .b-rendah { background: #d1fae5; color: #047857; }
        .b-periksa { background: #dbeafe; color: #1d4ed8; }
        .b-menunggu { background: #f1f5f9; color: #475569; }
        .keluhan-box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 10px; margin: 12px 0; font-size: 13px; }
        .card-actions { display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; }
        .modal-bg { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.55); align-items: center; justify-content: center; padding: 16px; z-index: 50; }
        .modal-card { background: white; border-radius: 18px; max-width: 500px; width: 100%; padding: 22px; max-height: 80vh; overflow-y: auto; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand">
            <div class="brand-icon">🐾</div>
            <div>
                <h1>VetCare Clinic</h1>
                <p>Manajemen Antrean & Rekam Kunjungan</p>
            </div>
        </div>
        <div class="nav-right">
            <span class="user-pill">Halo, <b><?= htmlspecialchars($user['nama_lengkap']) ?></b></span>
            <button onclick="logout()" class="btn-logout">Keluar</button>
        </div>
    </nav>

    <div class="container">
        <div class="panel">
            <h2 class="panel-title"><span class="accent-bar"></span> Daftar Kunjungan Baru</h2>
            <label>Cari Pasien Lama (Nama Hewan / No HP)</label>
            <div class="flex-gap">
                <input type="text" id="searchHewanInput" placeholder="Ketik nama hewan (misal: Bilo) atau No HP...">
                <button type="button" onclick="cariHewan()" class="btn btn-dark">Cari</button>
            </div>
            <div id="hasilCariHewan"></div>
            <hr style="border:0; border-top:1px solid #e2e8f0; margin: 14px 0;">

            <form id="formKunjungan">
                <input type="hidden" id="selectedHewanId">
                <div id="selectedHewanBadge" class="selected-badge">
                    <span id="selectedHewanText"></span>
                    <button type="button" onclick="resetSelectedHewan()" style="background:none;border:none;color:#e11d48;text-decoration:underline;cursor:pointer;font-size:12px;">Ganti</button>
                </div>

                <div id="formPasienBaru" class="sub-box">
                    <label style="color:#0d9488;">Atau Input Pasien Baru:</label>
                    <div class="row-2">
                        <input type="text" id="namaHewan" placeholder="Nama Hewan">
                        <select id="jenisHewan">
                            <option value="Kucing">Kucing</option>
                            <option value="Anjing">Anjing</option>
                            <option value="Kelinci">Kelinci</option>
                            <option value="Burung">Burung</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="row-3">
                        <input type="text" id="umurHewan" placeholder="Umur (2 Thn)" style="margin-bottom:0;">
                        <input type="text" id="namaPemilik" placeholder="Nama Pemilik" style="margin-bottom:0;">
                        <input type="text" id="noHpPemilik" placeholder="No HP Pemilik" style="margin-bottom:0;">
                    </div>
                </div>

                <label>Keluhan Pemilik</label>
                <input type="text" id="keluhanAsli" required placeholder="Ceritakan keluhan hewan secara lengkap...">
                <button type="button" onclick="analisisAI()" id="btnAI" class="btn btn-ai">✨ Ringkas & Cek Urgensi dengan AI</button>

                <div id="aiWarning" class="warn-box"></div>

                <label>Ringkasan Keluhan (Bisa Diedit Petugas)</label>
                <input type="text" id="ringkasanAi" placeholder="Otomatis terisi oleh AI atau ketik manual...">

                <label>Tingkat Urgensi (Keputusan Staf/Dokter)</label>
                <select id="urgensi" style="font-weight:700;">
                    <option value="rendah">🟢 Rendah (Perawatan rutin / ringan)</option>
                    <option value="sedang">🟡 Sedang (Sakit tidak mengancam nyawa)</option>
                    <option value="darurat">🔴 DARURAT (Kejang / Pendarahan / Kritis - Naik Paling Atas)</option>
                </select>

                <button type="submit" class="btn btn-primary">+ Masukkan ke Antrean</button>
            </form>
        </div>

        <div class="panel">
            <div class="antrean-header">
                <div>
                    <h2 class="panel-title" style="margin-bottom:4px;">📋 Antrean Klinik Hari Ini</h2>
                    <p style="margin:0; font-size:12px; color:#64748b;">Prioritas: <b>Darurat paling atas</b>, sisanya sesuai urutan kedatangan.</p>
                </div>
                <button onclick="loadAntrean()" class="btn" style="background:#f1f5f9; color:#334155;">🔄 Segarkan</button>
            </div>
            <div id="listAntrean"></div>
        </div>
    </div>
    <div id="modalRiwayat" class="modal-bg">
        <div class="modal-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 id="modalTitle" style="margin:0; font-size:17px;">Riwayat Kunjungan</h3>
                <button onclick="tutupModal()" style="background:none; border:none; font-size:22px; cursor:pointer;">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>
    <?php echo '<script src="app.js"></script>'; ?>
</body>
</html>