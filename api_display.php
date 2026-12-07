<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

$room_id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$today = date('Y-m-d');
$now = date('H:i:s');

// Fetch Info Ruangan
$stmtRoom = $conn->prepare("SELECT nama_ruangan FROM ruangan WHERE id = ?");
$stmtRoom->bind_param("i", $room_id);
$stmtRoom->execute();
$resRoom = $stmtRoom->get_result();
$room = $resRoom->fetch_assoc();

if (!$room) {
    echo json_encode(['status' => 'error', 'message' => 'Ruangan tidak ditemukan']);
    exit;
}

// Check Meeting Berjalan Saat Ini
$stmtCurrent = $conn->prepare("
    SELECT * FROM booking 
    WHERE ruangan_id = ? AND tanggal = ? AND jam_mulai <= ? AND jam_selesai >= ? 
    ORDER BY jam_mulai ASC LIMIT 1
");
$stmtCurrent->bind_param("isss", $room_id, $today, $now, $now);
$stmtCurrent->execute();
$currentMeeting = $stmtCurrent->get_result()->fetch_assoc();

// Check Jadwal Berikutnya Hari Ini
$stmtNext = $conn->prepare("
    SELECT * FROM booking 
    WHERE ruangan_id = ? AND tanggal = ? AND jam_mulai > ? 
    ORDER BY jam_mulai ASC
");
$stmtNext->bind_param("iss", $room_id, $today, $now);
$stmtNext->execute();
$nextMeetings = $stmtNext->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch Running Text
$resText = $conn->query("SELECT teks FROM running_text ORDER BY id DESC LIMIT 1");
$runningText = $resText->fetch_assoc()['teks'] ?? '';

echo json_encode([
    'status' => 'success',
    'ruangan' => $room['nama_ruangan'],
    'is_busy' => $currentMeeting ? true : false,
    'current_meeting' => $currentMeeting,
    'next_meetings' => $nextMeetings,
    'running_text' => $runningText
]);
?>