<?php
require_once 'config/database.php';
require_once 'config/auth.php';
require_once 'config/templates.php';

// Require user to be logged in
requireLogin();

// Get the ID from the URL
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header('Location: status-usulan.php');
    exit;
}

// Fetch proposal details and check if it's in revision status
try {
    $stmt = $pdo->prepare("
        SELECT up.*, ja.nama_jenis, s.nama_skpd
        FROM usulan_penghapusan up
        LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
        LEFT JOIN skpd s ON up.skpd_id = s.id
        WHERE up.id = ?
    ");
    $stmt->execute([$id]);
    $proposal = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$proposal) {
        header('Location: status-usulan.php');
        exit;
    }

    if ($proposal['status_usulan'] !== 'revisi') {
        header('Location: status-usulan.php');
        exit;
    }

    // Get KIB category for dynamic document loading
    $kib_category = $proposal['jenis_aset_id'];
    $kib_name = $proposal['nama_jenis'] ?? 'KIB ' . $kib_category;

    // Fetch documents that need revision (status_validasi = 'tidak_sesuai')
    $stmt_docs = $pdo->prepare("
        SELECT du.*, ja.nama_jenis
        FROM dokumen_usulan du
        LEFT JOIN jenis_aset ja ON du.jenis_dokumen = ja.kode_jenis
        WHERE du.usulan_id = ? AND du.status_validasi = 'tidak_sesuai'
        ORDER BY du.jenis_dokumen, du.uploaded_at DESC
    ");
    $stmt_docs->execute([$id]);
    $documents_needing_revision = $stmt_docs->fetchAll(PDO::FETCH_ASSOC);

    // Get unique document types that need revision
    $document_types_needing_revision = [];
    foreach ($documents_needing_revision as $doc) {
        if (!in_array($doc['jenis_dokumen'], $document_types_needing_revision)) {
            $document_types_needing_revision[] = $doc['jenis_dokumen'];
        }
    }

} catch (PDOException $e) {
    error_log("Error fetching proposal data: " . $e->getMessage());
    header('Location: status-usulan.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Upload Dokumen Tambahan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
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
                                    <a class="nav-link" href="penghapusan.php">Pra Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold text-primary" href="status-usulan.php">Daftar Usulan</a>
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
                    <li class="breadcrumb-item"><a href="status-usulan.php" class="text-decoration-none">Status Usulan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Upload Dokumen Tambahan</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-upload text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Upload Dokumen Tambahan</h1>
                        <p class="text-muted">Usulan #<?php echo htmlspecialchars($id); ?> - <?php echo htmlspecialchars($kib_name); ?></p>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Berhasil!</strong> Dokumen tambahan telah berhasil diunggah dan menggantikan dokumen sebelumnya.
                            Usulan telah dikembalikan ke Admin untuk proses validasi ulang.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Gagal!</strong> <?php echo htmlspecialchars(urldecode($_GET['error'])); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Document Upload Form -->
            <form id="uploadForm" method="POST" action="process-upload-tambahan.php" enctype="multipart/form-data" onsubmit="return submitForm()">
                <input type="hidden" name="usulan_id" value="<?php echo htmlspecialchars($id); ?>">

                <!-- Required Documents -->
                <div class="row" id="documentsContainer">
                    <!-- Documents will be loaded here -->
                </div>

                <!-- Form Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="status-usulan.php" class="btn btn-outline-secondary btn-lg px-4">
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

        // Generate document templates based on KIB category and documents needing revision
        const documentTemplates = {
            'B': {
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
                        accept: '.xlsx,.xls'
                    },
                    {
                        id: 'dokumentasi',
                        title: 'Dokumentasi Fisik',
                        description: 'Foto kondisi peralatan/mesin',
                        required: true,
                        accept: '.jpg,.jpeg,.png',
                        multiple: true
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
                        accept: '.xlsx,.xls'
                    },
                    {
                        id: 'dokumentasi',
                        title: 'Dokumentasi Fisik',
                        description: 'Foto kondisi peralatan/mesin',
                        required: true,
                        accept: '.jpg,.jpeg,.png',
                        multiple: true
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
            },
            'C': [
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
                    accept: '.xlsx,.xls'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi gedung/bangunan',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan untuk mendukung usulan penghapusan',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                }
            ],
            'D': [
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
                    accept: '.xlsx,.xls'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi gedung/bangunan',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan untuk mendukung usulan penghapusan',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                }
            ],
            'E': [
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
                    accept: '.xlsx,.xls'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi buku/perpustakaan',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true
                },
                {
                    id: 'ba_kematian',
                    title: 'Berita Acara Kematian Ternak',
                    description: 'Dokumen kematian hewan ternak',
                    required: true,
                    accept: '.pdf,.doc,.docx',
                    template: 'templates/template_ba_kematian_ternak.docx'
                },
                {
                    id: 'surat_pernyataan',
                    title: 'Surat Pernyataan Pengguna Barang',
                    description: 'Pernyataan dari pengguna barang',
                    required: true,
                    accept: '.pdf,.doc,.docx',
                    template: 'templates/template_surat_pernyataan_selain_kendaraan.docx'
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan untuk mendukung usulan penghapusan',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                }
            ],
            'F': [
                {
                    id: 'lampiran_barang',
                    title: 'Lampiran Daftar Barang',
                    description: 'Wajib dari SIMAS',
                    required: true,
                    accept: '.xlsx,.xls'
                },
                {
                    id: 'surat_pernyataan',
                    title: 'Surat Pernyataan Pengguna Barang',
                    description: 'Pernyataan dari pengguna barang',
                    required: true,
                    accept: '.pdf,.doc,.docx',
                    template: 'templates/template_surat_pernyataan_selain_kendaraan.docx'
                },
                {
                    id: 'pemeriksaan_kominfo',
                    title: 'Hasil Pemeriksaan Teknis dari Dinas Kominfo/BRIDA',
                    description: 'Pemeriksaan teknis untuk KDP & ATB',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan yang mendukung penghapusan',
                    required: false,
                    accept: '.pdf,.doc,.docx'
                }
            ],
            'Persediaan': [
                {
                    id: 'lampiran_barang',
                    title: 'Lampiran Daftar Barang',
                    description: 'Wajib dari SIMAS',
                    required: true,
                    accept: '.xlsx,.xls'
                },
                {
                    id: 'dokumentasi',
                    title: 'Dokumentasi Fisik',
                    description: 'Foto kondisi obat-obatan/barang medis',
                    required: true,
                    accept: '.jpg,.jpeg,.png',
                    multiple: true
                },
                {
                    id: 'surat_pernyataan',
                    title: 'Surat Pernyataan Pengguna Barang',
                    description: 'Pernyataan dari pengguna barang',
                    required: true,
                    accept: '.pdf,.doc,.docx'
                },
                {
                    id: 'dok_pendukung',
                    title: 'Dokumen Pendukung',
                    description: 'Dokumen tambahan untuk mendukung usulan penghapusan',
                    required: false,
                    accept: '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                }
            ]
        };

        function renderDocuments() {
            const container = document.getElementById('documentsContainer');
            container.innerHTML = '';

            // Get KIB category from PHP
            let kibCategory = '<?php echo $kib_category; ?>';

            // Map 'C & D' to 'C' since they have the same templates
            if (kibCategory === 'C & D') {
                kibCategory = 'C';
            }

            // Get documents that need revision
            const documentsNeedingRevision = <?php echo json_encode($document_types_needing_revision); ?>;

            // Filter templates based on KIB category and documents needing revision
            let availableDocs = [];

            if (documentTemplates[kibCategory]) {
                if (typeof documentTemplates[kibCategory] === 'object' && !Array.isArray(documentTemplates[kibCategory])) {
                    // For KIB B with kendaraan and selain_kendaraan arrays
                    let combinedDocs = [
                        ...documentTemplates[kibCategory].kendaraan,
                        ...documentTemplates[kibCategory].selain_kendaraan
                    ];
                    // Remove duplicates before filtering
                    combinedDocs = combinedDocs.filter((doc, index, self) => self.findIndex(d => d.id === doc.id) === index);
                    availableDocs = combinedDocs.filter(doc =>
                        documentsNeedingRevision.includes(doc.id)
                    );
                } else {
                    availableDocs = documentTemplates[kibCategory].filter(doc =>
                        documentsNeedingRevision.includes(doc.id)
                    );
                }
            }

            // Remove duplicates based on doc.id
            availableDocs = availableDocs.filter((doc, index, self) => self.findIndex(d => d.id === doc.id) === index);

            if (availableDocs.length === 0) {
                container.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Tidak ada dokumen yang perlu direvisi untuk kategori <?php echo htmlspecialchars($kib_name); ?>.
                        </div>
                    </div>
                `;
                return;
            }

            requiredDocs = availableDocs;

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
                                        Format: ${doc.accept.replace(/\\./g, '').toUpperCase()}
                                        ${doc.multiple ? '(Maksimal 5 file)' : ''}
                                        (Max: 5MB per file)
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

            if (files.length > 0) {
                // Validate file size
                for (let file of files) {
                    if (file.size > 5 * 1024 * 1024) { // 5MB
                        alert('Ukuran file terlalu besar. Maksimal 5MB per file.');
                        fileInput.value = '';
                        return;
                    }
                }

                uploadedFiles[docId] = files;
                document.getElementById(`actions_${docId}`).style.display = 'block';

                // Show filename(s)
                const filenameDiv = document.getElementById(`filename_${docId}`);
                if (files.length === 1) {
                    filenameDiv.textContent = `File: ${files[0].name}`;
                } else {
                    filenameDiv.textContent = `${files.length} file(s) dipilih`;
                }

                // Update card border to success
                const card = fileInput.closest('.card');
                card.classList.remove('border-danger', 'border-info');
                card.classList.add('border-success');
            }
        }

        function viewFile(docId) {
            const files = uploadedFiles[docId];
            if (!files || files.length === 0) return;

            const file = files[0];
            const previewContent = document.getElementById('previewContent');

            if (file.type.startsWith('image/')) {
                previewContent.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-fluid" alt="Preview">`;
            } else if (file.type === 'application/pdf') {
                previewContent.innerHTML = `<embed src="${URL.createObjectURL(file)}" type="application/pdf" width="100%" height="500px">`;
            } else {
                previewContent.innerHTML = `<p class="text-center">Preview tidak tersedia untuk file ini.<br><strong>${file.name}</strong></p>`;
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
                if (confirm('Apakah Anda yakin ingin mengirim usulan penghapusan ini?')) {
                    // Submit the form to the server
                    document.getElementById('uploadForm').submit();
                }
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderDocuments();

            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>