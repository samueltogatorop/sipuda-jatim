<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin']);

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['template_file'])) {
    $kib_type_input = $_POST['kib_type'] ?? '';
    $document_name = $_POST['document_name'] ?? '';
    $description = $_POST['description'] ?? '';

    if (empty($kib_type_input) || empty($document_name)) {
        $error = "KIB Type dan Nama Dokumen harus diisi!";
    } else {
        // Map the input values to database values
        $kib_type_mapping = [
            'B_kendaraan' => ['kib_type' => 'B', 'sub_type' => 'kendaraan'],
            'B_selain_kendaraan' => ['kib_type' => 'B', 'sub_type' => 'selain_kendaraan'],
            'C & D' => ['kib_type' => 'C & D', 'sub_type' => ''],
            'E' => ['kib_type' => 'E', 'sub_type' => ''],
            'F' => ['kib_type' => 'F', 'sub_type' => ''],
            'Persediaan' => ['kib_type' => 'Persediaan', 'sub_type' => '']
        ];

        $mapping = $kib_type_mapping[$kib_type_input] ?? null;
        if (!$mapping) {
            $error = "Tipe KIB tidak valid!";
        } else {
            $file = $_FILES['template_file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../templates/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['doc', 'docx', 'pdf', 'xls', 'xlsx'];

                if (!in_array($file_extension, $allowed_extensions)) {
                    $error = "Format file tidak didukung. Gunakan format: " . implode(', ', $allowed_extensions);
                } elseif ($file['size'] > 10 * 1024 * 1024) { // 10MB limit
                    $error = "Ukuran file terlalu besar. Maksimal 10MB.";
                } else {
                    $new_filename = 'template_' . time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $document_name) . '.' . $file_extension;
                    $file_path = $upload_dir . $new_filename;

                    if (move_uploaded_file($file['tmp_name'], $file_path)) {
                        try {
                            $stmt = $pdo->prepare("INSERT INTO document_templates (kib_type, sub_type, document_name, description, file_path, file_size, uploaded_by, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'aktif')");
                            $stmt->execute([$mapping['kib_type'], $mapping['sub_type'], $document_name, $description, $file_path, $file['size'], $_SESSION['user_id']]);
                            $success = "Template berhasil diupload!";
                        } catch (PDOException $e) {
                            $error = "Error menyimpan data: " . $e->getMessage();
                            unlink($file_path); // Delete uploaded file if database insert fails
                        }
                    } else {
                        $error = "Gagal mengupload file!";
                    }
                }
            } else {
                $error = "Error upload file: " . $file['error'];
            }
        }
    }
}

// Handle delete template
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $template_id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("SELECT file_path FROM document_templates WHERE id = ?");
        $stmt->execute([$template_id]);
        $template = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($template) {
            // Delete file from server
            if (file_exists($template['file_path'])) {
                unlink($template['file_path']);
            }

            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM document_templates WHERE id = ?");
            $stmt->execute([$template_id]);
            $success = "Template berhasil dihapus!";
        }
    } catch (PDOException $e) {
        $error = "Error menghapus template: " . $e->getMessage();
    }
}

// Handle toggle status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $template_id = $_GET['toggle'];
    try {
        $stmt = $pdo->prepare("UPDATE document_templates SET status = CASE WHEN status = 'aktif' THEN 'nonaktif' ELSE 'aktif' END WHERE id = ?");
        $stmt->execute([$template_id]);
        $success = "Status template berhasil diubah!";
    } catch (PDOException $e) {
        $error = "Error mengubah status: " . $e->getMessage();
    }
}

// Get all templates
try {
    $stmt = $pdo->query("SELECT dt.*, u.username as uploader_name FROM document_templates dt LEFT JOIN users u ON dt.uploaded_by = u.id ORDER BY dt.kib_type, dt.created_at DESC");
    $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $templates = [];
    $error = "Error mengambil data template: " . $e->getMessage();
}

