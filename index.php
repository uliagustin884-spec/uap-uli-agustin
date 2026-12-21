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
        :root {
            color-scheme: light;
            --sage-950: #203b32;
            --sage-800: #315d4d;
            --sage-700: #3e735d;
            --sage-100: #e6f0e9;
            --sage-50: #f2f7f2;
            --cream: #faf8f1;
            --ink: #26352e;
            --muted: #78877e;
            --line: #e4e9e2;
            --shadow: 0 12px 34px rgba(41, 66, 51, .07);
        }
        * { box-sizing: border-box; font-family: Inter, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; min-height: 100vh; background: radial-gradient(ellipse at 12% 0%, #edf4eb 0, transparent 34%), var(--cream); color: var(--ink); }
        button, input, select, textarea { font: inherit; }
        button { transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease; }
        button:not(:disabled) { cursor: pointer; }
        button:not(:disabled):hover { transform: translateY(-1px); }
        button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible { outline: 3px solid rgba(89, 143, 111, .24); outline-offset: 2px; }
        .navbar { background: rgba(255,255,255,.92); color: var(--ink); padding: 14px max(24px, calc((100% - 1380px) / 2)); display: flex; justify-content: space-between; align-items: center; gap: 18px; border-bottom: 1px solid rgba(224, 232, 223, .9); box-shadow: 0 5px 20px rgba(41,66,51,.035); position: sticky; top: 0; z-index: 20; backdrop-filter: blur(14px); }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon { background: var(--sage-100); color: var(--sage-800); padding: 9px 11px; border-radius: 14px; font-size: 22px; }
        .brand h1 { margin: 0; font-size: 17px; letter-spacing: -.3px; color: var(--sage-950); }
        .brand p { margin: 3px 0 0; font-size: 11px; color: var(--muted); }
        .nav-right { display: flex; align-items: center; gap: 12px; }
        .user-pill { background: var(--sage-50); color: var(--sage-800); padding: 9px 14px; border-radius: 99px; font-size: 12px; border: 1px solid #e3ebe2; }
        .btn-logout { background: #fff; color: #a64e4e; border: 1px solid #f0dedd; padding: 9px 15px; border-radius: 10px; font-weight: 650; font-size: 12px; }
        .btn-logout:hover { background: #fff6f5; }
        .container { max-width: 1420px; margin: 0 auto; padding: 30px 28px 48px; display: grid; grid-template-columns: minmax(340px, .88fr) minmax(0, 1.12fr); align-items: start; gap: 22px; }
        .dashboard-intro { grid-column: 1 / -1; display: flex; justify-content: space-between; align-items: end; gap: 20px; padding: 3px 2px 4px; }
        .dashboard-intro .eyebrow { margin: 0 0 7px; color: var(--sage-700); font-size: 10px; font-weight: 750; letter-spacing: 1.35px; text-transform: uppercase; }
        .dashboard-intro h2 { margin: 0; color: var(--sage-950); font-size: clamp(24px, 3vw, 31px); letter-spacing: -.8px; }
        .dashboard-intro .intro-note { margin: 7px 0 0; color: var(--muted); font-size: 13px; }
        .intro-mark { width: 54px; height: 54px; display: grid; place-items: center; flex: 0 0 auto; background: #f0ead9; border-radius: 18px; font-size: 25px; }
        .panel { min-width: 0; background: rgba(255,255,255,.96); border-radius: 20px; padding: 25px; box-shadow: var(--shadow); border: 1px solid rgba(224, 232, 223, .9); }
        .panel-title { margin: 0 0 21px; font-size: 17px; display: flex; align-items: center; gap: 11px; color: var(--sage-950); letter-spacing: -.2px; }
        .accent-bar { width: 5px; height: 22px; background: var(--sage-700); border-radius: 4px; display: inline-block; }
        label { display: block; font-size: 10px; font-weight: 750; color: #637168; margin-bottom: 7px; text-transform: uppercase; letter-spacing: .65px; }
        input, select, textarea { min-width: 0; width: 100%; padding: 11px 13px; border: 1px solid #dfe6de; border-radius: 11px; background: #fff; color: var(--ink); font-size: 13px; outline: none; margin-bottom: 13px; transition: border-color .18s, box-shadow .18s; }
        input::placeholder { color: #a0aaa2; }
        input:focus, select:focus, textarea:focus { border-color: #82a88d; box-shadow: 0 0 0 3px rgba(92, 139, 103, .11); }
        .row-2 { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 10px; }
        .row-3 { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1fr) minmax(0, 1fr); gap: 9px; }
        .flex-gap { display: flex; align-items: start; gap: 8px; }
        .flex-gap input { flex: 1; }
        .btn { border: none; border-radius: 10px; padding: 10px 15px; font-weight: 650; font-size: 12px; }
        .btn-dark { background: var(--sage-800); color: white; height: 40px; }
        .btn-dark:hover { background: var(--sage-950); }
        .btn-ai { width: 100%; background: #f1f3ea; color: #687243; border: 1px solid #e2e5d3; margin-bottom: 15px; }
        .btn-primary { width: 100%; background: var(--sage-700); color: white; padding: 13px; font-size: 13px; box-shadow: 0 6px 14px rgba(62,115,93,.16); }
        .btn-primary:hover { background: var(--sage-800); }
        .sub-box { background: #fbfcf9; border: 1px solid #e8ede5; padding: 15px; border-radius: 14px; margin-bottom: 16px; }
        .sub-box label { color: var(--sage-700) !important; }
        .selected-badge { display: none; background: var(--sage-50); border: 1px solid #cbdccf; color: var(--sage-800); padding: 11px 13px; border-radius: 11px; margin-bottom: 14px; justify-content: space-between; align-items: center; gap: 10px; font-size: 12px; font-weight: 650; }
        .warn-box { display: none; background: #fff7e8; border: 1px solid #f0dfb8; color: #8a6428; padding: 11px 13px; border-radius: 11px; font-size: 12px; margin-bottom: 13px; }
        .search-item { background: #fbfcfa; border: 1px solid var(--line); padding: 10px 12px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 12px; margin-bottom: 8px; }
        .btn-xs { padding: 7px 10px; border-radius: 8px; font-size: 11px; border: none; cursor: pointer; font-weight: 650; white-space: nowrap; }
        .search-item .btn-xs[style] { background: var(--sage-100) !important; color: var(--sage-800) !important; }
        .search-item .btn-xs:last-child[style] { background: var(--sage-700) !important; color: #fff !important; }
        .antrean-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 19px; }
        .antrean-header .panel-title { margin-bottom: 6px !important; }
        .antrean-header p { line-height: 1.55; }
        .antrean-header > .btn { flex: 0 0 auto; background: var(--sage-50) !important; color: var(--sage-800) !important; border: 1px solid #e1e9df; }
        .antrean-card { border: 1px solid var(--line); border-radius: 15px; padding: 17px; margin-bottom: 12px; background: white; box-shadow: 0 4px 13px rgba(41,66,51,.035); }
        .antrean-card.darurat { border: 1px solid #edb7ad; background: #fff9f6; box-shadow: 0 5px 16px rgba(177,88,69,.07); }
        .card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
        .card-top > div:first-child { min-width: 0; line-height: 1.65; }
        .card-top > div:last-child { display: flex; gap: 6px !important; flex-wrap: wrap; }
        .card-top b[style] { color: var(--sage-950); font-size: 15px !important; }
        .card-top div[style] { color: var(--muted) !important; }
        .num-tag { background: var(--sage-700); color: white; padding: 3px 8px; border-radius: 7px; font-size: 11px; font-weight: 700; margin-right: 6px; }
        .badge { padding: 5px 9px; border-radius: 99px; font-size: 10px; font-weight: 750; }
        .b-darurat { background: #f9e4dc; color: #a54f3b; border: 1px solid #f0c9bd; }
        .b-sedang { background: #f8efd9; color: #8b6a2c; }
        .b-rendah { background: #e3efe4; color: #47734e; }
        .b-periksa { background: #e8edf5; color: #566a87; }
        .b-menunggu { background: #f1f3ef; color: #68746d; }
        .keluhan-box { background: #fafbf8; border: 1px solid #edf0e9; padding: 11px 13px; border-radius: 11px; margin: 13px 0; font-size: 12px; line-height: 1.6; overflow-wrap: anywhere; }
        .keluhan-box > div:first-child b { color: var(--sage-800); }
        .card-actions { display: flex; gap: 7px; justify-content: flex-end; flex-wrap: wrap; }
        .card-actions .btn-xs[style] { background: var(--sage-700) !important; color: #fff !important; }
        .card-actions .btn-xs[style*="2563eb"] { background: #657f9c !important; }
        .card-actions .btn-xs[style*="e2e8f0"] { background: #f0f2ed !important; color: #58665c !important; }
        .modal-bg { display: none; position: fixed; inset: 0; background: rgba(29,48,38,.48); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px; z-index: 50; }
        .modal-card { background: white; border: 1px solid var(--line); border-radius: 20px; max-width: 500px; width: 100%; padding: 23px; max-height: 80vh; overflow-y: auto; box-shadow: 0 24px 70px rgba(28,48,36,.2); }
        #modalTitle { color: var(--sage-950); }
        @media (max-width: 980px) {
            .container { grid-template-columns: minmax(0, 1fr); max-width: 760px; padding: 25px 22px 40px; }
            .dashboard-intro { grid-column: auto; }
        }
        @media (max-width: 600px) {
            .navbar { padding: 12px 15px; gap: 10px; }
            .brand { gap: 9px; }
            .brand-icon { padding: 7px 9px; font-size: 19px; }
            .brand h1 { font-size: 15px; }
            .brand p { max-width: 160px; font-size: 10px; }
            .nav-right { gap: 7px; }
            .user-pill { padding: 8px 10px; font-size: 11px; max-width: 145px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .btn-logout { padding: 8px 10px; font-size: 11px; }
            .container { padding: 22px 13px 30px; gap: 15px; }
            .dashboard-intro { align-items: center; }
            .dashboard-intro h2 { font-size: 24px; }
            .dashboard-intro .intro-note { font-size: 12px; }
            .intro-mark { width: 45px; height: 45px; border-radius: 15px; font-size: 22px; }
            .panel { padding: 18px 15px; border-radius: 17px; }
            .panel-title { font-size: 15px; }
            .row-3 { grid-template-columns: 1fr 1fr; }
            .row-3 input:last-child { grid-column: 1 / -1; }
            .search-item { align-items: flex-start; flex-direction: column; }
            .search-item > div:last-child { width: 100%; }
            .search-item .btn-xs { flex: 1; }
            .antrean-header { align-items: flex-start; }
            .antrean-header .panel-title { font-size: 14px; }
            .antrean-header p { font-size: 11px !important; }
            .antrean-header > .btn { padding: 9px 10px; font-size: 11px; }
            .antrean-card { padding: 14px; }
            .card-actions { justify-content: stretch; }
            .card-actions .btn-xs { flex: 1; }
        }
        @media (max-width: 380px) {
            .brand p { display: none; }
            .user-pill { max-width: 115px; }
            .flex-gap { gap: 6px; }
            .flex-gap .btn { padding-left: 11px; padding-right: 11px; }
            .row-2 { gap: 7px; }
        }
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
        <header class="dashboard-intro">
            <div>
                <p class="eyebrow">Ruang kerja klinik</p>
                <h2>Selamat datang di VetCare</h2>
                <p class="intro-note">Kelola kunjungan dan berikan perawatan terbaik untuk setiap pasien.</p>
            </div>
            <div class="intro-mark" aria-hidden="true">🐾</div>
        </header>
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