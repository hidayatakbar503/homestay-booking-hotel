<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/db.php';

// ambil data session (kalau ada)
$role     = $_SESSION['role']      ?? null;
$userName = $_SESSION['user_name'] ?? null;

$isUser  = $role && strtolower($role) === 'user';
$isAdmin = $role && strtolower($role) === 'admin';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeStay | User</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* ========== FLOATING HEART ========== */
        #heartsContainer {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .heart {
            position: absolute;
            color: #ff66b2;
            font-size: 22px;
            opacity: 0.9;
            bottom: -40px;
            filter: drop-shadow(0 0 6px #ff2c8a);
            animation: floatUp 4s linear infinite;
            transform-origin: center;
        }

        @keyframes floatUp {
            0% { transform: translateY(0) scale(1) rotate(0); opacity: 1; }
            40% { transform: translateY(-60px) scale(1.3) rotate(12deg); }
            70% { transform: translateY(-110px) scale(1.45) rotate(-10deg); }
            100% { transform: translateY(-160px) scale(1.6) rotate(3deg); opacity: 0; }
        }

        /* ========== FADE IN ========== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fadeIn { animation: fadeIn 0.8s ease-out forwards; }
    </style>
</head>

<body class="bg-gradient-to-b from-black via-darkBg to-black text-white min-h-screen">

    <!-- FLOATING HEARTS -->
    <div id="heartsContainer"></div>

    <!-- NAVBAR -->
    <nav class="bg-black/50 backdrop-blur-md fixed top-0 left-0 w-full z-50 shadow-lg border-b border-pinkPrimary/20">
        <div class="container mx-auto px-8 flex justify-between items-center py-4">

            <!-- LOGO -->
            <a href="index.php" class="text-pinkPrimary text-2xl font-extrabold tracking-wide">
                HomeStay
            </a>

            <!-- DESKTOP MENU -->
            <ul class="hidden md:flex gap-10 text-gray-300 font-medium items-center">

                <li><a href="index.php" class="hover:text-pinkPrimary transition">Home</a></li>
                <li><a href="#rooms" class="hover:text-pinkPrimary transition">Rooms</a></li>

                <?php if ($isUser): ?>
                    <li><a href="my_bookings.php" class="hover:text-pinkPrimary transition">Booking Saya</a></li>
                    <li><a href="logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

                    <!-- PROFILE BADGE -->
                    <li class="flex items-center gap-3 bg-darkCard px-4 py-2 rounded-full border border-pinkPrimary/30 shadow-md">
                        <div class="w-8 h-8 rounded-full bg-pinkPrimary flex items-center justify-center text-black font-bold">
                            <?= strtoupper($userName[0]) ?>
                        </div>
                        <span class="text-pinkPrimary font-semibold">Hi, <?= htmlspecialchars($userName) ?> 💗</span>
                    </li>

                <?php elseif ($isAdmin): ?>

                    <li><a href="admin/index.php" class="hover:text-pinkPrimary transition">Dashboard</a></li>
                    <li><a href="logout.php" class="hover:text-pinkPrimary transition">Logout</a></li>

                <?php else: ?>

                    <li><a href="login.php" class="hover:text-pinkPrimary transition">Login</a></li>

                <?php endif; ?>

            </ul>

            <!-- MOBILE MENU BUTTON -->
            <button id="menuBtn" class="md:hidden text-pinkPrimary text-3xl">☰</button>

        </div>

        <!-- MOBILE MENU -->
        <div id="mobileMenu"
            class="hidden flex-col bg-darkCard border-t border-pinkPrimary/30 md:hidden p-6 text-gray-300 space-y-4">

            <a href="index.php" class="hover:text-pinkPrimary transition">Home</a>
            <a href="#rooms" class="hover:text-pinkPrimary transition">Rooms</a>

            <?php if ($isUser): ?>

                <a href="my_bookings.php" class="hover:text-pinkPrimary transition">Booking Saya</a>
                <a href="logout.php" class="hover:text-pinkPrimary transition">Logout</a>

                <div class="flex items-center gap-3 bg-black/40 px-4 py-3 rounded-xl border border-pinkPrimary/30">
                    <div class="w-9 h-9 rounded-full bg-pinkPrimary flex items-center justify-center text-black font-bold">
                        <?= strtoupper($userName[0]) ?>
                    </div>
                    <span class="text-pinkPrimary font-semibold">
                        Hi, <?= htmlspecialchars($userName) ?> 💗
                    </span>
                </div>

            <?php elseif ($isAdmin): ?>

                <a href="admin/index.php" class="hover:text-pinkPrimary transition">Dashboard</a>
                <a href="logout.php" class="hover:text-pinkPrimary transition">Logout</a>

            <?php else: ?>

                <a href="login.php" class="hover:text-pinkPrimary transition">Login</a>

            <?php endif; ?>

        </div>
    </nav>

    <script>
        document.getElementById("menuBtn").addEventListener("click", () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        });
    </script>

    <!-- ================= HERO ================= -->
    <section class="text-center px-6 fadeIn flex flex-col items-center justify-center min-h-[90vh] pt-32 md:pt-40 lg:pt-44 relative z-10">

        <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-pinkPrimary drop-shadow-[0_0_20px_rgba(255,105,180,0.7)] mb-6 leading-tight">
            Selamat Datang di HomeStay 💖
        </h1>

        <p class="text-gray-300 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed mb-10 drop-shadow-[0_0_10px_rgba(255,40,120,0.4)]">
            Penginapan estetik bertema pink modern dengan kenyamanan maksimal.
            Cocok untuk healing, liburan romantis, atau staycation anti stres boo~ 💕
        </p>

        <a href="#rooms"
            class="inline-block bg-pinkPrimary text-black font-semibold px-10 md:px-12 py-3 md:py-4 rounded-full transition hover:scale-110 text-base md:text-lg shadow-[0_0_18px_rgba(255,105,180,0.6)] hover:shadow-[0_0_25px_rgba(255,40,120,0.8)]">
            Lihat Kamar
        </a>

    </section>

    <!-- ================= FEATURE SECTION ================= -->
    <section class="container mx-auto px-10 mt-32 p-6 fadeIn relative z-10">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-10 border-b border-pinkPrimary pb-3 text-center">
            Fasilitas Unggulan
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-14 text-center">

            <div class="p-8 bg-darkCard border border-pinkPrimary/20 rounded-2xl shadow-lg hover:shadow-pinkHover transition">
                <div class="text-5xl mb-4">🛏️</div>
                <h3 class="font-bold text-xl text-pinkPrimary mb-3">Kamar Nyaman</h3>
                <p class="text-gray-400 text-sm">Kamar bersih, estetik, luas, dan wangi.</p>
            </div>

            <div class="p-8 bg-darkCard border border-pinkPrimary/20 rounded-2xl shadow-lg hover:shadow-pinkHover transition">
                <div class="text-5xl mb-4">📶</div>
                <h3 class="font-bold text-xl text-pinkPrimary mb-3">WiFi Super Cepat</h3>
                <p class="text-gray-400 text-sm">Streaming & WFA tanpa delay.</p>
            </div>

            <div class="p-8 bg-darkCard border border-pinkPrimary/20 rounded-2xl shadow-lg hover:shadow-pinkHover transition">
                <div class="text-5xl mb-4">🎥</div>
                <h3 class="font-bold text-xl text-pinkPrimary mb-3">Smart TV</h3>
                <p class="text-gray-400 text-sm">Netflix, Youtube, Spotify langsung di kamar.</p>
            </div>

            <div class="p-8 bg-darkCard border border-pinkPrimary/20 rounded-2xl shadow-lg hover:shadow-pinkHover transition">
                <div class="text-5xl mb-4">🚗</div>
                <h3 class="font-bold text-xl text-pinkPrimary mb-3">Parkir Luas</h3>
                <p class="text-gray-400 text-sm">Aman, luas, & gratis.</p>
            </div>

        </div>
    </section>

    <!-- ================= TESTIMONIAL SECTION ================= -->
    <section class="container mx-auto px-10 mt-32 p-6 fadeIn relative z-10">

        <h1 class="text-4xl font-bold text-center text-pinkPrimary mb-6">
            Apa Kata Tamu Kami?
        </h1>

        <div class="w-full h-[3px] bg-pinkPrimary/60 rounded-full mb-14"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

            <div class="bg-darkCard p-8 border border-pinkPrimary/20 rounded-2xl shadow-lg">
                <div class="text-yellow-400 text-2xl mb-3">★★★★★</div>
                <p class="text-gray-300 italic leading-relaxed">"HomeStay ini beneran nyaman! Bersih, wangi, dan estetik banget."</p>
                <p class="mt-5 text-pinkPrimary font-bold">— Sarah</p>
            </div>

            <div class="bg-darkCard p-8 border border-pinkPrimary/20 rounded-2xl shadow-lg">
                <div class="text-yellow-400 text-2xl mb-3">★★★★★</div>
                <p class="text-gray-300 italic leading-relaxed">"Pink everywhere! Cocok banget buat foto-foto aesthetic."</p>
                <p class="mt-5 text-pinkPrimary font-bold">— Michaela</p>
            </div>

            <div class="bg-darkCard p-8 border border-pinkPrimary/20 rounded-2xl shadow-lg">
                <div class="text-yellow-400 text-2xl mb-3">★★★★★</div>
                <p class="text-gray-300 italic leading-relaxed">"Fasilitas lengkap, nyaman, tenang. Worth it banget!"</p>
                <p class="mt-5 text-pinkPrimary font-bold">— Kevin</p>
            </div>

        </div>

    </section>

    <!-- ================= WHY CHOOSE US ================= -->
    <section class="container mx-auto px-10 mt-32 p-6 fadeIn relative z-10">

        <div class="bg-gradient-to-br from-pinkPrimary/40 to-pinkDark/20 rounded-3xl p-14 shadow-pink">

            <h1 class="text-4xl font-bold text-white mb-8">Kenapa Memilih HomeStay?</h1>

            <ul class="space-y-5 text-gray-200 text-lg leading-relaxed">
                <li class="flex items-center gap-4"><span class="text-pinkPrimary text-3xl">✨</span>Desain estetik ala hotel premium.</li>
                <li class="flex items-center gap-4"><span class="text-pinkPrimary text-3xl">💖</span>Kebersihan terbaik & wangi sepanjang hari.</li>
                <li class="flex items-center gap-4"><span class="text-pinkPrimary text-3xl">🎀</span>Tema pink modern & Instagramable.</li>
                <li class="flex items-center gap-4"><span class="text-pinkPrimary text-3xl">🛎️</span>Pelayanan ramah & cepat 24/7.</li>
            </ul>

        </div>

    </section>

    <!-- ================= ROOMS ================= -->
    <section id="rooms" class="container mx-auto px-10 mt-32 fadeIn relative z-10">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-8 border-b border-pinkPrimary pb-3">Daftar Kamar</h1>

        <p class="text-gray-400 mb-14 text-lg">Pilih kamar terbaikmu boo 💕</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-14">
            <?php
            $rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");
            while ($room = mysqli_fetch_assoc($rooms)):

                $img      = $room['image'];
                $default  = "uploads/default.jpg";
                $filePath = "uploads/" . $img;

                if (empty($img) || !is_file($filePath)) {
                    $filePath = $default;
                }
            ?>
            <div class="bg-darkCard border border-pinkPrimary/30 rounded-3xl p-6 shadow-lg hover:-translate-y-2 transition">

                <div class="rounded-2xl overflow-hidden mb-4">
                    <img src="<?= $filePath ?>" class="w-full h-56 object-cover hover:scale-110 transition">
                </div>

                <h2 class="text-2xl font-bold text-pinkPrimary"><?= $room['name'] ?></h2>
                <p class="text-gray-400 text-sm"><?= $room['description'] ?></p>

                <p class="text-pinkDark font-bold mt-3">Rp <?= number_format($room['price'], 0, ',', '.') ?></p>
                <p class="text-gray-400 text-sm">Stok: <?= $room['stock'] ?></p>

                <a href="room_detail.php?id=<?= $room['id'] ?>"
                   class="block mt-6 bg-pinkPrimary text-black py-3 rounded-2xl hover:bg-pinkDark text-center transition">
                    Lihat Detail
                </a>

            </div>
            <?php endwhile; ?>
        </div>

    </section>

    <!-- ================= CTA ================= -->
    <section class="mt-32 text-center px-8 py-24 bg-darkCard border-t border-pinkPrimary/30 fadeIn rounded-t-3xl relative z-10">

        <h2 class="text-5xl font-bold text-pinkPrimary mb-6">Siap Buat Staycation, Boo?</h2>

        <p class="text-gray-400 max-w-2xl mx-auto mb-10 text-lg leading-relaxed">
            Booking sekarang dan rasakan pengalaman menginap yang nyaman, estetik, dan penuh cinta 💖✨
        </p>

        <a href="#rooms"
            class="bg-pinkPrimary text-black font-semibold px-14 py-4 rounded-full shadow-pink hover:shadow-pinkHover transition hover:scale-110 text-lg">
            Pilih Kamar Sekarang
        </a>

    </section>

    <!-- FLOATING HEART SCRIPT -->
    <script>
        function spawnHeart() {
            const heart = document.createElement("div");
            heart.classList.add("heart");
            heart.innerHTML = "💖";

            const size = Math.random() * 20 + 15;
            heart.style.fontSize = size + "px";

            heart.style.left = Math.random() * window.innerWidth + "px";

            const duration = Math.random() * 2 + 3;
            heart.style.animationDuration = duration + "s";

            const rotateStart = Math.random() * 40 - 20;
            heart.style.transform = `rotate(${rotateStart}deg)`;

            const drift = Math.random() * 40 - 20;
            heart.style.setProperty('--drift', drift + 'px');

            document.getElementById("heartsContainer").appendChild(heart);

            setTimeout(() => heart.remove(), duration * 1000);
        }

        setInterval(spawnHeart, 500);
    </script>

    <?php include "layout/footer.php"; ?>

</body>
</html>
