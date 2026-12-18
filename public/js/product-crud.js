/**
 * StokIn — Loading State & Double-Submit Protection untuk CRUD Produk
 */
(function () {
    // 1. Form Tambah / Edit Produk
    document.querySelectorAll('form.js-product-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            var submitBtn = form.querySelector('[data-submit-btn]');
            if (submitBtn) {
                var loadingText = submitBtn.getAttribute('data-loading-text') || 'Sedang memproses...';
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> ' +
                    loadingText;
            }

            var loadingBanner = document.getElementById('form-loading-banner');
            if (loadingBanner) {
                loadingBanner.classList.remove('d-none');
                loadingBanner.classList.add('d-flex');
            }
        });
    });

    // 2. Filter / Pencarian Data Produk
    var filterForm = document.getElementById('product-filter-form');
    var listLoadingBanner = document.getElementById('products-loading-state');
    var listLoadingText = document.getElementById('products-loading-text');

    if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
            if (filterForm.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            filterForm.dataset.submitting = 'true';

            var filterBtn = document.getElementById('btn-filter-submit');
            if (filterBtn) {
                filterBtn.disabled = true;
                filterBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memuat...';
            }

            if (listLoadingBanner) {
                if (listLoadingText) {
                    listLoadingText.textContent = 'Memuat data produk sesuai filter... Sistem sedang memproses permintaan.';
                }
                listLoadingBanner.classList.remove('d-none');
                listLoadingBanner.classList.add('d-flex');
            }
        });
    }

    // 3. Tombol Muat Ulang / Coba Lagi / Reset Filter
    document.querySelectorAll('.js-products-reload').forEach(function (link) {
        link.addEventListener('click', function () {
            if (listLoadingBanner) {
                if (listLoadingText) {
                    listLoadingText.textContent = 'Memuat ulang data produk... Mohon tunggu.';
                }
                listLoadingBanner.classList.remove('d-none');
                listLoadingBanner.classList.add('d-flex');
            }
        });
    });

    // 4. Form Hapus Produk (mencegah klik ganda & menampilkan loading state)
    document.querySelectorAll('form.js-product-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            var message = form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus produk ini?';
            if (!window.confirm(message)) {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            var deleteBtn = form.querySelector('button[type="submit"]');
            if (deleteBtn) {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            }

            if (listLoadingBanner) {
                if (listLoadingText) {
                    listLoadingText.textContent = 'Sedang menghapus produk... Mohon tunggu.';
                }
                listLoadingBanner.classList.remove('d-none');
                listLoadingBanner.classList.add('d-flex');
            }
        });
    });
})();
