<?php
require_once 'config/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SIPUDA JATIM - Form KIB B Peralatan & Mesin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="styles.css" rel="stylesheet" />
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm border-bottom">
        <div class="container py-3">
            <div class="row align-items-center">
                <div class="col-6 col-md-6">
                    <div class="d-flex align-items-center">
                        <!-- <div class="logo-container me-3">
                            <div class="logo-placeholder bg-primary text-white d-flex align-items-center justify-content-center">
                                <i class="bi bi-building fs-4"></i>
                            </div>
                        </div> -->
                        <div>
                            <h4 class="mb-0 fw-bold text-primary">SIPUDA JATIM</h4>
                            <p class="mb-0 text-primary small d-none d-sm-block">Sistem Informasi Proses Usulan Penghapusan Aset Daerah Jawa Timur</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-6">
                    <nav class="navbar navbar-expand-md p-0 justify-content-end">
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="mainNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold text-primary" href="penghapusan.php">Pra Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="status-usulan.php">Daftar Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-danger" href="logout.php" data-bs-toggle="tooltip" title="Keluar">
                                        <i class="bi bi-box-arrow-right fs-5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="penghapusan.php" class="text-decoration-none">Pra Usulan</a></li>
                    <li class="breadcrumb-item"><a href="daftar-barang.php" class="text-decoration-none">Daftar Barang</a></li>
                    <li class="breadcrumb-item active" aria-current="page">KIB B - Peralatan & Mesin</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-gear-fill text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">KIB B - Peralatan & Mesin</h1>
                        <p class="text-muted">Lengkapi semua dokumen yang diperlukan untuk usulan penghapusan</p>
                    </div>
                </div>
            </div>

            <!-- Equipment Type Selection -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Pilih Jenis Peralatan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check form-check-lg">
                                        <input class="form-check-input" type="radio" name="jenisPeralatan" id="kendaraan" value="kendaraan" onchange="updateDocumentTemplates()" required>
                                        <label class="form-check-label fw-semibold" for="kendaraan">
                                            <i class="bi bi-car-front me-2 text-primary"></i>Kendaraan Bermotor
                                        </label>
                                        <small class="d-block text-muted mt-1">Memerlukan penilaian teknis dari Dinas Perhubungan</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-check-lg">
                                        <input class="form-check-input" type="radio" name="jenisPeralatan" id="selainKendaraan" value="selain_kendaraan" onchange="updateDocumentTemplates()" required>
                                        <label class="form-check-label fw-semibold" for="selainKendaraan">
                                            <i class="bi bi-tools me-2 text-success"></i>Selain Kendaraan Bermotor
                                        </label>
                                        <small class="d-block text-muted mt-1">Tidak memerlukan penilaian teknis tambahan</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Document Upload Form -->
            <form id="kibBForm" method="POST" action="process-kib-b.php" enctype="multipart/form-data" onsubmit="return submitForm()">


                <!-- Required Documents -->
                <div class="row" id="documentsContainer">
                    <!-- Documents will be loaded here -->
                </div>

                <!-- Form Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="daftar-barang.php" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-send me-2"></i>Kirim Usulan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="footer-logo me-3">
                            <i class="bi bi-building text-white"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold">© 2025 BPKAD Provinsi Jawa Timur</p>
                            <small class="text-white-50">Semua hak dilindungi undang-undang</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Panduan Penggunaan</a>
                    <a href="#" class="text-white-50 text-decoration-none">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- File Preview Modal -->
    <div class="modal fade" id="filePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="previewContent"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        let requiredDocs = [];
        let uploadedFiles = {};

        const documentTemplates = {
            kendaraan: [
                {
                    id: 'ba_pengecekan',
                    title: 'Berita Acara Pengecekan BMD',
                    description: 'Reklas dari AT ke AL',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'lampiran_barang',
                    title: 'Lampiran Daftar Barang',
                    description: 'Wajib dari SIMAS',
                    required: true,
                    accept: '.xlsx,.xls,.zip,.rar'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi peralatan/mesin',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true,
                    maxFiles: 10,
                    maxTotalSize: 5 * 1024 * 1024 // 5MB
                },
                {
                    id: 'stnk',
                    title: 'Dokumen STNK',
                    description: 'Surat Tanda Nomor Kendaraan',
                    required: true,
                    accept: '.pdf,.jpg,.jpeg,.png'
                },
                {
                    id: 'bpkb',
                    title: 'Dokumen Kepemilikan Kendaraan Bermotor (BPKB)',
                    description: 'Buku Pemilik Kendaraan Bermotor',
                    required: true,
                    accept: '.pdf,.jpg,.jpeg,.png'
                },
                {
                    id: 'penaksiran_dishub',
                    title: 'Hasil Penaksiran dari Dinas Perhubungan',
                    description: 'Untuk kendaraan bermotor',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan lainnya (opsional)',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png',
                    multiple: true
                }
            ],
            selain_kendaraan: [
                {
                    id: 'ba_pengecekan',
                    title: 'Berita Acara Pengecekan BMD',
                    description: 'Reklas dari AT ke AL',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'lampiran_barang',
                    title: 'Lampiran Daftar Barang',
                    description: 'Wajib dari SIMAS',
                    required: true,
                    accept: '.xlsx,.xls,.zip,.rar'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi peralatan/mesin',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true,
                    maxFiles: 10,
                    maxTotalSize: 5 * 1024 * 1024 // 5MB
                },
                {
                    id: 'pemeriksaan_alat_besar',
                    title: 'Hasil Pemeriksaan Teknis',
                    description: 'Untuk alat besar darat dan alat besar bantu (untuk Rumah Sakit)',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan lainnya (opsional)',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png',
                    multiple: true
                }
            ]
        };

        function renderDocuments() {
            const container = document.getElementById('documentsContainer');
            container.innerHTML = '';

            requiredDocs.forEach((doc, index) => {
                const cardClass = doc.required ? 'border-danger' : 'border-info';
                const headerClass = doc.required ? 'bg-danger' : 'bg-info';
                const requiredText = doc.required ? '<span class="text-danger">*</span>' : '<span class="text-info">(Opsional)</span>';

                const docCard = `
                    <div class="col-12 mb-4">
                        <div class="card ${cardClass}">
                            <div class="card-header ${headerClass} text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    ${doc.title} ${requiredText}
                                </h6>
                                <small>${doc.description}</small>
                            </div>
                            <div class="card-body">
                                <div class="file-upload-container">
                                    <input type="file"
                                           class="form-control"
                                           id="${doc.id}"
                                           name="${doc.id}${doc.multiple ? '[]' : ''}"
                                           accept="${doc.accept}"
                                           ${doc.multiple ? 'multiple' : ''}
                                           onchange="handleFileUpload('${doc.id}', ${doc.required})">
                                    <div class="file-upload-actions mt-3" id="actions_${doc.id}" style="display: none;">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" class="btn btn-sm btn-outline-success" onclick="viewFile('${doc.id}')">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteFile('${doc.id}', ${doc.required})">
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-success" id="filename_${doc.id}"></small>
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        Format: ${doc.accept.replace(/\./g, '').toUpperCase()}
                                        ${doc.multiple ? `(Maksimal ${doc.maxFiles || 5} foto)` : ''}
                                        (Max: ${doc.maxTotalSize ? (doc.maxTotalSize / (1024 * 1024)) + 'MB total' : '5MB per file'})
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += docCard;
            });
        }

        function handleFileUpload(docId, isRequired) {
            const fileInput = document.getElementById(docId);
            const files = fileInput.files;
            const doc = requiredDocs.find(d => d.id === docId);

            if (files.length > 0) {
                // Validate max files
                if (doc.multiple && doc.maxFiles && files.length > doc.maxFiles) {
                    alert(`Maksimal ${doc.maxFiles} file untuk ${doc.title}.`);
                    fileInput.value = '';
                    return;
                }

                // Validate total size
                let totalSize = 0;
                for (let file of files) {
                    totalSize += file.size;
                }
                const maxSize = doc.maxTotalSize || (5 * 1024 * 1024); // 5MB default
                if (totalSize > maxSize) {
                    alert(`Total ukuran file terlalu besar. Maksimal ${maxSize / (1024 * 1024)}MB total.`);
                    fileInput.value = '';
                    return;
                }

                uploadedFiles[docId] = Array.from(files); // Convert to array for easier manipulation
                document.getElementById(`actions_${docId}`).style.display = 'block';

                // Show thumbnails or list
                renderFileList(docId);

                // Update card border to success
                const card = fileInput.closest('.card');
                card.classList.remove('border-danger', 'border-info');
                card.classList.add('border-success');
            }
        }

        function renderFileList(docId) {
            const files = uploadedFiles[docId];
            const filenameDiv = document.getElementById(`filename_${docId}`);
            if (!files || files.length === 0) {
                filenameDiv.innerHTML = '';
                return;
            }

            let html = `<div class="file-list mt-2">`;
            files.forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    html += `
                        <div class="file-item d-inline-block me-2 mb-2 position-relative">
                            <img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;" alt="${file.name}">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" style="width: 20px; height: 20px; padding: 0;" onclick="deleteSingleFile('${docId}', ${index})">
                                <i class="bi bi-x fs-6"></i>
                            </button>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="file-item d-inline-block me-2 mb-2 position-relative">
                            <div class="bg-light border rounded p-2" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-file-earmark fs-4 text-muted"></i>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" style="width: 20px; height: 20px; padding: 0;" onclick="deleteSingleFile('${docId}', ${index})">
                                <i class="bi bi-x fs-6"></i>
                            </button>
                        </div>
                    `;
                }
            });
            html += `</div>`;
            filenameDiv.innerHTML = html;
        }

        function deleteSingleFile(docId, index) {
            if (confirm('Apakah Anda yakin ingin menghapus file ini?')) {
                uploadedFiles[docId].splice(index, 1);
                if (uploadedFiles[docId].length === 0) {
                    delete uploadedFiles[docId];
                    document.getElementById(`actions_${docId}`).style.display = 'none';
                    // Reset card border
                    const card = document.getElementById(docId).closest('.card');
                    const doc = requiredDocs.find(d => d.id === docId);
                    card.classList.remove('border-success');
                    card.classList.add(doc.required ? 'border-danger' : 'border-info');
                } else {
                    renderFileList(docId);
                }
            }
        }

        function viewFile(docId) {
            const files = uploadedFiles[docId];
            if (!files || files.length === 0) return;

            const previewContent = document.getElementById('previewContent');
            const doc = requiredDocs.find(d => d.id === docId);

            if (files.length === 1) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    previewContent.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid" alt="Preview">`;
                } else if (file.type === 'application/pdf') {
                    previewContent.innerHTML = `<embed src="${URL.createObjectURL(file)}" type="application/pdf" width="100%" height="500px">`;
                } else {
                    previewContent.innerHTML = `<p class="text-center">Preview tidak tersedia untuk file ini.<br><strong>${file.name}</strong></p>`;
                }
            } else {
                // Gallery for multiple files
                let galleryHtml = `<div class="row g-3">`;
                files.forEach((file, index) => {
                    if (file.type.startsWith('image/')) {
                        galleryHtml += `
                            <div class="col-md-4 col-sm-6">
                                <div class="card">
                                    <img src="${URL.createObjectURL(file)}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="${file.name}">
                                    <div class="card-body p-2">
                                        <small class="text-muted">${file.name}</small>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        galleryHtml += `
                            <div class="col-md-4 col-sm-6">
                                <div class="card">
                                    <div class="card-body text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div>
                                            <i class="bi bi-file-earmark fs-1 text-muted"></i>
                                            <p class="mb-0 mt-2"><small>${file.name}</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                });
                galleryHtml += `</div>`;
                previewContent.innerHTML = galleryHtml;
            }

            new bootstrap.Modal(document.getElementById('filePreviewModal')).show();
        }

        function deleteFile(docId, isRequired) {
            if (confirm('Apakah Anda yakin ingin menghapus file ini?')) {
                document.getElementById(docId).value = '';
                delete uploadedFiles[docId];
                document.getElementById(`actions_${docId}`).style.display = 'none';
                document.getElementById(`filename_${docId}`).textContent = '';

                // Reset card border
                const card = document.getElementById(docId).closest('.card');
                card.classList.remove('border-success');
                card.classList.add(isRequired ? 'border-danger' : 'border-info');
            }
        }

        function updateDocumentTemplates() {
            const selected = document.querySelector('input[name="jenisPeralatan"]:checked');
            if (selected) {
                requiredDocs = documentTemplates[selected.value];
                renderDocuments();
            }
        }

        function submitForm() {
            // Check for missing required documents
            const missingDocs = requiredDocs
                .filter(doc => doc.required && (!uploadedFiles[doc.id] || uploadedFiles[doc.id].length === 0))
                .map(doc => doc.title);

            if (missingDocs.length > 0) {
                alert('Dokumen wajib belum lengkap:\n- ' + missingDocs.join('\n- '));
                // Scroll to first missing document
                const firstMissingId = requiredDocs.find(doc => doc.required && (!uploadedFiles[doc.id] || uploadedFiles[doc.id].length === 0)).id;
                document.getElementById(firstMissingId).scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            } else {
                // Check if jenisPeralatan is selected
                const selectedJenis = document.querySelector('input[name="jenisPeralatan"]:checked');
                if (!selectedJenis) {
                    alert('Silakan pilih jenis peralatan terlebih dahulu.');
                    document.querySelector('input[name="jenisPeralatan"]').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return false;
                }

                // Debug: Log the selected value
                console.log('Selected jenisPeralatan:', selectedJenis.value);

                if (confirm('Apakah Anda yakin ingin mengirim usulan penghapusan ini?')) {
                    // Submit the form to the server
                    document.getElementById('kibBForm').submit();
                }
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
