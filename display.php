<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Ruang Meeting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            height: 100vh;
        }
        .header-bar {
            height: 100px;
            background: rgba(30, 41, 59, 0.8);
            border-bottom: 2px solid #334155;
            padding: 10px 40px;
        }
        .digital-clock {
            font-size: 2.2rem;
            font-weight: 700;
            color: #38bdf8;
            letter-spacing: 2px;
        }
        .company-logo {
            max-height: 70px;
            object-fit: contain;
        }
        .status-badge {
            font-size: 1.8rem;
            font-weight: bold;
            padding: 15px 30px;
            border-radius: 12px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .status-occupied {
            background-color: #dc2626;
            color: #ffffff;
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.6);
            animation: pulse 2s infinite;
        }
        .status-available {
            background-color: #16a34a;
            color: #ffffff;
            box-shadow: 0 0 20px rgba(22, 163, 74, 0.6);
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.85; }
            100% { opacity: 1; }
        }
        .main-content {
            height: calc(100vh - 160px);
            padding: 30px 40px;
        }
        .card-custom {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
        }
        .footer-running-text {
            height: 60px;
            background: #0284c7;
            color: #ffffff;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 60px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header-bar d-flex justify-content-between align-items-center">
        <div>
            <div id="clock" class="digital-clock">00:00:00</div>
            <div id="date" class="text-secondary small">-- -- ----</div>
        </div>
        <h2 id="room-title" class="text-light m-0 font-weight-bold">Memuat...</h2>
        <div>
            <!-- Ganti src dengan URL/path logo perusahaan -->
            <img src="img/logo_resize.jpg" alt="Logo Perusahaan" class="company-logo">
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content container-fluid">
        <div class="row h-100 g-4">
            <!-- Left Panel: Status & Current Meeting -->
            <div class="col-md-7 d-flex flex-column">
                <div class="card-custom p-4 flex-fill d-flex flex-column justify-content-center align-items-center text-center">
                    <div id="status-container" class="mb-4">
                        <span id="status-text" class="status-badge status-available">Mengecek Status...</span>
                    </div>

                    <div id="current-details" class="w-100" style="display: none;">
                        <h4 class="text-muted text-uppercase mb-2">Acara Saat Ini</h4>
                        <h1 id="curr-subject" class="display-5 text-warning fw-bold mb-3">-</h1>
                        <p class="fs-4 mb-2">Penyelenggara: <strong id="curr-organizer" class="text-light">-</strong></p>
                        <p class="fs-4 text-info">Waktu: <span id="curr-time">-</span></p>
                    </div>

                    <div id="no-meeting-msg" class="text-muted fs-3">
                        Tidak ada aktivitas meeting saat ini.
                    </div>
                </div>
            </div>

            <!-- Right Panel: Upcoming Schedule -->
            <div class="col-md-5 d-flex flex-column">
                <div class="card-custom p-4 flex-fill">
                    <h4 class="text-light mb-3 border-bottom border-secondary pb-2">Jadwal Berikutnya Hari Ini</h4>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle">
                            <thead>
                                <tr class="text-secondary">
                                    <th>Jam</th>
                                    <th>Acara</th>
                                    <th>Oleh</th>
                                </tr>
                            </thead>
                            <tbody id="next-schedule-body">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Memuat jadwal...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Running Text Footer -->
    <div class="footer-running-text">
        <marquee id="marquee-text" behavior="scroll" direction="left">Memuat pengumuman...</marquee>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const roomId = urlParams.get('id') || 1;

        // Digital Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').innerText = `${hours}:${minutes}:${seconds}`;

            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date').innerText = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Realtime Data Fetching
        async function fetchDisplayData() {
            try {
                const response = await fetch(`api_display.php?id=${roomId}`);
                const data = await response.json();

                if (data.status === 'success') {
                    document.getElementById('room-title').innerText = data.ruangan;
                    document.getElementById('marquee-text').innerText = data.running_text;

                    const statusBadge = document.getElementById('status-text');
                    const currDetails = document.getElementById('current-details');
                    const noMeetingMsg = document.getElementById('no-meeting-msg');

                    if (data.is_busy) {
                        statusBadge.className = 'status-badge status-occupied';
                        statusBadge.innerText = 'Meeting Sedang Berjalan';

                        document.getElementById('curr-subject').innerText = data.current_meeting.nama_acara;
                        document.getElementById('curr-organizer').innerText = data.current_meeting.penyelenggara;
                        document.getElementById('curr-time').innerText = `${data.current_meeting.jam_mulai.substring(0,5)} - ${data.current_meeting.jam_selesai.substring(0,5)} WIB`;

                        currDetails.style.display = 'block';
                        noMeetingMsg.style.display = 'none';
                    } else {
                        statusBadge.className = 'status-badge status-available';
                        statusBadge.innerText = 'Ruangan Tersedia';

                        currDetails.style.display = 'none';
                        noMeetingMsg.style.display = 'block';
                    }

                    // Render Next Schedule Table
                    const tbody = document.getElementById('next-schedule-body');
                    tbody.innerHTML = '';

                    if (data.next_meetings.length > 0) {
                        data.next_meetings.forEach(item => {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td class="text-info fw-bold">${item.jam_mulai.substring(0,5)} - ${item.jam_selesai.substring(0,5)}</td>
                                <td>${item.nama_acara}</td>                                
                                <td class="text-muted">${item.penyelenggara}</td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Tidak ada jadwal tersisa hari ini.</td></tr>';
                    }
                }
            } catch (err) {
                console.error("Error fetching data:", err);
            }
        }

        // Fetch tiap 3 detik untuk realtime update
        setInterval(fetchDisplayData, 3000);
        fetchDisplayData();
    </script>
</body>
</html>