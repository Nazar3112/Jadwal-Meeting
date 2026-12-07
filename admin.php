<?php
require_once 'koneksi.php';

$message = "";

// Tambah Ruangan
if (isset($_POST['add_room'])) {
    $nama_ruangan = trim($_POST['nama_ruangan']);
    if (!empty($nama_ruangan)) {
        $stmt = $conn->prepare("INSERT INTO ruangan (nama_ruangan) VALUES (?)");
        $stmt->bind_param("s", $nama_ruangan);
        $stmt->execute();
        $message = "Ruangan berhasil ditambahkan!";
    }
}

// Tambah Booking
if (isset($_POST['add_booking'])) {
    $ruangan_id   = intval($_POST['ruangan_id']);
    $nama_acara   = trim($_POST['nama_acara']);
    $penyelenggara = trim($_POST['penyelenggara']);
    $tanggal      = $_POST['tanggal'];
    $jam_mulai    = $_POST['jam_mulai'];
    $jam_selesai  = $_POST['jam_selesai'];

    if (!empty($ruangan_id) && !empty($nama_acara) && !empty($tanggal)) {
        $stmt = $conn->prepare("INSERT INTO booking (ruangan_id, nama_acara, penyelenggara, tanggal, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $ruangan_id, $nama_acara, $penyelenggara, $tanggal, $jam_mulai, $jam_selesai);
        $stmt->execute();
        $message = "Jadwal meeting berhasil ditambahkan!";
    }
}

// Update Running Text
if (isset($_POST['update_text'])) {
    $teks = trim($_POST['teks']);
    if (!empty($teks)) {
        $stmt = $conn->prepare("INSERT INTO running_text (teks) VALUES (?)");
        $stmt->bind_param("s", $teks);
        $stmt->execute();
        $message = "Running text berhasil diperbarui!";
    }
}

// Hapus Booking
if (isset($_GET['delete_booking'])) {
    $id = intval($_GET['delete_booking']);
    $conn->query("DELETE FROM booking WHERE id = $id");
    header("Location: admin.php");
    exit;
}

// Data List
$ruanganList = $conn->query("SELECT * FROM ruangan ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$bookingList = $conn->query("
    SELECT b.*, r.nama_ruangan 
    FROM booking b 
    JOIN ruangan r ON b.ruangan_id = r.id 
    ORDER BY b.tanggal DESC, b.jam_mulai ASC
")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Input Jadwal Meeting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-4">
        <h2 class="mb-4">Panel Kelola Meeting & Display</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Input Booking -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">Input Jadwal Meeting</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Ruangan</label>
                                <select name="ruangan_id" class="form-select" required>
                                    <option value="">-- Pilih Ruangan --</option>
                                    <?php foreach ($ruanganList as $r): ?>
                                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nama_ruangan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Acara / Topik</label>
                                <input type="text" name="nama_acara" class="form-control" placeholder="Contoh: Quarterly Review" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Penyelenggara / Unit</label>
                                <input type="text" name="penyelenggara" class="form-control" placeholder="Contoh: IT Dept" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Mulai</label>
                                    <input type="time" name="jam_mulai" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" name="jam_selesai" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" name="add_booking" class="btn btn-primary w-100">Simpan Jadwal</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form Tambah Ruangan & Running Text -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">Tambah Ruangan Baru</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="input-group">
                                <input type="text" name="nama_ruangan" class="form-control" placeholder="Nama Ruangan Baru" required>
                                <button type="submit" name="add_room" class="btn btn-secondary">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">Update Running Text</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <textarea name="teks" class="form-control" rows="3" placeholder="Masukkan teks pengumuman..." required></textarea>
                            </div>
                            <button type="submit" name="update_text" class="btn btn-info text-white w-100">Update Pengumuman</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Booking -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-dark text-white">Daftar Booking Meeting</div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover m-0">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Acara</th>
                            <th>Penyelenggara</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookingList)): ?>
                            <tr><td colspan="6" class="text-center text-muted">Belum ada jadwal meeting.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bookingList as $b): ?>
                                <tr>
                                    <td><?= htmlspecialchars($b['nama_ruangan']) ?></td>
                                    <td><?= htmlspecialchars($b['nama_acara']) ?></td>
                                    <td><?= htmlspecialchars($b['penyelenggara']) ?></td>
                                    <td><?= $b['tanggal'] ?></td>
                                    <td><?= substr($b['jam_mulai'], 0, 5) ?> - <?= substr($b['jam_selesai'], 0, 5) ?></td>
                                    <td>
                                        <a href="admin.php?delete_booking=<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>