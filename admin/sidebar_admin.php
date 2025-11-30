<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
?>

<!-- ====== SIDEBAR ADMIN ====== -->
<aside class="fixed left-0 top-0 h-full w-64 bg-black/40 backdrop-blur-xl border-r border-pinkPrimary/30 p-6">

    <h1 class="text-3xl font-extrabold text-pinkPrimary mb-10">
        HomeStay
    </h1>

    <nav class="space-y-4 text-gray-300 font-medium">

        <!-- Dashboard -->
        <a href="index.php"
            class="block py-3 px-4 rounded-xl hover:bg-pinkPrimary/20 transition 
            <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'bg-pinkPrimary text-black font-semibold' : '' ?>">
            📊 Dashboard
        </a>

        <!-- Kelola Kamar -->
        <a href="rooms.php"
            class="block py-3 px-4 rounded-xl hover:bg-pinkPrimary/20 transition
            <?= basename($_SERVER['PHP_SELF']) === 'rooms.php' ? 'bg-pinkPrimary text-black font-semibold' : '' ?>">
            🏨 Kelola Kamar
        </a>

        <!-- Kelola Booking -->
        <a href="bookings.php"
            class="block py-3 px-4 rounded-xl hover:bg-pinkPrimary/20 transition
            <?= basename($_SERVER['PHP_SELF']) === 'bookings.php' ? 'bg-pinkPrimary text-black font-semibold' : '' ?>">
            📅 Kelola Booking
        </a>

        <!-- Logout -->
        <a href="../logout.php"
            class="block py-3 px-4 rounded-xl hover:bg-red-500/30 transition">
            🚪 Logout
        </a>

    </nav>
</aside>