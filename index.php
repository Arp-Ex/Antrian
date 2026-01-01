<?php
// index.php
require_once 'config/database.php';

// Fetch services
$stmt = $conn->query("SELECT * FROM services");
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Antrian</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <div style="text-align: center; margin: 40px 0;">
            <h1>Selamat Datang</h1>
            <p>Silahkan pilih layanan untuk mengambil nomor antrian</p>
        </div>

        <div class="grid grid-2">
            <?php foreach ($services as $s): ?>
                <div class="service-btn" onclick="ambilAntrian(<?= $s['id'] ?>, '<?= $s['nama_layanan'] ?>')">
                    <div class="service-icon">🎫</div>
                    <div class="service-name">
                        <?= htmlspecialchars($s['nama_layanan']) ?>
                    </div>
                    <small>
                        <?= htmlspecialchars($s['keterangan']) ?>
                    </small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal Ticket -->
    <div id="ticketModal" class="modal">
        <div class="modal-content">
            <h3>Nomor Antrian Anda</h3>
            <div id="ticketNumber" class="ticket-number">--</div>
            <p>Layanan: <span id="serviceName" style="font-weight:bold">--</span></p>
            <p>Sisa Antrian: <span id="queueLeft">0</span></p>
            <p style="font-size: 0.9rem; color: #666; margin-top: 20px;">Silahkan menunggu panggilan.</p>
            <button class="btn btn-primary" onclick="closeModal()">Tutup</button>
        </div>
    </div>

    <script>
        function ambilAntrian(serviceId, serviceName) {
            const formData = new FormData();
            formData.append('service_id', serviceId);

            fetch('api/ambil_antrian.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        showTicket(data.data.nomor_antrian, serviceName, data.data.sisa_antrian);
                    } else {
                        alert('Gagal mengambil antrian: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan sistem');
                });
        }

        function showTicket(number, service, sisa) {
            document.getElementById('ticketNumber').innerText = number;
            document.getElementById('serviceName').innerText = service;
            document.getElementById('queueLeft').innerText = sisa;
            document.getElementById('ticketModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('ticketModal').classList.remove('active');
        }
    </script>
</body>

</html>