<?php
session_start();
include 'config/db.php';

if (!isset($_GET['id'])) {
    echo "Kamar tidak ditemukan!";
    exit;
}

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $id LIMIT 1");
$room = mysqli_fetch_assoc($result);

if (!$room) {
    echo "Kamar tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $room['name']; ?> | HomeStay</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkPrimary: "#ff4f9a",
                        pinkDark: "#c2185b",
                        darkBg: "#0b0010",
                        darkCard: "#150015"
                    }
                }
            }
        }
    </script>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        /* Floating Hearts */
        #heartsContainer {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 10;
        }

        .heart {
            position: absolute;
            color: #ff66b2;
            opacity: 0.9;
            filter: drop-shadow(0 0 8px #ff2c8a);
            animation: floatUp var(--duration) linear forwards;
            transform-origin: center;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1) rotate(0);
                opacity: 1;
            }

            50% {
                transform: translateY(-80px) scale(1.3) rotate(13deg);
            }

            100% {
                transform: translateY(-150px) scale(1.6) rotate(-5deg);
                opacity: 0;
            }
        }
    </style>

</head>

<body class="bg-gradient-to-b from-darkBg via-[#120016] to-darkBg text-white">

    <!-- Hearts -->
    <div id="heartsContainer"></div>

    <?php include "layout/navbar.php"; ?>

    <div class="container mx-auto px-6 py-32 relative z-20">

        <a href="index.php#rooms" class="text-pinkPrimary hover:text-pinkDark mb-6 inline-block">
            ← Kembali ke daftar kamar
        </a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- IMAGE -->
            <div class="rounded-2xl overflow-hidden border border-pinkPrimary/40 shadow-xl p-3">
                <?php
                $file = "uploads/" . $room['image'];
                if (!file_exists($file) || empty($room['image'])) {
                    $file = "uploads/default.jpg";
                }
                ?>
                <img src="<?= $file ?>" class="w-full object-cover rounded-xl shadow-lg">
            </div>

            <!-- ROOM DETAILS -->
            <div class="bg-darkCard p-8 rounded-2xl border border-pinkPrimary/40 shadow-xl">

                <h1 class="text-4xl font-bold text-pinkPrimary"><?= $room['name']; ?></h1>
                <p class="text-gray-300 mt-4"><?= $room['description']; ?></p>

                <div class="mt-6">
                    <p class="text-gray-400 text-sm">Harga per malam</p>
                    <p class="text-3xl font-extrabold text-pinkDark">
                        Rp <?= number_format($room['price'], 0, ',', '.'); ?>
                    </p>
                    <p class="text-gray-400 mt-1 text-sm">
                        Stok: <span class="text-pinkPrimary font-semibold"><?= $room['stock']; ?></span>
                    </p>
                </div>

                <hr class="my-6 border-pinkPrimary/20">

                <!-- BOOKING FORM -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" id="bookingForm" action="process_booking.php" class="space-y-5">

                        <input type="hidden" name="room_id" value="<?= $room['id']; ?>">

                        <input type="text" id="check_in" name="check_in" placeholder="Check-In"
                            required class="w-full px-3 py-3 rounded-lg bg-black/40 border border-pinkPrimary/40">

                        <input type="text" id="check_out" name="check_out" placeholder="Check-Out"
                            required class="w-full px-3 py-3 rounded-lg bg-black/40 border border-pinkPrimary/40">

                        <div>
                            <label class="text-gray-300">Jumlah Kamar</label>
                            <input type="number" id="rooms_count" name="rooms_count" min="1" value="1"
                                class="w-full px-3 py-3 rounded-lg bg-black/40 border border-pinkPrimary/40">
                        </div>

                        <div class="text-lg">
                            <p class="text-gray-300">Total Harga:</p>
                            <p id="totalPrice" class="text-pinkPrimary font-bold text-3xl">Rp 0</p>
                        </div>

                        <button type="button" onclick="validateBooking()"
                            class="w-full bg-pinkPrimary py-3 rounded-xl text-black font-bold hover:bg-pinkDark transition">
                            Booking Sekarang 💗
                        </button>

                    </form>

                <?php else: ?>
                    <div class="p-4 bg-black/40 border border-pinkPrimary/30 rounded-xl text-center text-gray-300">
                        Kamu harus login dulu boo 💗<br>
                        <a href="login.php" class="text-pinkPrimary underline">Login Sekarang</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI -->
    <div id="confirmModal"
        class="hidden fixed inset-0 bg-black/70 backdrop-blur flex items-center justify-center z-50">

        <div class="bg-darkCard border border-pinkPrimary/40 shadow-xl p-8 rounded-2xl text-center w-[90%] max-w-md">

            <h2 class="text-3xl font-bold text-pinkPrimary mb-4">Konfirmasi Booking 💖</h2>

            <p class="text-gray-300 mb-6">Yakin mau booking kamar ini boo?</p>

            <div class="flex justify-center gap-4">
                <button onclick="closeModal()"
                    class="px-6 py-2 rounded-lg bg-gray-600 hover:bg-gray-700 transition">Batal</button>

                <button onclick="submitBooking()"
                    class="px-6 py-2 rounded-lg bg-pinkPrimary text-black font-bold hover:bg-pinkDark transition">
                    Ya, Booking!
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL ERROR -->
    <div id="errorModal"
        class="hidden fixed inset-0 bg-black/60 backdrop-blur flex items-center justify-center z-50">

        <div class="bg-darkCard border border-pinkPrimary/40 p-7 rounded-2xl text-center w-[90%] max-w-md">
            <h2 class="text-3xl font-bold text-pinkPrimary mb-4">Oops Boo 😭</h2>

            <p id="errorText" class="text-gray-300 mb-6"></p>

            <button onclick="closeErrorModal()"
                class="w-full py-2 rounded-lg bg-pinkPrimary text-black font-bold">
                Oke Boo 💗
            </button>
        </div>
    </div>

    <!-- FOOTER -->
    <?php include "layout/footer.php"; ?>

    <!-- SCRIPTS -->
    <script>
        /* DATE PICKER */
        flatpickr("#check_in", {
            dateFormat: "Y-m-d",
            minDate: "today",
            onChange: updateTotal
        });

        flatpickr("#check_out", {
            dateFormat: "Y-m-d",
            minDate: "today",
            onChange: updateTotal
        });

        /* AUTO TOTAL PRICE */
        function updateTotal() {
            const checkIn = document.getElementById("check_in").value;
            const checkOut = document.getElementById("check_out").value;
            const count = parseInt(document.getElementById("rooms_count").value) || 1;
            const price = <?= $room['price']; ?>;

            if (checkIn && checkOut) {
                const days = (new Date(checkOut) - new Date(checkIn)) / (1000 * 3600 * 24);
                if (days > 0) {
                    const total = days * price * count;
                    document.getElementById("totalPrice").innerHTML =
                        "Rp " + total.toLocaleString("id-ID");
                }
            }
        }

        document.getElementById("rooms_count")
            .addEventListener("input", updateTotal);

        /* FRONTEND VALIDATION */
        function validateBooking() {
            const checkIn = document.getElementById("check_in").value;
            const checkOut = document.getElementById("check_out").value;
            const rooms = parseInt(document.getElementById("rooms_count").value);
            const stock = <?= $room['stock'] ?>;

            if (!checkIn || !checkOut) {
                showError("Tanggal check-in dan check-out harus diisi dulu boo 😭");
                return;
            }

            const inDate = new Date(checkIn);
            const outDate = new Date(checkOut);

            if (outDate <= inDate) {
                showError("Tanggal check-out harus setelah check-in ya boo 😅");
                return;
            }

            if (rooms < 1) {
                showError("Jumlah kamar minimal 1 boo 😭");
                return;
            }

            if (rooms > stock) {
                showError(`Stok kamar tidak cukup boo 😭 (Sisa: ${stock})`);
                return;
            }

            openModal();
        }

        function showError(message) {
            document.getElementById("errorText").innerText = message;
            document.getElementById("errorModal").classList.remove("hidden");
        }

        function closeErrorModal() {
            document.getElementById("errorModal").classList.add("hidden");
        }

        /* MODAL */
        function openModal() {
            document.getElementById("confirmModal").classList.remove("hidden");
        }

        function closeModal() {
            document.getElementById("confirmModal").classList.add("hidden");
        }

        function submitBooking() {
            document.getElementById("bookingForm").submit();
        }
    </script>

</body>

</html>