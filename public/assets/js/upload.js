/* ===== UPLOAD DENGAN PREVIEW: dipakai oleh <x-file-upload> ===== */
(function () {
    document.addEventListener('change', function (e) {
        var input = e.target.closest('[data-upload-input]');
        if (!input) { return; }

        var box = input.closest('[data-upload]');
        var img = box.querySelector('[data-upload-img]');
        var ph = box.querySelector('[data-upload-placeholder]');
        var hint = box.querySelector('[data-upload-hint]');
        var err = box.querySelector('[data-upload-error]');
        var maxMb = parseFloat(box.getAttribute('data-max-mb')) || 2;
        var file = input.files && input.files[0];

        err.hidden = true;
        err.textContent = '';

        if (!file) { return; }

        // Pengecekan awal untuk kenyamanan pengguna. Validasi resmi tetap dilakukan BE.
        if (file.type.indexOf('image/') !== 0) {
            err.textContent = 'File harus berupa gambar (JPG atau PNG).';
            err.hidden = false;
            input.value = '';
            return;
        }
        if (file.size > maxMb * 1024 * 1024) {
            err.textContent = 'Ukuran file melebihi ' + maxMb + ' MB.';
            err.hidden = false;
            input.value = '';
            return;
        }

        if (box._url) { URL.revokeObjectURL(box._url); }
        box._url = URL.createObjectURL(file);

        img.src = box._url;
        img.hidden = false;
        if (ph) { ph.hidden = true; }
        hint.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
    });
})();