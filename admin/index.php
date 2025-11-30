<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';

// pastikan admin login
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | HomeStay</title>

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

    <!-- SIDEBAR -->
    <?php include "sidebar_admin.php"; ?>

    <!-- MAIN CONTENT -->
    <main class="ml-64 p-10 fadeIn">

        <!-- Top Header -->
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-4xl font-bold text-pinkPrimary">Dashboard Admin</h2>

            <div class="flex items-center gap-3 bg-darkCard px-4 py-3 rounded-full border border-pinkPrimary/40">
                <div class="w-10 h-10 rounded-full bg-pinkPrimary flex items-center justify-center font-bold text-black">
                    <?= strtoupper($adminName[0]); ?>
                </div>
                <span class="font-semibold text-pinkPrimary">Hi, <?= htmlspecialchars($adminName); ?> 💗</span>
            </div>
        </div>

        <!-- Statistik Card -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Total Rooms -->
            <?php $roomCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms"))['total']; ?>
            <div class="bg-darkCard p-8 rounded-2xl border border-pinkPrimary/30 shadow-lg hover:shadow-pinkPrimary/40 transition">
                <h3 class="text-gray-300 text-lg">Total Kamar</h3>
                <p class="text-4xl font-extrabold text-pinkPrimary mt-2"><?= $roomCount ?></p>
            </div>

            <!-- Total Booking -->
            <?php $bookingCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total']; ?>
            <div class="bg-darkCard p-8 rounded-2xl border border-pinkPrimary/30 shadow-lg hover:shadow-pinkPrimary/40 transition">
                <h3 class="text-gray-300 text-lg">Total Booking</h3>
                <p class="text-4xl font-extrabold text-pinkPrimary mt-2"><?= $bookingCount ?></p>
            </div>

            <!-- Total User -->
            <?php $userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total']; ?>
            <div class="bg-darkCard p-8 rounded-2xl border border-pinkPrimary/30 shadow-lg hover:shadow-pinkPrimary/40 transition">
                <h3 class="text-gray-300 text-lg">Total User</h3>
                <p class="text-4xl font-extrabold text-pinkPrimary mt-2"><?= $userCount ?></p>
            </div>

        </div>

        <!-- Booking Terbaru -->
        <div class="mt-14">
            <h3 class="text-2xl font-bold text-pinkPrimary mb-4">Booking Terbaru</h3>

            <div class="bg-darkCard p-6 rounded-2xl border border-pinkPrimary/30 shadow-lg">

                <table class="w-full text-left text-gray-300">
                    <thead>
                        <tr class="border-b border-pinkPrimary/30">
                            <th class="py-3">Nama Tamu</th>
                            <th class="py-3">Kamar</th>
                            <th class="py-3">Check-In</th>
                            <th class="py-3">Check-Out</th>
                            <th class="py-3">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $recent = mysqli_query(
                            $conn,
                            "SELECT b.*, r.name AS room_name
                             FROM bookings b
                             JOIN rooms r ON b.room_id = r.id
                             ORDER BY b.created_at DESC LIMIT 5"
                        );

                        while ($row = mysqli_fetch_assoc($recent)):
                        ?>
                            <tr class="border-b border-white/10">
                                <td class="py-3"><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td><?= $row['room_name'] ?></td>
                                <td><?= $row['check_in'] ?></td>
                                <td><?= $row['check_out'] ?></td>
                                <td class="text-pinkPrimary font-bold">
                                    Rp <?= number_format($row['total_price'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>

    </main>

</body>
</html>