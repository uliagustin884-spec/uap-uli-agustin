async function loadAntrean() {
    const res = await fetch('api/antrean.php');
    const json = await res.json();
    const container = document.getElementById('listAntrean');

    if (!json.data || json.data.length === 0) {
        container.innerHTML = '<div style="text-align:center; padding:40px 0; color:#94a3b8;">Belum ada pasien dalam antrean aktif.</div>';
        return;
    }

    container.innerHTML = json.data.map((item, idx) => {
        const isDarurat = item.urgensi === 'darurat';
        const cardClass = isDarurat ? 'antrean-card darurat' : 'antrean-card';
        const badgeUrgensi = isDarurat
            ? '<span class="badge b-darurat">🚨 DARURAT</span>'
            : (item.urgensi === 'sedang'
                ? '<span class="badge b-sedang">🟡 Sedang</span>'
                : '<span class="badge b-rendah">🟢 Rendah</span>');
        const badgeStatus = item.status === 'diperiksa'
            ? '<span class="badge b-periksa">🩺 Sedang Diperiksa</span>'
            : '<span class="badge b-menunggu">⏳ Menunggu</span>';
        const btnPeriksa = item.status === 'menunggu'
            ? `<button onclick="ubahStatus(${item.id}, 'diperiksa')" class="btn-xs" style="background:#2563eb;color:white;">Periksa Sekarang</button>`
            : '';

        return `
        <div class="${cardClass}">
            <div class="card-top">
                <div>
                    <span class="num-tag">#${idx + 1}</span>
                    <b style="font-size:15px;">${item.nama_hewan}</b>
                    <span style="font-size:12px; color:#64748b;">(${item.jenis} • ${item.umur})</span>
                    <div style="font-size:12px; color:#64748b; margin-top:4px;">Pemilik: <b>${item.nama_pemilik}</b> (${item.no_hp}) • Datang: ${item.waktu_datang}</div>
                </div>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    ${badgeUrgensi}
                    ${badgeStatus}
                </div>
            </div>
            <div class="keluhan-box">
                <div style="margin-bottom:4px;"><b>Ringkasan:</b> ${item.ringkasan_ai || item.keluhan_asli}</div>
                <div style="font-size:12px; color:#64748b;">Keluhan asli: "${item.keluhan_asli}"</div>
            </div>
            <div class="card-actions">
                ${btnPeriksa}
                <button onclick="ubahStatus(${item.id}, 'selesai')" class="btn-xs" style="background:#059669;color:white;">✓ Selesai</button>
                <button onclick="ubahStatus(${item.id}, 'batal')" class="btn-xs" style="background:#e2e8f0;color:#334155;">Batalkan</button>
            </div>
        </div>`;
    }).join('');
}

async function ubahStatus(id, status) {
    if (status === 'batal' && !confirm('Tandai kunjungan ini sebagai BATAL? (Data tetap tersimpan di riwayat)')) return;
    await fetch('api/kunjungan.php', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status })
    });
    loadAntrean();
}

async function cariHewan() {
    const q = document.getElementById('searchHewanInput').value;
    const res = await fetch(`api/hewan.php?q=${encodeURIComponent(q)}`);
    const json = await res.json();
    const box = document.getElementById('hasilCariHewan');

    if (!json.data.length) {
        box.innerHTML = '<p style="font-size:12px; color:#94a3b8; font-style:italic;">Tidak ditemukan. Silakan isi data pasien baru di bawah.</p>';
        return;
    }

    box.innerHTML = json.data.map(h => {
        const riwayatStr = encodeURIComponent(JSON.stringify(h));
        return `
        <div class="search-item">
            <div><b>${h.nama_hewan}</b> (${h.jenis}) - ${h.nama_pemilik} (${h.no_hp})</div>
            <div style="display:flex; gap:5px;">
                <button type="button" onclick="lihatRiwayat('${riwayatStr}')" class="btn-xs" style="background:#e2e8f0;color:#1e293b;">Riwayat (${h.riwayat.length})</button>
                <button type="button" onclick="pilihHewan(${h.id}, '${h.nama_hewan} - ${h.nama_pemilik}')" class="btn-xs" style="background:#0d9488;color:white;">Pilih</button>
            </div>
        </div>`;
    }).join('');
}

