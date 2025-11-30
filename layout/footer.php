<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>

<style>
    /* FOOTER HEART FLOAT */
    .footer-heart {
        position: absolute;
        color: #ff6bb8;
        font-size: 18px;
        opacity: 0.8;
        filter: drop-shadow(0 0 6px #ff2c8a);
        animation: footerFloat 7s linear infinite;
        pointer-events: none;
    }

    @keyframes footerFloat {
        0% {
            transform: translateY(0) translateX(0) scale(1);
            opacity: 0.9;
        }

        100% {
            transform: translateY(-120px) translateX(20px) scale(1.6);
            opacity: 0;
        }
    }
</style>

<footer class="relative mt-32 bg-gradient-to-b from-[#140018] via-[#100015] to-[#050009]
                border-t border-pinkPrimary/40 pt-14 pb-8 px-8 overflow-hidden">

    <!-- FLOATING HEARTS -->
    <span class="footer-heart" style="left: 10%; bottom: 10%;">💖</span>
    <span class="footer-heart" style="left: 40%; bottom: 5%; animation-delay: 1.5s;">💗</span>
    <span class="footer-heart" style="left: 70%; bottom: 12%; animation-delay: 3s;">💕</span>

    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left relative z-10">

        <!-- BRAND -->
        <div>
            <h2 class="inline-block text-3xl font-extrabold text-pinkPrimary mb-3
                       px-4 py-1 rounded-full border border-pinkPrimary/60
                       shadow-[0_0_20px_rgba(255,105,180,0.4)]">
                HomeStay
            </h2>

            <p class="mt-3 text-gray-300 leading-relaxed text-sm md:text-base">
                Penginapan estetik bertema pink modern. Nyaman, wangi, dan romantis —
                cocok buat healing, anniversary, atau sekadar kabur dari tugas kuliah boo~ 💕
            </p>
        </div>

        <!-- MENU -->
        <div>
            <h3 class="text-xl font-bold text-pinkPrimary mb-4">Menu</h3>
            <ul class="space-y-2 text-sm md:text-base">
                <li><a href="/homestay/index.php" class="hover:text-pinkPrimary transition">Home</a></li>
                <li><a href="/homestay/index.php#rooms" class="hover:text-pinkPrimary transition">Rooms</a></li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
                    <li><a href="/homestay/my_bookings.php" class="hover:text-pinkPrimary transition">Booking Saya</a></li>
                    <li><a href="/homestay/logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="/homestay/admin/index.php" class="hover:text-pinkPrimary transition">Dashboard Admin</a></li>
                    <li><a href="/homestay/logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

                <?php else: ?>
                    <li><a href="/homestay/login.php" class="hover:text-pinkPrimary transition">Login</a></li>
                <?php endif; ?>
            </ul>

            <!-- SOSMED -->
            <div class="mt-6">
                <h4 class="text-sm font-semibold text-pinkPrimary mb-2">Ikuti Kami</h4>
                <div class="flex justify-center md:justify-start gap-4 text-2xl">
                    <a href="#" class="text-gray-400 hover:text-pinkPrimary transition transform hover:-translate-y-0.5">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-pinkPrimary transition transform hover:-translate-y-0.5">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-pinkPrimary transition transform hover:-translate-y-0.5">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- CONTACT -->
        <div>
            <h3 class="text-xl font-bold text-pinkPrimary mb-4">Contact Us</h3>

            <p class="text-gray-300 text-sm md:text-base mb-3">
                Ada pertanyaan, request dekor kamar, atau mau booking rombongan?
                Kirim aja pesan ke kita boo ✨
            </p>

            <form class="space-y-3 text-sm md:text-base">
                <div class="flex flex-col items-start gap-1">
                    <label class="text-gray-300 text-xs md:text-sm">Nama</label>
                    <input type="text"
                        class="w-full px-3 py-2 rounded-lg bg-[#1b1020] border border-pinkPrimary/40
                                  outline-none focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60">
                </div>

                <div class="flex flex-col items-start gap-1">
                    <label class="text-gray-300 text-xs md:text-sm">Email</label>
                    <input type="email"
                        class="w-full px-3 py-2 rounded-lg bg-[#1b1020] border border-pinkPrimary/40
                                  outline-none focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60">
                </div>

                <div class="flex flex-col items-start gap-1">
                    <label class="text-gray-300 text-xs md:text-sm">Pesan</label>
                    <textarea rows="3"
                        class="w-full px-3 py-2 rounded-lg bg-[#1b1020] border border-pinkPrimary/40
                                     outline-none focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60"></textarea>
                </div>

                <button type="button"
                    class="w-full mt-1 bg-pinkPrimary text-black font-semibold py-2 rounded-full
                               shadow-[0_0_18px_rgba(255,105,180,0.6)]
                               hover:bg-pinkDark hover:scale-[1.02] transition">
                    Kirim Pesan 💌
                </button>
            </form>
        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="mt-10 pt-4 border-t border-pinkPrimary/20 text-center text-gray-500 text-xs md:text-sm">
        © <?= date('Y'); ?> HomeStay · Dibuat dengan 💖 dan sedikit lembur oleh Boo
    </div>
</footer>

<!-- FontAwesome FIXED (NO ERROR) -->
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    crossorigin="anonymous"
    referrerpolicy="no-referrer">