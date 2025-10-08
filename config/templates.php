<?php
/**
 * Template management functions for SIPUDA JATIM
 */

// Get templates for a specific KIB type
function getTemplatesForKIB($kib_type, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM document_templates WHERE kib_type = ? AND status = 'aktif' ORDER BY document_name");
        $stmt->execute([$kib_type]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching templates for KIB {$kib_type}: " . $e->getMessage());
        return [];
    }
}

// Get all active templates grouped by KIB type and sub_type
function getAllActiveTemplates($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM document_templates WHERE status = 'aktif' ORDER BY kib_type, document_name");
        $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($templates as $template) {
            if ($template['kib_type'] === 'B') {
                // For KIB B, use sub_type to differentiate
                if ($template['sub_type'] === 'kendaraan') {
                    $grouped['B_kendaraan'][] = $template;
                } elseif ($template['sub_type'] === 'selain_kendaraan') {
                    $grouped['B_selain_kendaraan'][] = $template;
                } else {
                    // Fallback for old templates without sub_type
                    if (stripos($template['document_name'], 'kendaraan') !== false || stripos($template['document_name'], 'motor') !== false) {
                        $grouped['B_kendaraan'][] = $template;
                    } else {
                        $grouped['B_selain_kendaraan'][] = $template;
                    }
                }
            } else {
                // For other KIB types, use the kib_type directly
                $grouped[$template['kib_type']][] = $template;
            }
        }
        return $grouped;
    } catch (PDOException $e) {
        error_log("Error fetching all templates: " . $e->getMessage());
        return [];
    }
}

// Get template by ID
function getTemplateById($template_id, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM document_templates WHERE id = ? AND status = 'aktif'");
        $stmt->execute([$template_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching template {$template_id}: " . $e->getMessage());
        return null;
    }
}

// Generate HTML for template download section
function generateTemplateDownloadSection($kib_type, $pdo) {
    $templates = getTemplatesForKIB($kib_type, $pdo);

    if (empty($templates)) {
        return '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Template dokumen belum tersedia untuk jenis aset ini.</div>';
    }

    $html = '<div class="row g-3">';

    foreach ($templates as $template) {
        $file_extension = strtolower(pathinfo($template['file_path'], PATHINFO_EXTENSION));
        $icon_class = match($file_extension) {
            'pdf' => 'bi-file-earmark-pdf text-danger',
            'docx', 'doc' => 'bi-file-earmark-word text-primary',
            default => 'bi-file-earmark-text text-secondary'
        };

        $file_size = $template['file_size'] ? number_format($template['file_size'] / 1024, 1) . ' KB' : 'Unknown';

        $html .= '
            <div class="col-md-6">
                <div class="template-item p-3 border rounded">
                    <h6 class="fw-bold mb-2">
                        <i class="' . $icon_class . ' me-2"></i>
                        ' . htmlspecialchars($template['document_name']) . '
                    </h6>
                    <p class="text-muted small mb-2">' . htmlspecialchars($template['description'] ?? 'Template dokumen') . '</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">' . $file_size . '</small>
                        <a href="' . htmlspecialchars($template['file_path']) . '" class="btn btn-sm btn-outline-primary" download>
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>';
    }

    $html .= '</div>';
    return $html;
}
?>
