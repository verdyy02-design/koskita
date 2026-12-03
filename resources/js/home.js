(function () {
    var nav = document.querySelector('.nav');
    var tombol = document.getElementById('tombolMenu');
    var menu = document.getElementById('menuUtama');
    if (!nav || !tombol || !menu) return;

    function atur(buka) {
        nav.classList.toggle('buka', buka);
        tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        tombol.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
    }

    tombol.addEventListener('click', function () {
        atur(!nav.classList.contains('buka'));
    });

    // Tutup setelah salah satu menu diklik
    menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) atur(false);
    });

    // Tutup kalau klik di luar navbar, atau tekan Esc
    document.addEventListener('click', function (e) {
        if (!nav.contains(e.target)) atur(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') atur(false);
    });

    // Tutup otomatis kalau layar dilebarkan ke ukuran komputer
    window.matchMedia('(min-width: 761px)').addEventListener('change', function (e) {
        if (e.matches) atur(false);
    });
})();

(function () {
    var dialog = document.getElementById('lightbox');
    var foto = document.getElementById('lightboxFoto');
    var judul = document.getElementById('lightboxJudul');
    var items = document.querySelectorAll('.galeri-item');
    if (!dialog || !foto || !items.length) return;

    items.forEach(function (item) {
        item.addEventListener('click', function () {
            foto.src = item.getAttribute('data-foto');
            judul.textContent = item.getAttribute('data-judul') || '';
            dialog.showModal();
        });
    });

    dialog.querySelector('.lightbox-tutup').addEventListener('click', function () {
        dialog.close();
    });

    // Klik di luar foto (area gelap) menutup
    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) dialog.close();
    });
})();


window.bukaModalUlasan = function () {
    const modal = document.getElementById('modalUlasan');

    if (modal) {
        modal.classList.add('aktif');
        document.body.style.overflow = 'hidden';
    }
};

window.tutupModalUlasan = function () {
    const modal = document.getElementById('modalUlasan');

    if (modal) {
        modal.classList.remove('aktif');
        document.body.style.overflow = '';
    }
};

document.addEventListener('DOMContentLoaded', function () {
    const jenisUlasan = document.getElementById('jenisUlasan');
    const fieldNamaKaryawan = document.getElementById('fieldNamaKaryawan');
    const inputNamaKaryawan = document.querySelector('[name="nama_karyawan"]');

    if (!jenisUlasan || !fieldNamaKaryawan) return;

    jenisUlasan.addEventListener('change', function () {
        const tentangKaryawan = this.value === 'karyawan';

        fieldNamaKaryawan.style.display = tentangKaryawan ? 'block' : 'none';

        if (inputNamaKaryawan) {
            inputNamaKaryawan.required = tentangKaryawan;

            if (!tentangKaryawan) {
                inputNamaKaryawan.value = '';
            }
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('.galeri-grid');

    if (!slider) return;

    const prev = document.querySelector('.galeri-prev');
    const next = document.querySelector('.galeri-next');

    prev?.addEventListener('click', function () {
        slider.scrollBy({
            left: -slider.clientWidth * 0.8,
            behavior: 'smooth'
        });
    });

    next?.addEventListener('click', function () {
        slider.scrollBy({
            left: slider.clientWidth * 0.8,
            behavior: 'smooth'
        });
    });
});

// ========================================
// HORIZONTAL SLIDER KAMAR & ULASAN
// ========================================

document.querySelectorAll('.kamar-slider, .ulasan-slider').forEach(slider => {
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;

    slider.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - slider.getBoundingClientRect().left;
        scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener('mouseleave', () => {
        isDown = false;
    });

    slider.addEventListener('mouseup', () => {
        isDown = false;
    });

    slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;

        e.preventDefault();

        const x = e.pageX - slider.getBoundingClientRect().left;
        const walk = (x - startX) * 1.5;

        slider.scrollLeft = scrollLeft - walk;
    });

    // ========================================
    // NAVIGASI PANAH SLIDER
    // ========================================
    window.geserSlider = function (className, arah) {
        const slider = document.querySelector('.' + className);

        if (!slider) {
            console.error('Slider tidak ditemukan:', className);
            return;
        }

        const kartu = slider.querySelector('.kartu, .ulasan-card');

        if (!kartu) return;

        const gap = parseFloat(getComputedStyle(slider).gap) || 20;
        const jarak = kartu.getBoundingClientRect().width + gap;

        slider.scrollBy({
            left: jarak * 2 * arah,
            behavior: 'smooth'
        });
    };
});

