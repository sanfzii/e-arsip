// =============================================
// E-Arsip Mahasiswa - Custom JavaScript
// Vanilla JS only
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ── Auto-dismiss flash alerts after 5 seconds ──
    var alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            var closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.click();
            }
        }, 5000);
    });

    // ── Confirm before delete ──
    var deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                e.preventDefault();
            }
        });
    });

    // ── File size validation (client-side) ──
    var fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            var file = this.files[0];
            if (file) {
                var maxSize = 10 * 1024 * 1024; // 10 MB

                // Validate file size
                if (file.size > maxSize) {
                    alert('File terlalu besar. Maksimal 10 MB.');
                    this.value = '';
                    return;
                }

                // Validate file extension
                var allowedExtensions = ['pdf', 'doc', 'docx'];
                var fileName = file.name;
                var fileExtension = fileName.split('.').pop().toLowerCase();

                if (allowedExtensions.indexOf(fileExtension) === -1) {
                    alert('Tipe file tidak diizinkan. Hanya PDF, DOC, dan DOCX.');
                    this.value = '';
                    return;
                }
            }
        });
    });

});
