<?php
// api/antrian_sekarang.php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    // Get currently serving queues (one per counter active)
    $stmt = $conn->query("
        SELECT q.nomor_antrian, q.status, c.nama_loket, s.nama_layanan 
        FROM queues q
        JOIN counters c ON q.counter_id = c.id
        JOIN services s ON q.service_id = s.id
        WHERE q.status = 'serving' AND DATE(q.updated_at) = CURDATE()
        ORDER BY q.updated_at DESC
    ");
    $serving = $stmt->fetchAll();

    // Get last called queue (for sound notification or main display focus)
    // We can assume the top of 'serving' is the latest, but let's be explicit if needed.

    // Also get stats per service for waiting list
    $stmt = $conn->query("
        SELECT s.nama_layanan, COUNT(q.id) as waiting_count
        FROM services s
        LEFT JOIN queues q ON s.id = q.service_id AND q.status = 'waiting' AND DATE(q.created_at) = CURDATE()
        GROUP BY s.id
    ");
    $waiting_stats = $stmt->fetchAll();

    echo json_encode([
        'status' => true,
        'data' => [
            'serving' => $serving,
            'stats' => $waiting_stats
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
}
?>