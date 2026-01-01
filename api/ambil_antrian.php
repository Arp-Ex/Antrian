<?php
// api/ambil_antrian.php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Method not allowed']);
    exit;
}

$service_id = $_POST['service_id'] ?? null;

if (!$service_id) {
    echo json_encode(['status' => false, 'message' => 'Service ID required']);
    exit;
}

try {
    // 1. Get service code
    $stmt = $conn->prepare("SELECT kode FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch();

    if (!$service) {
        echo json_encode(['status' => false, 'message' => 'Service not found']);
        exit;
    }

    $kode_layanan = $service['kode'];

    // 2. Count today's queues for this service to generate number
    // We filter by created_at >= CURDATE() to ensure daily reset logic
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM queues WHERE service_id = ? AND DATE(created_at) = CURDATE()");
    $stmt->execute([$service_id]);
    $row = $stmt->fetch();
    $next_number = $row['total'] + 1;

    // Format number: A001, B005, etc.
    $nomor_antrian = $kode_layanan . str_pad($next_number, 3, '0', STR_PAD_LEFT);

    // 3. Insert into queues
    $stmt = $conn->prepare("INSERT INTO queues (nomor_antrian, service_id, status) VALUES (?, ?, 'waiting')");
    $stmt->execute([$nomor_antrian, $service_id]);

    // Get the remaining queue count (how many ahead) being waited
    $stmt = $conn->prepare("SELECT COUNT(*) as sisa FROM queues WHERE status = 'waiting' AND service_id = ? AND id < ?");
    $last_id = $conn->lastInsertId();
    $stmt->execute([$service_id, $last_id]);
    $row_sisa = $stmt->fetch();

    echo json_encode([
        'status' => true,
        'data' => [
            'nomor_antrian' => $nomor_antrian,
            'sisa_antrian' => $row_sisa['sisa'],
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
}
?>