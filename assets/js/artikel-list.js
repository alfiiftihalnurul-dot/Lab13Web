
// =====================================
// PAGINATION DAN AJAX PENCARIAN ARTIKEL
// =====================================

document.addEventListener('DOMContentLoaded', () => {

    const container = document.getElementById('daftar-artikel');
    const searchInput = document.getElementById('cari-artikel');
    const infoArtikel = document.getElementById('info-artikel');
    const pagination = document.getElementById('pagination');

    // Jalankan hanya pada halaman daftar artikel
    if (!container || !searchInput || !pagination) return;

    let currentPage = 1;
    let searchKeyword = '';
    let debounceTimer;

    // =====================================
    // MENGAMBIL DATA ARTIKEL
    // =====================================

    async function loadArtikel() {

        container.textContent = 'Memuat data artikel...';
        infoArtikel.textContent = '';
        pagination.replaceChildren();

        try {

            const params = new URLSearchParams({
                q: searchKeyword,
                page: currentPage
            });

           

      const response = await fetch(
    '/lab12artikel/api/artikel-list.php?' + params
);

if (!response.ok) {
    throw new Error('HTTP ' + response.status);
}


            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message);
            }

            // Menampilkan artikel
            container.replaceChildren();

            if (result.data.length === 0) {

                container.textContent = searchKeyword
                    ? 'Artikel yang dicari tidak ditemukan.'
                    : 'Belum ada artikel.';

            } else {

                result.data.forEach((artikel) => {

                    const card = document.createElement('div');
                    card.className = 'article-card';

                    const judul = document.createElement('h3');
                    judul.textContent = artikel.judul;

                    const isi = document.createElement('p');
                    isi.textContent = artikel.isi;

                    const tanggal = document.createElement('div');
                    tanggal.className = 'article-date';
                    tanggal.textContent =
                        'ID Artikel: ' + artikel.id_artikel;

                    card.append(judul, isi, tanggal);

                    container.appendChild(card);

                });

            }

            // Informasi jumlah artikel
            currentPage = result.pagination.currentPage;

            infoArtikel.textContent =
                'Menampilkan ' + result.data.length +
                ' dari ' + result.pagination.totalItems +
                ' artikel | Halaman ' + currentPage +
                ' dari ' + result.pagination.totalPages;

            // Membuat tombol pagination
            renderPagination(result.pagination);

        } catch (error) {

            container.textContent =
                'Gagal memuat data artikel. Silakan coba lagi.';

            infoArtikel.textContent = error.message;

            console.error(error);

        }
    }


    // =====================================
    // MEMBUAT TOMBOL PAGINATION
    // =====================================

    function renderPagination(data) {

        pagination.replaceChildren();

        if (data.totalPages <= 1) return;

        const tombolSebelumnya = document.createElement('button');
        tombolSebelumnya.textContent = 'Sebelumnya';
        tombolSebelumnya.disabled = data.currentPage <= 1;

        tombolSebelumnya.addEventListener('click', () => {
            currentPage--;
            loadArtikel();
        });

        const tombolBerikutnya = document.createElement('button');
        tombolBerikutnya.textContent = 'Berikutnya';
        tombolBerikutnya.disabled =
            data.currentPage >= data.totalPages;

        tombolBerikutnya.addEventListener('click', () => {
            currentPage++;
            loadArtikel();
        });

        pagination.append(
            tombolSebelumnya,
            tombolBerikutnya
        );

    }


    // =====================================
    // PENCARIAN AJAX DENGAN DEBOUNCE
    // =====================================

    searchInput.addEventListener('input', () => {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {

            searchKeyword = searchInput.value.trim();
            currentPage = 1;

            loadArtikel();

        }, 350);

    });


    // Memuat artikel pertama kali
    loadArtikel();

});
