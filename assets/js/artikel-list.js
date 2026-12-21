/* Praktikum 13: pagination dan pencarian artikel dengan Fetch + debounce */
const app = document.getElementById('list-app');
const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const statusElement = document.getElementById('status');
const paginationContainer = document.getElementById('pagination');

let currentPage = 1;
let debounceTimer = null;
let controller = null;

async function loadArticles(page = 1) {
    currentPage = page;
    // request lama dibatalkan agar hasilnya tidak menimpa hasil terbaru
    if (controller) controller.abort();
    controller = new AbortController();

    statusElement.textContent = 'Memuat data...';
    const params = new URLSearchParams({ q: keywordInput.value.trim(), page: String(currentPage) });

    try {
        const response = await fetch(`${app.dataset.api}?${params}`, { signal: controller.signal });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const result = await response.json();
        if (!result.success) throw new Error(result.message || 'Permintaan gagal');

        currentPage = result.pagination.current_page;
        renderArticles(result.data, result.pagination);
        renderPagination(result.pagination);
        statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (error.name === 'AbortError') return;
        listContainer.textContent = 'Data gagal dimuat.';
        paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

// textContent: data dari server tidak pernah dianggap HTML
function el(tag, text) {
    const node = document.createElement(tag);
    node.textContent = text;
    return node;
}

function renderArticles(items, info) {
    listContainer.replaceChildren();
    if (items.length === 0) {
        listContainer.textContent = 'Data tidak ditemukan.';
        return;
    }

    const login = app.dataset.login === '1';
    const table = document.createElement('table');
    const head = table.insertRow();
    ['No', 'Judul', 'Kategori', 'Status', 'Tag', ...(login ? ['Aksi'] : [])]
        .forEach((teks) => head.append(el('th', teks)));

    const awal = (info.current_page - 1) * info.per_page;
    items.forEach((item, i) => {
        const row = table.insertRow();
        const status = item.status.charAt(0).toUpperCase() + item.status.slice(1);
        [awal + i + 1, item.judul, item.kategori, status, item.tag.replaceAll(',', ', ')]
            .forEach((teks) => row.append(el('td', teks)));
        if (login) row.append(tombolAksi(item.id));
    });
    listContainer.append(table);
}

function tombolAksi(id) {
    const cell = el('td', '');
    cell.className = 'aksi';
    const ubah = el('a', 'Ubah');
    ubah.href = `${app.dataset.base}ubah?id=${id}`;

    const form = document.createElement('form');
    form.method = 'post';
    form.action = `${app.dataset.base}hapus`;
    form.className = 'inline';
    [['csrf', app.dataset.csrf], ['id', id]].forEach(([name, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.append(input);
    });
    const hapus = el('button', 'Hapus');
    hapus.className = 'hapus';
    form.append(hapus);
    form.addEventListener('submit', (e) => {
        if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
    });

    cell.append(ubah, form);
    return cell;
}

function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    const prev = el('button', 'Sebelumnya');
    prev.disabled = info.current_page <= 1;
    prev.addEventListener('click', () => loadArticles(info.current_page - 1));

    const next = el('button', 'Berikutnya');
    next.disabled = info.current_page >= info.total_pages;
    next.addEventListener('click', () => loadArticles(info.current_page + 1));

    paginationContainer.append(prev, el('span', ` Halaman ${info.current_page} dari ${info.total_pages} `), next);
}

keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadArticles(1), 350); // kata kunci baru mulai dari halaman 1
});

loadArticles(1);
