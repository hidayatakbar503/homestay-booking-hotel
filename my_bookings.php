<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/db.php';

// pastikan user login
if (empty($_SESSION['role']) || strtolower($_SESSION['role']) !== 'user') {
    header("Location: login.php");
    exit;
}

// ambil session user
$userName  = $_SESSION['user_name'] ?? 'Tamu';
$userEmail = $_SESSION['email']     ?? null;

if (!$userEmail) {
    die("Email tidak ditemukan dalam session.");
}

// ambil booking berdasarkan email user
$query = "
    SELECT 
        b.*,
        r.name AS room_name,
        r.image AS room_image
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.email = '$userEmail'
    ORDER BY b.created_at DESC
";

$result = mysqli_query($conn, $query);
$bookings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya | HomeStay</title>

    <link rel="stylesheet" href="style.css">

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fadeIn { animation: fadeIn .5s ease-out; }
    </style>
</head>

<body class="bg-gradient-to-b from-black via-darkBg to-black text-white min-h-screen">

    <?php include 'layout/navbar.php'; ?>

    <main class="pt-32 pb-20 container mx-auto px-6 fadeIn">

        <h1 class="text-3xl font-bold text-pinkPrimary mb-3">Booking Saya 💗</h1>
        <p class="text-gray-400 mb-10">Hi, <?= htmlspecialchars($userName); ?> — ini daftar pesanan kamu ya boo.</p>

        <?php if (empty($bookings)): ?>

            <div class="bg-darkCard border border-pinkPrimary/30 rounded-xl p-8 text-center">
                <p class="text-gray-300 text-lg">Belum ada booking nih boo 😢</p>
                <a href="index.php#rooms" 
                   class="inline-block mt-6 bg-pinkPrimary text-black font-semibold px-8 py-3 rounded-full hover:bg-pinkDark transition">
                    Pesan Kamar Sekarang
                </a>
            </div>

        <?php else: ?>

            <div class="space-y-4">

                <?php foreach ($bookings as $b):

                    $img = "uploads/" . $b['room_image'];
                    if (!file_exists($img) || empty($b['room_image'])) {
                        $img = "uploads/default.jpg";
                    }
                ?>

                <!-- CARD BOOKING -->
                <div class="bg-darkCard p-4 border border-pinkPrimary/20 rounded-xl shadow-lg hover:shadow-pinkHover transition">

                    <div class="flex gap-4">

                        <img src="<?= $img ?>" 
                             class="w-28 h-20 object-cover rounded-lg border border-pinkPrimary/20">

                        <div class="flex-1">

                            <h2 class="text-lg font-bold text-pinkPrimary">
                                <?= htmlspecialchars($b['room_name']); ?>
                            </h2>

                            <p class="text-gray-300 text-sm mt-1">
                                <span class="font-semibold text-pinkPrimary">Check-in:</span> <?= $b['check_in']; ?><br>
                                <span class="font-semibold text-pinkPrimary">Check-out:</span> <?= $b['check_out']; ?><br>
                                <span class="font-semibold text-pinkPrimary">Kamar:</span> <?= $b['rooms_count']; ?>
                            </p>

                            <p class="text-pinkPrimary font-bold mt-2">
                                Total: Rp <?= number_format($b['total_price'], 0, ',', '.'); ?>
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                Dipesan pada <?= $b['created_at']; ?>
                            </p>

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php include 'layout/footer.php'; ?>

</body>
</html>
