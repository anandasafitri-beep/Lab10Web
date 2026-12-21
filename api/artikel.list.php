
<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

try {
    // Membuat koneksi database
    $db = new Database();

    // Mengambil parameter pencarian dan halaman
    $keyword = trim($_GET['q'] ?? '');

    $page = filter_input(
        INPUT_GET,
        'page',
        FILTER_VALIDATE_INT
    );

    // Validasi nomor halaman
    $page = ($page && $page > 0) ? $page : 1;

    // Maksimal 10 data setiap halaman
    $perPage = 10;

    // Mengambil data artikel
    $result = $db->getArtikelPagination(
        $keyword,
        $page,
        $perPage
    );

    // Menghitung jumlah halaman
    $totalPages = $result['total_pages'];

    // Jika halaman melebihi jumlah halaman
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;

        $result = $db->getArtikelPagination(
            $keyword,
            $page,
            $perPage
        );
    }

    // Mengirim respons JSON
    echo json_encode([
        'success' => true,
        'data' => $result['data'],
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $result['total'],
            'total_pages' => $result['total_pages']
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}

const API_URL = app.dataset.api;

const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');

let currentPage = 1;
let debounceTimer = null;

// Mengambil data artikel dari API
async function loadArticles(page = 1) {

    currentPage = page;

    const keyword = keywordInput.value.trim();

    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
        q: keyword,
        page: String(currentPage)
    });

    try {

        const response = await fetch(`${API_URL}?${params}`);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Permintaan gagal');
        }

        renderArticles(result.data);
        renderPagination(result.pagination);

        statusElement.textContent =
            `${result.pagination.total} data ditemukan.`;

    } catch (error) {

        listContainer.textContent = 'Data gagal dimuat.';

        paginationContainer.replaceChildren();

        statusElement.textContent =
            'Terjadi kesalahan saat mengambil data.';

        console.error(error);
    }
}

// Menampilkan daftar artikel
function renderArticles(items) {

    listContainer.replaceChildren();

    if (items.length === 0) {

        listContainer.textContent = 'Data tidak ditemukan.';

        return;
    }

    items.forEach((item) => {

        const article = document.createElement('article');

        const title = document.createElement('h3');

        const excerpt = document.createElement('p');

        const category = document.createElement('small');

        title.textContent = item.judul;

        excerpt.textContent = item.isi;

        category.textContent =
            `${item.kategori} | ${item.status}`;

        article.append(title, category, excerpt);

        listContainer.append(article);
    });
}

// Membuat tombol pagination
function renderPagination(info) {

    paginationContainer.replaceChildren();

    if (info.total_pages <= 1) {
        return;
    }

    const prev = document.createElement('button');

    prev.textContent = 'Sebelumnya';

    prev.disabled = info.current_page <= 1;

    prev.addEventListener('click', () => {
        loadArticles(info.current_page - 1);
    });

    paginationContainer.append(prev);

    const label = document.createElement('span');

    label.textContent =
        ` Halaman ${info.current_page} dari ${info.total_pages} `;

    paginationContainer.append(label);

    const next = document.createElement('button');

    next.textContent = 'Berikutnya';

    next.disabled =
        info.current_page >= info.total_pages;

    next.addEventListener('click', () => {
        loadArticles(info.current_page + 1);
    });

    paginationContainer.append(next);
}

// Pencarian menggunakan debounce
keywordInput.addEventListener('input', () => {

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {

        loadArticles(1);

    }, 350);
});

// Memuat data pertama kali
loadArticles(1);
