<?php
require_once '../helper/connection.php';

// Pastikan request method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_lembur = $_POST['id_lembur'] ?? null;
    $status = $_POST['status'] ?? null;

    if (!$id_lembur || !$status) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
        exit;
    }

    // Validasi status
    $allowed_status = ['Disetujui', 'Ditolak'];
    if (!in_array($status, $allowed_status)) {
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit;
    }

    // Update status
    $query = "UPDATE lembur SET status = ? WHERE id_lembur = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("si", $status, $id_lembur);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
}
?>
