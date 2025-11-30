<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role     = $_SESSION['role']      ?? null;
$userName = $_SESSION['user_name'] ?? null;

$isUser  = $role && strtolower($role) === 'user';
$isAdmin = $role && strtolower($role) === 'admin';
?>

<style>
/* 💗 FIX: Paksa desktop menu hilang di HP */
@media (max-width: 768px) {
    nav ul {
        display: none !important;
    }
}

/* 💗 FIX: Mobile menu default hidden but will toggle */
@media (max-width: 768px) {
    #mobileMenu {
        width: 100%;
        flex-direction: column;
    }
}
</style>

<nav class="fixed top-0 left-0 w-full z-50 bg-black/40 backdrop-blur-xl border-b border-pinkPrimary/30 shadow-lg">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center h-20">

        <!-- LOGO -->
        <a href="/homestay/index.php"
           class="text-pinkPrimary text-3xl font-extrabold tracking-wide hover:opacity-75 transition">
            HomeStay
        </a>

        <!-- HAMBURGER -->
        <button id="menuBtn"
                class="md:hidden text-pinkPrimary text-4xl focus:outline-none transition-all">
            ☰
        </button>

        <!-- DESKTOP MENU (hidden when max-width < 768px due to CSS override) -->
        <ul class="md:flex hidden items-center gap-10 text-gray-300 font-medium">

            <li><a href="/homestay/index.php" class="hover:text-pinkPrimary transition">Home</a></li>
            <li><a href="/homestay/index.php#rooms" class="hover:text-pinkPrimary transition">Rooms</a></li>

            <?php if ($isUser): ?>

                <li><a href="/homestay/my_bookings.php" class="hover:text-pinkPrimary transition">Booking Saya</a></li>
                <li><a href="/homestay/logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

                <!-- PROFILE DESKTOP -->
                <li class="flex items-center gap-3 bg-darkCard px-4 py-2 rounded-full border border-pinkPrimary/40 shadow-lg">
                    <div class="w-9 h-9 rounded-full bg-pinkPrimary flex items-center justify-center text-black font-bold">
                        <?= strtoupper($userName[0]); ?>
                    </div>
                    <span class="text-pinkPrimary font-semibold">
                        Hi, <?= htmlspecialchars($userName); ?> 💗
                    </span>
                </li>

            <?php elseif ($isAdmin): ?>

                <li><a href="/homestay/admin/index.php" class="hover:text-pinkPrimary transition">Dashboard</a></li>
                <li><a href="/homestay/logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

            <?php else: ?>

                <li><a href="/homestay/login.php" class="hover:text-pinkPrimary transition">Login</a></li>

            <?php endif; ?>
        </ul>
    </div>

    <!-- 💗 MOBILE MENU SUPER AESTHETIC -->
    <div id="mobileMenu"
         class="hidden bg-[#130013]/95 border-t border-pinkPrimary/30 p-6 space-y-4 shadow-inner">

        <a href="/homestay/index.php"
           class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                  text-gray-200 text-lg tracking-wide
                  hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                  transition">
            Home
        </a>

        <a href="/homestay/index.php#rooms"
           class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                  text-gray-200 text-lg tracking-wide
                  hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                  transition">
            Rooms
        </a>

        <?php if ($isUser): ?>

            <a href="/homestay/my_bookings.php"
               class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                      text-gray-200 text-lg tracking-wide
                      hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                      transition">
                Booking Saya
            </a>

            <a href="/homestay/logout.php"
               class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                      text-gray-200 text-lg tracking-wide
                      hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                      transition">
                Logout
            </a>

            <!-- PROFILE MOBILE -->
            <div class="flex items-center gap-3 bg-black/50 px-4 py-4 rounded-xl border border-pinkPrimary/30
                        mt-2 shadow-lg hover:shadow-[0_0_14px_rgba(255,105,180,0.6)] transition">
                <div class="w-10 h-10 rounded-full bg-pinkPrimary flex items-center justify-center text-black font-bold">
                    <?= strtoupper($userName[0]); ?>
                </div>
                <span class="text-pinkPrimary font-semibold text-lg">
                    Hi, <?= htmlspecialchars($userName); ?> 💗
                </span>
            </div>

        <?php elseif ($isAdmin): ?>

            <a href="/homestay/admin/index.php"
               class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                      text-gray-200 text-lg tracking-wide
                      hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                      transition">
                Dashboard
            </a>

            <a href="/homestay/logout.php"
               class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                      text-gray-200 text-lg tracking-wide
                      hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                      transition">
                Logout
            </a>

        <?php else: ?>

            <a href="/homestay/login.php"
               class="block w-full px-4 py-3 rounded-xl bg-black/40 border border-pinkPrimary/20
                      text-gray-200 text-lg tracking-wide
                      hover:border-pinkPrimary hover:bg-black/60 hover:shadow-[0_0_12px_rgba(255,105,180,0.5)]
                      transition">
                Login
            </a>

        <?php endif; ?>
    </div>
</nav>

<!-- 💗 SCRIPT -->
<script>
const menuBtn = document.getElementById("menuBtn");
const mobileMenu = document.getElementById("mobileMenu");

menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
    menuBtn.textContent = mobileMenu.classList.contains("hidden") ? "☰" : "✖";
});
</script>