function pilihHewan(id, label) {
    document.getElementById('selectedHewanId').value = id;
    document.getElementById('selectedHewanText').textContent = 'Pasien Terpilih: ' + label;
    document.getElementById('selectedHewanBadge').style.display = 'flex';
    document.getElementById('formPasienBaru').style.display = 'none';
}

function resetSelectedHewan() {
    document.getElementById('selectedHewanId').value = '';
    document.getElementById('selectedHewanBadge').style.display = 'none';
    document.getElementById('formPasienBaru').style.display = 'block';
}

function lihatRiwayat(encodedHewan) {
    const hewan = JSON.parse(decodeURIComponent(encodedHewan));
    document.getElementById('modalTitle').textContent = `Riwayat: ${hewan.nama_hewan} (${hewan.nama_pemilik})`;
    const body = document.getElementById('modalBody');
    if (!hewan.riwayat.length) {
        body.innerHTML = '<p style="color:#94a3b8; font-size:13px;">Belum ada riwayat kunjungan.</p>';
    } else {
        body.innerHTML = hewan.riwayat.map(r => `
            <div style="padding:10px; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc; margin-bottom:8px; font-size:13px;">
                <div style="display:flex; justify-content:space-between; font-size:11px; font-weight:700; margin-bottom:4px;">
                    <span>📅 ${r.waktu_datang}</span>
                    <span style="text-transform:uppercase; background:#e2e8f0; padding:2px 6px; border-radius:4px;">${r.status}</span>
                </div>
                <div>${r.keluhan_asli}</div>
            </div>
        `).join('');
    }
    document.getElementById('modalRiwayat').style.display = 'flex';
}

function tutupModal() {
    document.getElementById('modalRiwayat').style.display = 'none';
}

async function analisisAI() {
    const keluhan = document.getElementById('keluhanAsli').value.trim();
    if (!keluhan) return alert('Isi keluhan pemilik terlebih dahulu!');

    const btn = document.getElementById('btnAI');
    const warn = document.getElementById('aiWarning');
    btn.disabled = true;
    btn.textContent = '⏳ AI sedang menganalisis keluhan...';
    warn.style.display = 'none';

    try {
        const res = await fetch('api/ai_ringkasan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ keluhan })
        });
        const json = await res.json();
        document.getElementById('ringkasanAi').value = json.data.ringkasan;
        document.getElementById('urgensi').value = json.data.urgensi;

        if (!json.status || json.fallback) {
            warn.textContent = '⚠️ ' + json.message;
            warn.style.display = 'block';
        }
    } catch (e) {
        warn.textContent = '⚠️ Koneksi ke AI gagal. Silakan pilih tingkat urgensi secara manual.';
        warn.style.display = 'block';
    } finally {
        btn.disabled = false;
        btn.textContent = '✨ Ringkas & Cek Urgensi dengan AI';
    }
}

document.getElementById('formKunjungan').addEventListener('submit', async (e) => {
    e.preventDefault();
    let hewanId = document.getElementById('selectedHewanId').value;

    if (!hewanId) {
        const resH = await fetch('api/hewan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                nama_hewan: document.getElementById('namaHewan').value,
                jenis: document.getElementById('jenisHewan').value,
                umur: document.getElementById('umurHewan').value,
                nama_pemilik: document.getElementById('namaPemilik').value,
                no_hp: document.getElementById('noHpPemilik').value
            })
        });
        const jsonH = await resH.json();
        if (!jsonH.status) return alert(jsonH.message);
        hewanId = jsonH.id;
    }

    const resK = await fetch('api/kunjungan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            hewan_id: hewanId,
            keluhan_asli: document.getElementById('keluhanAsli').value,
            ringkasan_ai: document.getElementById('ringkasanAi').value,
            urgensi: document.getElementById('urgensi').value
        })
    });
    const jsonK = await resK.json();
    if (jsonK.status) {
        document.getElementById('formKunjungan').reset();
        resetSelectedHewan();
        loadAntrean();
    } else {
        alert(jsonK.message);
    }
});

async function logout() {
    await fetch('api/logout.php');
    window.location.href = 'login.php';
}

loadAntrean();