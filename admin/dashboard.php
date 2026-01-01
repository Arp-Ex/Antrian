<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Fetch Counters
$stmt = $conn->query("SELECT * FROM counters");
$counters = $stmt->fetchAll();

// Fetch Today's Stats
$stmt = $conn->query("SELECT status, COUNT(*) as count FROM queues WHERE DATE(created_at) = CURDATE() GROUP BY status");
$statsData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$waiting = $statsData['waiting'] ?? 0;
$serving = $statsData['serving'] ?? 0;
$completed = $statsData['completed'] ?? 0;
$skipped = $statsData['skipped'] ?? 0; // if implemented

// Fetch Today's Queues List
$stmt = $conn->query("
    SELECT q.*, s.nama_layanan, c.nama_loket 
    FROM queues q 
    JOIN services s ON q.service_id = s.id 
    LEFT JOIN counters c ON q.counter_id = c.id 
    WHERE DATE(q.created_at) = CURDATE() 
    ORDER BY q.id DESC
");
$queues = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .control-panel {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <h3>Dashboard Admin</h3>
        <div>
            <span>Halo,
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </span>
            <a href="action.php?act=logout" class="btn btn-danger"
                style="margin-left: 10px; padding: 5px 15px; font-size: 0.9rem;">Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- Stats -->
        <div class="grid grid-3" style="margin-top: 20px;">
            <div class="card stat-card">
                <h3>Menunggu</h3>
                <div class="stat-number" style="color:var(--warning)">
                    <?= $waiting ?>
                </div>
            </div>
            <div class="card stat-card">
                <h3>Sedang Dilayani</h3>
                <div class="stat-number" style="color:var(--primary)">
                    <?= $serving ?>
                </div>
            </div>
            <div class="card stat-card">
                <h3>Selesai</h3>
                <div class="stat-number" style="color:var(--success)">
                    <?= $completed ?>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <div class="card">
            <h3>Panel Kontrol</h3>
            <div class="control-panel">
                <?php foreach ($counters as $c): ?>
                    <div style="border:1px solid #ddd; padding:15px; border-radius:8px; text-align:center;">
                        <h4>
                            <?= htmlspecialchars($c['nama_loket']) ?>
                        </h4>
                        <div style="display:flex; gap:5px; justify-content:center;">
                            <button class="btn btn-primary" onclick="panggilAntrian(<?= $c['id'] ?>)">Panggil</button>
                            <button class="btn btn-success" onclick="selesaikanAntrian(<?= $c['id'] ?>)">Selesai</button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div style="margin-left: auto; align-self: center;">
                    <button class="btn btn-danger" onclick="resetAntrian()">Reset Antrian Harian</button>
                </div>
            </div>
        </div>

        <!-- Queue List -->
        <div class="card">
            <h3>Riwayat Antrian Hari Ini</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Antrian</th>
                        <th>Layanan</th>
                        <th>Loket</th>
                        <th>Status</th>
                        <th>Waktu Ambil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($queues as $q): ?>
                        <tr>
                            <td><strong>
                                    <?= htmlspecialchars($q['nomor_antrian']) ?>
                                </strong></td>
                            <td>
                                <?= htmlspecialchars($q['nama_layanan']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($q['nama_loket'] ?? '-') ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= $q['status'] ?>">
                                    <?= strtoupper($q['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= date('H:i', strtotime($q['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function panggilAntrian(counterId) {
            // Remove confirm for faster workflow
            // if (!confirm('Panggil antrian berikutnya?')) return;

            const formData = new FormData();
            formData.append('counter_id', counterId);

            fetch('../api/panggil_antrian.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        // alert('Memanggil: ' + data.data.nomor_antrian);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => console.error(err));
        }

        function selesaikanAntrian(counterId) {
            const formData = new FormData();
            formData.append('counter_id', counterId);

            fetch('../api/selesaikan_antrian.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
        }

        function resetAntrian() {
            if (!confirm('Yakin ingin mereset SEMUA data antrian hari ini?')) return;

            fetch('../api/reset_antrian.php', { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                });
        }
    </script>
</body>

</html>