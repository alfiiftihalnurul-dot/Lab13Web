
// =====================================
// FUNGSI GET: Mengambil daftar artikel
// =====================================

async function loadArtikel() {

    const container = document.getElementById('daftar-artikel');

    // Jalankan hanya jika elemen daftar artikel tersedia
    if (!container) return;

    container.textContent = 'Memuat data artikel...';

    try {

        const response = await fetch('/lab12artikel/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message);
        }

        container.replaceChildren();

        result.data.forEach((artikel) => {

            const card = document.createElement('div');
            card.className = 'article-card';

            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;

            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            const tanggal = document.createElement('div');
            tanggal.className = 'article-date';
            tanggal.textContent = 'ID Artikel: ' + artikel.id_artikel;

            card.append(judul, isi, tanggal);

            container.appendChild(card);

        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {

        container.textContent =
            'Gagal memuat data: ' + error.message;

        console.error(error);
    }
}


// =====================================
// FUNGSI POST: Menyimpan artikel
// =====================================

const form = document.getElementById('form-artikel');

if (form) {

    form.addEventListener('submit', async (event) => {

        event.preventDefault();

        const judul = document.getElementById('judul').value.trim();
        const isi = document.getElementById('isi').value.trim();

        const pesan = document.getElementById('pesan-api');

        pesan.textContent = 'Mengirim data artikel...';

        try {

            const response = await fetch('/lab12artikel/api/artikel.php', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    judul: judul,
                    isi: isi
                })

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;

            pesan.style.color = 'green';

            form.reset();

        } catch (error) {

            pesan.textContent = 'Gagal: ' + error.message;

            pesan.style.color = 'red';

            console.error(error);
        }

    });

}


// Jalankan GET saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', loadArtikel);