// Group templates by KIB type and sub_type
$grouped_templates = [];
foreach ($templates as $template) {
    if ($template['kib_type'] === 'B') {
        // For KIB B, use sub_type to differentiate
        if ($template['sub_type'] === 'kendaraan') {
            $grouped_templates['B_kendaraan'][] = $template;
        } elseif ($template['sub_type'] === 'selain_kendaraan') {
            $grouped_templates['B_selain_kendaraan'][] = $template;
        } else {
            // Fallback for old templates without sub_type
            if (stripos($template['document_name'], 'kendaraan') !== false || stripos($template['document_name'], 'motor') !== false) {
                $grouped_templates['B_kendaraan'][] = $template;
            } else {
                $grouped_templates['B_selain_kendaraan'][] = $template;
            }
        }
    } else {
        // For other KIB types, use the kib_type directly
        $grouped_templates[$template['kib_type']][] = $template;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Kelola Template Dokumen</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        #wrapper {
            display: flex;
            transition: all 0.3s ease;
        }
        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background-color: #0d6efd;
            color: white;
            transition: all 0.3s ease;
            position: fixed;
            height: 100%;
            z-index: 1000;
        }
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -250px;
        }
        #page-content-wrapper {
            flex-grow: 1;
            margin-left: 250px;
            transition: all 0.3s ease;
            padding: 20px;
        }
        #wrapper.toggled #page-content-wrapper {
            margin-left: 0;
        }
        .sidebar-heading {
            padding: 20px 15px;
            font-size: 1.2rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
        }
        .sidebar-heading .btn-toggle {
            color: white;
        }
        .sidebar-list .list-group-item {
            background-color: transparent;
            color: white;
            border: none;
            padding: 15px 20px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        .sidebar-list .list-group-item:hover,
        .sidebar-list .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: bold;
        }
        .sidebar-list .list-group-item i {
            font-size: 1.2rem;
            width: 30px;
        }
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar-footer a {
            color: white;
            text-decoration: none;
        }
        @media (max-width: 992px) {
            #sidebar-wrapper {
                margin-left: -250px;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                margin-left: 0;
            }
            #wrapper.toggled #page-content-wrapper {
                margin-left: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="bi bi-building me-2"></i>SIPUDA JATIM
            </div>
            <div class="list-group list-group-flush sidebar-list">
                <a href="superadmin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="data-skpd.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-building me-2"></i>Data SKPD
                </a>
                <a href="data-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i>Data Admin
                </a>
                <a href="manage-templates.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-file-earmark-text me-2"></i>Kelola Template
                </a>
                <a href="pra-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-earmark-text me-2"></i>Pra Usulan
                </a>
                <a href="proses-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-gear me-2"></i>Proses Usulan
                </a>
                <a href="laporan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-graph-up me-2"></i>Laporan
                </a>
            </div>
            <div class="sidebar-footer">
                <div class="text-white">
                    <i class="bi bi-person-circle me-1"></i>Superadmin
                </div>
                <a href="../logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-light bg-light border-bottom sticky-top">
                <button class="btn btn-primary" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </nav>
            <div class="container-fluid">
                <div class="row mt-4 mb-3">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold text-primary mb-0">Kelola Template Dokumen</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">

                        <!-- Alert Messages -->
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Upload Form -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-upload"></i> Upload Template Baru
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="kib_type" class="form-label">Tipe KIB <span class="text-danger">*</span></label>
                                            <select class="form-select" id="kib_type" name="kib_type" required>
                                                <option value="">Pilih Tipe KIB</option>
                                                <option value="B_kendaraan">KIB B - Peralatan & Mesin (Kendaraan Bermotor)</option>
                                                <option value="B_selain_kendaraan">KIB B - Peralatan & Mesin (Selain Kendaraan Bermotor)</option>
                                                <option value="C & D">KIB C & D - Bangunan, Jalan, Jembatan dan Irigasi</option>
                                                <option value="E">KIB E - Hewan Ternak Mati</option>
                                                <option value="F">KIB F - KDP & ATB</option>
                                                <option value="Persediaan">Persediaan - Obat-obatan & Barang Medis</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="document_name" class="form-label">Nama Dokumen <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="document_name" name="document_name" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="description" class="form-label">Deskripsi</label>
                                            <input type="text" class="form-control" id="description" name="description">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="template_file" class="form-label">File Template <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control" id="template_file" name="template_file" accept=".doc,.docx,.pdf,.xls,.xlsx" required>
                                            <div class="form-text">Format: DOC, DOCX, PDF, XLS, XLSX. Maksimal 10MB.</div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-upload"></i> Upload Template
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Templates List -->
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-table me-2"></i> Daftar Template Dokumen
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($grouped_templates)): ?>
                                    <div class="text-center text-muted">
                                        <i class="bi bi-file-earmark-x" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada template yang diupload.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="accordion" id="templatesAccordion">
                                        <?php
                                        $kib_labels = [
                                            'B_kendaraan' => 'KIB B - Peralatan & Mesin (Kendaraan Bermotor)',
                                            'B_selain_kendaraan' => 'KIB B - Peralatan & Mesin (Selain Kendaraan Bermotor)',
                                            'C & D' => 'KIB C & D - Bangunan, Jalan, Jembatan dan Irigasi',
                                            'E' => 'KIB E - Hewan Ternak Mati',
                                            'F' => 'KIB F - KDP & ATB',
                                            'Persediaan' => 'Persediaan - Obat-obatan & Barang Medis'
                                        ];
                                        $ordered_kib_types = ['B_kendaraan', 'B_selain_kendaraan', 'C & D', 'E', 'F', 'Persediaan'];
                                        $collapse_index = 0;
                                        foreach ($ordered_kib_types as $kib_type):
                                            if (!isset($grouped_templates[$kib_type]) || empty($grouped_templates[$kib_type])) continue;
                                            $templates = $grouped_templates[$kib_type];
                                            $label = $kib_labels[$kib_type] ?? "KIB $kib_type";
                                            $collapse_id = "collapse" . $collapse_index;
                                        ?>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading<?php echo $collapse_index; ?>">
                                                    <button class="accordion-button <?php echo $collapse_index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapse_id; ?>" aria-expanded="<?php echo $collapse_index === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo $collapse_id; ?>">
                                                        <i class="bi bi-folder me-2"></i> <?php echo htmlspecialchars($label); ?> (<?php echo count($templates); ?> template)
                                                    </button>
                                                </h2>
                                                <div id="<?php echo $collapse_id; ?>" class="accordion-collapse collapse <?php echo $collapse_index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $collapse_index; ?>" data-bs-parent="#templatesAccordion">
                                                    <div class="accordion-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-hover">
                                                                <thead class="table-dark">
                                                                    <tr>
                                                                        <th>Nama Dokumen</th>
                                                                        <th>Deskripsi</th>
                                                                        <th>Uploader</th>
                                                                        <th>Ukuran</th>
                                                                        <th>Status</th>
                                                                        <th>Tanggal Upload</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($templates as $template): ?>
                                                                        <tr>
                                                                            <td><?php echo htmlspecialchars($template['document_name']); ?></td>
                                                                            <td><?php echo htmlspecialchars($template['description'] ?? '-'); ?></td>
                                                                            <td><?php echo htmlspecialchars($template['uploader_name'] ?? 'Unknown'); ?></td>
                                                                            <td><?php echo number_format($template['file_size'] / 1024, 1); ?> KB</td>
                                                                            <td>
                                                                                <span class="badge <?php echo $template['status'] === 'aktif' ? 'bg-success' : 'bg-secondary'; ?>">
                                                                                    <?php echo ucfirst($template['status']); ?>
                                                                                </span>
                                                                            </td>
                                                                            <td><?php echo date('d/m/Y H:i', strtotime($template['created_at'])); ?></td>
                                                                            <td>
                                                                                <div class="btn-group" role="group">
                                                                                    <a href="<?php echo htmlspecialchars($template['file_path']); ?>" class="btn btn-sm btn-outline-primary" target="_blank" title="Download">
                                                                                        <i class="bi bi-download"></i>
                                                                                    </a>
                                                                                    <a href="?toggle=<?php echo $template['id']; ?>" class="btn btn-sm btn-outline-warning" title="Toggle Status" onclick="return confirm('Apakah Anda yakin ingin mengubah status template ini?')">
                                                                                        <i class="bi bi-toggle-<?php echo $template['status'] === 'aktif' ? 'on' : 'off'; ?>"></i>
                                                                                    </a>
                                                                                    <a href="?delete=<?php echo $template['id']; ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus template ini?')">
                                                                                        <i class="bi bi-trash"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                            $collapse_index++;
                                        endforeach;
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('wrapper').classList.toggle('toggled');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
