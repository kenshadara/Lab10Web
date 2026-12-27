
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

        const response = await fetch(
            `/lab10_php_oop/api/artikel-list.php?${params}`
        );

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

    const table = document.createElement('table');

    table.border = '1';
    table.cellPadding = '10';
    table.cellSpacing = '0';

    const header = document.createElement('tr');

    ['No', 'Judul', 'Isi', 'Tanggal Dibuat', 'Aksi']
        .forEach(text => {
            const th = document.createElement('th');
            th.textContent = text;
            header.append(th);
        });

    table.append(header);

    items.forEach((item, index) => {

        const row = document.createElement('tr');

        const no = document.createElement('td');
        no.textContent =
            (currentPage - 1) * 10 + index + 1;

        const judul = document.createElement('td');
        judul.textContent = item.judul;

        const isi = document.createElement('td');
        isi.textContent = item.isi;

        const tanggal = document.createElement('td');
        tanggal.textContent = item.created_at || '-';

        const aksi = document.createElement('td');

        const edit = document.createElement('a');
        edit.textContent = 'Edit';
        edit.href =
            `/lab10_php_oop/artikel/ubah?id=${encodeURIComponent(item.id)}`;

        const hapus = document.createElement('a');
        hapus.textContent = 'Hapus';
        hapus.href =
            `/lab10_php_oop/artikel/hapus?id=${encodeURIComponent(item.id)}`;

        aksi.append(edit, document.createTextNode(' | '), hapus);

        row.append(no, judul, isi, tanggal, aksi);

        table.append(row);
    });

    listContainer.append(table);
}

// Membuat navigasi pagination
function renderPagination(info) {

    paginationContainer.replaceChildren();

    if (info.total_pages <= 1) return;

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

// Pencarian dengan debounce
keywordInput.addEventListener('input', () => {

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        loadArticles(1);
    }, 350);

});

// Memuat artikel pertama kali
loadArticles(1);
