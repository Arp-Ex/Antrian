<?php
// api/reset_antrian.php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Method not allowed']);
    exit;
}

// Basic security check (in real app, use session check)
// $password = $_POST['password'] ?? '';
// if ($password !== 'admin_secret') ...

try {
    // Soft delete or Hard delete?
    // Requirement: Reset antrian harian.
    // Let's delete all queues for today to reset counters.
    // Or just TRUNCATE if it's a hard reset.
    // Let's stick to deleting today's data to keep history if needed (though structure is simple)
    // Actually, TRUNCATE is cleaner for ID reset but we want to keep history? 
    // "Reset antrian harian" usually means start from 1. 
    // To start from 1 properly, we'd need to handle number generation carefully or truncate.
    // The ambil_antrian number generation counts today's records. 
    // So deleting today's records serves the purpose of resetting numbers for TODAY.

    $stmt = $conn->prepare("DELETE FROM queues WHERE DATE(created_at) = CURDATE()");
    $stmt->execute();

    echo json_encode(['status' => true, 'message' => 'Queue data for today has been reset']);

} catch (Exception $e) {
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
}
?>