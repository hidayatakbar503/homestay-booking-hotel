<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';

// Pastikan admin login
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// CEK ID BOOKING
if (!isset($_GET['id'])) {
    die("ID booking tidak valid");
}

$id = (int) $_GET['id'];

// Ambil data booking
$q = mysqli_query(
    $conn,
    "SELECT b.*, r.name AS room_name, r.price AS room_price
     FROM bookings b
     JOIN rooms r ON b.room_id = r.id
     WHERE b.id = $id LIMIT 1"
);

$booking = mysqli_fetch_assoc($q);

if (!$booking) {
    die("Booking tidak ditemukan.");
}


// ================= UPDATE BOOKING ================= //
if (isset($_POST['update'])) {

    $name   = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $checkin  = $_POST['check_in'];
    $checkout = $_POST['check_out'];
    $rooms  = (int) $_POST['rooms_count'];

    // hitung total harga
    $days = (strtotime($checkout) - strtotime($checkin)) / 86400;
    if ($days <= 0) $days = 1;

    $total = $days * $booking['room_price'] * $rooms;

    $update = mysqli_query(
        $conn,
        "UPDATE bookings SET
            customer_name='$name',
            email='$email',
            check_in='$checkin',
            check_out='$checkout',
            rooms_count=$rooms,
            total_price=$total
         WHERE id=$id"
    );

    if ($update) {
        header("Location: bookings.php?update=success");
        exit;
    } else {
        $error = "Gagal mengupdate booking!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Booking | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkPrimary: '#ff4f9a',
                        pinkDark: '#c2185b',
                        darkBg: '#0b0010',
                        darkCard: '#151515',
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="../style.css">
</head>

<body class="bg-darkBg text-white">

    <?php include "sidebar_admin.php"; ?>

    <main class="ml-64 p-10 fadeIn">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-8">
            Edit Booking 💗
        </h1>

        <div class="bg-darkCard p-8 rounded-2xl border border-pinkPrimary/30 shadow-xl max-w-2xl">

            <?php if (!empty($error)): ?>
                <p class="text-red-400 mb-4"><?= $error ?></p>
            <?php endif; ?>

            <form method="POST" class="space-y-6">

                <div>
                    <label class="text-sm text-gray-300">Nama Tamu</label>
                    <input type="text" name="customer_name" required
                        value="<?= $booking['customer_name'] ?>"
                        class="w-full mt-1 px-4 py-2 bg-darkBg rounded-lg border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-300">Email</label>
                    <input type="email" name="email" required
                        value="<?= $booking['email'] ?>"
                        class="w-full mt-1 px-4 py-2 bg-darkBg rounded-lg border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-300">Check-In</label>
                    <input type="date" name="check_in" required
                        value="<?= $booking['check_in'] ?>"
                        class="w-full mt-1 px-4 py-2 bg-darkBg rounded-lg border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-300">Check-Out</label>
                    <input type="date" name="check_out" required
                        value="<?= $booking['check_out'] ?>"
                        class="w-full mt-1 px-4 py-2 bg-darkBg rounded-lg border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-300">Jumlah Kamar</label>
                    <input type="number" min="1" name="rooms_count" required
                        value="<?= $booking['rooms_count'] ?>"
                        class="w-full mt-1 px-4 py-2 bg-darkBg rounded-lg border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">
                </div>

                <button type="submit" name="update"
                    class="w-full py-3 bg-pinkPrimary text-black rounded-lg font-bold hover:bg-pinkDark transition">
                    Update Booking
                </button>

            </form>

        </div>

    </main>

</body>

</html>