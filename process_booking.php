<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/db.php';

// ===== Cek login =====
if (empty($_SESSION['user_name']) || empty($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$customer_name = $_SESSION['user_name'];
$email         = $_SESSION['email'];

// ===== Hanya boleh POST =====
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// ===== Ambil data =====
$room_id     = isset($_POST['room_id']) ? (int) $_POST['room_id'] : 0;
$check_in    = trim($_POST['check_in'] ?? '');
$check_out   = trim($_POST['check_out'] ?? '');
$rooms_count = isset($_POST['rooms_count']) ? (int) $_POST['rooms_count'] : 1;

// ===== Validasi awal =====
if ($room_id <= 0 || $check_in === '' || $check_out === '' || $rooms_count < 1) {
    header("Location: room_detail.php?id=$room_id&error=Data booking tidak lengkap boo 😭");
    exit;
}

// ===== Ambil data kamar =====
$roomQuery = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $room_id LIMIT 1");
$room      = mysqli_fetch_assoc($roomQuery);

if (!$room) {
    header("Location: room_detail.php?id=$room_id&error=Kamar tidak ditemukan!");
    exit;
}

// ===== Validasi tanggal =====
$inDate  = DateTime::createFromFormat('Y-m-d', $check_in);
$outDate = DateTime::createFromFormat('Y-m-d', $check_out);

if (!$inDate || !$outDate) {
    header("Location: room_detail.php?id=$room_id&error=Format tanggal tidak valid 😭");
    exit;
}

if ($outDate <= $inDate) {
    header("Location: room_detail.php?id=$room_id&error=Tanggal check-out harus setelah check-in boo 😅");
    exit;
}

// Hitung malam
$nights = $inDate->diff($outDate)->days;
if ($nights < 1) $nights = 1;

// ===== Validasi stok =====
$currentStock = (int) $room['stock'];
if ($rooms_count > $currentStock) {
    header("Location: room_detail.php?id=$room_id&error=Stok kamar tidak cukup boo 😭 Sisa: $currentStock");
    exit;
}

// ===== Hitung total harga =====
$price_per_night = (float) $room['price'];
$total_price     = $price_per_night * $nights * $rooms_count;

// ===== Insert =====
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO bookings 
        (room_id, customer_name, email, check_in, check_out, rooms_count, total_price, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
);

if (!$stmt) {
    header("Location: room_detail.php?id=$room_id&error=Server error boo 😭");
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "issssid",
    $room_id,
    $customer_name,
    $email,
    $check_in,
    $check_out,
    $rooms_count,
    $total_price
);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: room_detail.php?id=$room_id&error=Gagal menyimpan booking boo 😭");
    exit;
}
mysqli_stmt_close($stmt);

// ===== Kurangi stok =====
mysqli_query($conn, "UPDATE rooms SET stock = stock - $rooms_count WHERE id = $room_id");

// ===== Redirect sukses =====
header("Location: my_bookings.php?success=1");
exit;
