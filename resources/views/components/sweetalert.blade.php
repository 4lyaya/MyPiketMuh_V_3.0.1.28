<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<style>
    /* Warna latar & teks ikut tema Tailwind */
    :root {
        --swal-bg: #ffffff;
        /* bg-white */
        --swal-color: #111827;
        /* text-gray-900 */
    }

    html.dark {
        --swal-bg: #1f2937;
        /* bg-gray-800 */
        --swal-color: #f9fafb;
        /* text-gray-50 */
    }
</style>

<script>
    // SweetAlert Configuration
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition',
            cancelButton: 'px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-300 rounded-lg font-medium transition mr-3'
        },
        buttonsStyling: false
    });

    /* ---------- Alert Helpers ---------- */
    function showSuccessAlert(message, title = 'Sukses!') {
        Swal.fire({
            icon: 'success',
            title: title,
            text: message,
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        });
    }

    function showErrorAlert(message, title = 'Error!') {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#dc2626',
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        });
    }

    function showWarningAlert(message, title = 'Peringatan!') {
        Swal.fire({
            icon: 'warning',
            title: title,
            text: message,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#d97706',
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        });
    }

    function showInfoAlert(message, title = 'Informasi') {
        Swal.fire({
            icon: 'info',
            title: title,
            text: message,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#2563eb',
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        });
    }

    /* ---------- Login & Logout Success ---------- */
    function showLoginSuccess(userName = null) {
        const message = userName ?
            `Selamat datang, ${userName}! Anda berhasil login ke sistem.` :
            'Selamat datang! Anda berhasil login ke sistem.';

        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil!',
            html: message,
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false,
            position: 'top-end',
            toast: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    }

    function showLogoutSuccess() {
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil!',
            text: 'Anda telah berhasil logout dari sistem. Sampai jumpa kembali!',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            position: 'top-end',
            toast: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    }

    /* ---------- Konfirmasi ---------- */
    function confirmDelete(itemName, formId, callback = null) {
        swalWithBootstrapButtons.fire({
            title: 'Apakah Anda yakin?',
            html: `Data <strong>${itemName}</strong> akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        }).then(result => {
            if (result.isConfirmed) {
                callback ? callback() : document.getElementById(formId).submit();
            }
        });
    }

    function confirmLogout() {
        swalWithBootstrapButtons.fire({
            title: 'Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar dari sistem?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, keluar!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        }).then(result => {
            if (result.isConfirmed) {
                // Tampilkan pesan logout success sebelum submit form
                showLogoutSuccess();
                // Delay submit untuk memberi waktu melihat pesan success
                setTimeout(() => {
                    document.getElementById('logout-form').submit();
                }, 1500);
            }
        });
    }

    function confirmSubmit(formId, title = 'Konfirmasi', text = 'Apakah Anda yakin ingin menyimpan data?') {
        const form = document.getElementById(formId);
        form.addEventListener('submit', e => {
            e.preventDefault();
            swalWithBootstrapButtons.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: 'var(--swal-bg)',
                color: 'var(--swal-color)'
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    }

    /* ---------- Modal Form ---------- */
    function showAddForm(title, formId, options = {}) {
        const {
            confirmButtonText = 'Simpan', cancelButtonText = 'Batal', preConfirm = null
        } = options;
        Swal.fire({
            title: title,
            html: document.getElementById(formId).innerHTML,
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: cancelButtonText,
            showLoaderOnConfirm: true,
            preConfirm: preConfirm,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)',
            didOpen: () => {
                /* init form here */
            }
        });
    }

    function showEditForm(title, formId, data, options = {}) {
        const {
            confirmButtonText = 'Update', cancelButtonText = 'Batal', preConfirm = null
        } = options;
        Swal.fire({
            title: title,
            html: document.getElementById(formId).innerHTML,
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: cancelButtonText,
            showLoaderOnConfirm: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)',
            didOpen: () => {
                Object.keys(data).forEach(key => {
                    const input = Swal.getHtmlContainer().querySelector(`[name="${key}"]`);
                    if (!input) return;
                    if (input.type === 'checkbox') input.checked = data[key];
                    else if (input.type === 'radio') {
                        const radio = Swal.getHtmlContainer().querySelector(
                            `[name="${key}"][value="${data[key]}"]`);
                        if (radio) radio.checked = true;
                    } else input.value = data[key];
                });
            },
            preConfirm: preConfirm
        });
    }

    /* ---------- Bulk ---------- */
    function confirmBulkAction(action, count, formId) {
        swalWithBootstrapButtons.fire({
            title: `Konfirmasi ${action}`,
            html: `Apakah Anda yakin ingin ${action} <strong>${count}</strong> data?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: `Ya, ${action}!`,
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: 'var(--swal-bg)',
            color: 'var(--swal-color)'
        }).then(result => {
            if (result.isConfirmed) document.getElementById(formId).submit();
        });
    }

    /* ---------- Util ---------- */
    function showExportSuccess(filename) {
        showSuccessAlert(`Data berhasil diekspor sebagai ${filename}`, 'Ekspor Berhasil!');
    }

    function showImportSuccess(count) {
        showSuccessAlert(`${count} data berhasil diimpor`, 'Import Berhasil!');
    }

    /* ---------- Autohide tradisional ---------- */
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            ['alert-success', 'alert-error', 'alert-warning', 'alert-info', 'alert-validation']
            .forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.opacity = '0';
                    el.style.transition = 'opacity .5s';
                    setTimeout(() => el.remove(), 500);
                }
            });
        }, 5000);

        /* Session flash handler (Blade) */
        @if (session('login_success'))
            showLoginSuccess('{{ auth()->user()->name }}');
        @endif

        @if (session('logout_success'))
            showLogoutSuccess();
        @endif

        @if (session('success'))
            showSuccessAlert('{{ session('success') }}');
        @endif

        @if (session('error'))
            showErrorAlert('{{ session('error') }}');
        @endif

        @if (session('warning'))
            showWarningAlert('{{ session('warning') }}');
        @endif

        @if (session('info'))
            showInfoAlert('{{ session('info') }}');
        @endif

        @if ($errors->any())
            showErrorAlert(
                'Terjadi kesalahan dalam pengisian form. Silakan periksa kembali data Anda.');
        @endif
    });
</script>
