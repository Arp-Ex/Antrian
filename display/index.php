<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="display-page">
        <!-- Main Display: Currently Called -->
        <div class="current-ticket">
            <div>
                <div class="current-label" id="mainService">--</div>
                <div class="current-number" id="mainNumber">---</div>
                <div class="current-label" id="mainCounter">MENUNGGU...</div>
            </div>
        </div>

        <!-- Footer: Queue List / Stats -->
        <div class="queue-list" id="queueList">
            <!-- Will be populated by JS -->
            <div class="queue-item">
                <span>...</span>
                <h4>Loading</h4>
            </div>
        </div>
    </div>

    <div id="overlay"
        style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);color:white;display:flex;justify-content:center;align-items:center;z-index:9999;cursor:pointer;">
        <h1>KLIK LAYAR UNTUK MENGAKTIFKAN SUARA</h1>
    </div>

    <script>
        // Text-to-Speech Implementation (Robot Voice)
        let lastNumber = '';
        let audioEnabled = false;

        document.getElementById('overlay').addEventListener('click', function() {
            this.style.display = 'none';
            audioEnabled = true;
            // Test voice
            speak('Layanan Antrian Siap');
        });

        function speak(text) {
            if (!audioEnabled) return;
            
            // Cancel previous speech if any
            window.speechSynthesis.cancel();

            const msg = new SpeechSynthesisUtterance();
            msg.text = text;
            msg.lang = 'id-ID'; // Try Indonesian
            msg.rate = 0.85;    // Slightly slower for better clarity
            msg.pitch = 1;

            window.speechSynthesis.speak(msg);
        }

        function fetchAntrian() {
            fetch('../api/antrian_sekarang.php')
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    updateDisplay(data.data);
                }
            })
            .catch(err => console.error(err));
        }

        function updateDisplay(data) {
            const serving = data.serving;
            const stats = data.stats;

            if (serving.length > 0) {
                const current = serving[0];
                document.getElementById('mainNumber').innerText = current.nomor_antrian;
                document.getElementById('mainService').innerText = current.nama_layanan;
                document.getElementById('mainCounter').innerText = current.nama_loket;

                if (lastNumber !== current.nomor_antrian) {
                    if (lastNumber !== '') { 
                        voiceAnnouncement(current.nomor_antrian, current.nama_loket);
                    }
                    lastNumber = current.nomor_antrian;
                }
            } else {
                document.getElementById('mainNumber').innerText = '---';
                document.getElementById('mainService').innerText = 'Istirahat / Kosong';
                document.getElementById('mainCounter').innerText = '';
            }

            // Update List
            const listDiv = document.getElementById('queueList');
            listDiv.innerHTML = '';
            if (serving.length > 1) {
                for (let i = 1; i < serving.length; i++) {
                    listDiv.innerHTML += `
                        <div class="queue-item">
                            <h4>${serving[i].nama_loket}</h4>
                            <span>${serving[i].nomor_antrian}</span>
                            <small>${serving[i].nama_layanan}</small>
                        </div>`;
                }
            }
            stats.forEach(s => {
                listDiv.innerHTML += `
                    <div class="queue-item" style="background:rgba(255,255,255,0.05)">
                        <h4>${s.nama_layanan}</h4>
                        <span style="font-size:2rem">${s.waiting_count}</span>
                        <small>Menunggu</small>
                    </div>`;
            });
        }

        function voiceAnnouncement(nomor, loket) {
            // Parse: A001 -> A, 1
            const letter = nomor.charAt(0);
            const number = parseInt(nomor.substring(1));
            
            // Format text tailored for Robot Voice naturalness
            // "Nomor Antrian... A... Satu... Silakan ke... Loket Satu"
            const text = `Nomor Antrian, ${letter}, ${number}. Silakan ke, ${loket}`;
            
            speak(text);
        }

        setInterval(fetchAntrian, 3000);
        fetchAntrian();
    </script>
</body>

</html>