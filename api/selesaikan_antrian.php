<?php
// api/selesaikan_antrian.php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Method not allowed']);
    exit;
}

$counter_id = $_POST['counter_id'] ?? null;

if (!$counter_id) {
    echo json_encode(['status' => false, 'message' => 'Counter ID required']);
    exit;
}

try {
    // Update currently serving to completed
    $stmt = $conn->prepare("UPDATE queues SET status = 'completed' WHERE counter_id = ? AND status = 'serving' AND DATE(updated_at) = CURDATE()");
    $stmt->execute([$counter_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => true, 'message' => 'Antrian diselesaikan']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Tidak ada antrian yang sedang berjalan di loket ini']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
}
?>