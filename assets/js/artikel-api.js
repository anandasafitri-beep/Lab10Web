/**
 * Praktikum 12: Fetch API untuk artikel.
 * URL endpoint dan token CSRF dibaca dari atribut data-* pada #api-app,
 * sehingga tidak ada nama folder (mis. /Lab10Web) yang ditulis keras di sini.
 */
const app = document.getElementById('api-app');
const API_URL = app.dataset.api;
const CSRF = app.dataset.csrf;

/** Membuat elemen dari teks. textContent dipakai agar HTML tidak dieksekusi. */
function el(tag, teks, kelas) {
    const node = document.createElement(tag);
    node.textContent = teks;
    if (kelas) node.className = kelas;
    return node;
}

function tampilkanPesan(teks, sukses) {
    const pesan = document.getElementById('pesan-api');
    pesan.textContent = teks;
    pesan.className = 'pesan ' + (sukses ? 'sukses' : 'gagal');
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'kartu-artikel';

            const meta = `${artikel.kategori} • ${artikel.status}` +
                (artikel.tag ? ` • ${artikel.tag}` : '');
            const hapus = el('button', 'Hapus', 'hapus');
            hapus.type = 'button';
            hapus.dataset.id = artikel.id;

            item.append(el('h3', artikel.judul), el('small', meta),
                        el('p', artikel.isi), hapus);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

/** Kirim request tulis (POST/DELETE) dan kembalikan hasil JSON-nya */
async function kirimJson(url, method, payload) {
    const options = { method, headers: { 'X-CSRF-Token': CSRF } };
    if (payload !== undefined) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
    }
    const response = await fetch(url, options);
    const result = await response.json();
    if (!response.ok) {
        throw new Error(result.message || `HTTP ${response.status}`);
    }
    return result;
}

const form = document.getElementById('form-artikel');
form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        kategori_id: document.getElementById('kategori_id').value,
        status: document.getElementById('status').value,
        isi: document.getElementById('isi').value.trim()
    };

    tampilkanPesan('Mengirim data...', true);
    try {
        const result = await kirimJson(API_URL, 'POST', payload);
        tampilkanPesan(result.message, true);
        form.reset();
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message, false);
    }
});

// Tombol hapus dibuat dinamis, jadi memakai event delegation
document.getElementById('daftar-artikel').addEventListener('click', async (event) => {
    const tombol = event.target.closest('button.hapus');
    if (!tombol || !confirm('Yakin ingin menghapus artikel ini?')) return;

    try {
        const result = await kirimJson(`${API_URL}?id=${tombol.dataset.id}`, 'DELETE');
        tampilkanPesan(result.message, true);
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message, false);
    }
});

document.addEventListener('DOMContentLoaded', loadArtikel);
