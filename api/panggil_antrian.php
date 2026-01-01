<?php
// api/panggil_antrian.php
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
    $conn->beginTransaction();

    // 1. Mark currently serving at this counter as completed
    $stmt = $conn->prepare("UPDATE queues SET status = 'completed' WHERE counter_id = ? AND status = 'serving' AND DATE(updated_at) = CURDATE()");
    $stmt->execute([$counter_id]);

    // 2. Check if this counter is assigned to specific service
    $stmt = $conn->prepare("SELECT service_id FROM counters WHERE id = ?");
    $stmt->execute([$counter_id]);
    $counter = $stmt->fetch();

    $service_condition = "";
    $params = [];

    if ($counter && $counter['service_id']) {
        $service_condition = "AND service_id = ?";
        $params[] = $counter['service_id'];
    }

    // 3. Find next waiting queue
    // Order by created_at ASC (FIFO)
    $sql = "SELECT * FROM queues WHERE status = 'waiting' AND DATE(created_at) = CURDATE() $service_condition ORDER BY created_at ASC LIMIT 1 FOR UPDATE";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $next_queue = $stmt->fetch();

    if ($next_queue) {
        // 4. Update status to serving
        $updateStmt = $conn->prepare("UPDATE queues SET status = 'serving', counter_id = ? WHERE id = ?");
        $updateStmt->execute([$counter_id, $next_queue['id']]);

        $conn->commit();
        echo json_encode(['status' => true, 'message' => 'Next queue called', 'data' => $next_queue]);
    } else {
        $conn->commit();
        echo json_encode(['status' => false, 'message' => 'No waiting queues']);
    }

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
}
?>