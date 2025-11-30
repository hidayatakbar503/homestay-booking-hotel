<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Delete toast jika ?deleted=1
$deleted = isset($_GET['deleted']);

// FILTER BOOKING
$filter = "";
if (!empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $filter .= " AND (b.customer_name LIKE '%$s%' OR b.email LIKE '%$s%')";
}
if (!empty($_GET['date'])) {
    $d = mysqli_real_escape_string($conn, $_GET['date']);
    $filter .= " AND b.check_in <= '$d' AND b.check_out >= '$d'";
}

$query = mysqli_query(
    $conn,
    "SELECT b.*, r.name AS room_name 
     FROM bookings b
     JOIN rooms r ON b.room_id = r.id
     WHERE 1 $filter
     ORDER BY b.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Kelola Booking | HomeStay</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkPrimary: "#ff4f9a",
                        pinkDark: "#c2185b",
                        darkBg: "#0b0010",
                        darkCard: "#151515",
                    },
                },
            },
        };
    </script>

    <style>
        /* Hearts floating */
        .heart {
            position: absolute;
            color: #ff6bb8;
            font-size: 18px;
            opacity: 0.9;
            animation: floatUp 4s ease-out infinite;
            filter: drop-shadow(0 0 6px #ff2c8a);
        }

        @keyframes floatUp {
            from {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            to {
                transform: translateY(-120px) scale(1.6);
                opacity: 0;
            }
        }

        /* Hover Shake */
        .shake:hover {
            animation: shake 0.3s ease-in-out;
        }

        @keyframes shake {
            25% {
                transform: translateX(3px);
            }

            50% {
                transform: translateX(-3px);
            }

            75% {
                transform: translateX(2px);
            }
        }

        /* Glow */
        .pink-glow {
            box-shadow: 0 0 25px rgba(255, 105, 180, 0.25);
        }

        /* Modal fade + slide */
        .modal-box {
            transform: translateY(-15px) scale(0.9);
            opacity: 0;
            transition: all .25s ease-out;
        }

        .modal-box.active {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    </style>
</head>

<body class="bg-darkBg text-white">

    <?php include "sidebar_admin.php"; ?>

    <main class="ml-64 p-10 fadeIn">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-8">Kelola Booking 💗</h1>

        <!-- FILTER -->
        <form method="GET" class="flex flex-wrap gap-4 mb-8">

            <input type="text" name="search" placeholder="Cari nama / email…"
                value="<?= $_GET['search'] ?? '' ?>"
                class="px-4 py-2 rounded-lg bg-darkCard border border-pinkPrimary/30 focus:border-pinkPrimary outline-none w-64">

            <input type="date" name="date"
                value="<?= $_GET['date'] ?? '' ?>"
                class="px-4 py-2 rounded-lg bg-darkCard border border-pinkPrimary/30 focus:border-pinkPrimary outline-none">

            <button class="px-6 py-2 bg-pinkPrimary text-black font-semibold rounded-lg hover:bg-pinkDark transition">
                Filter
            </button>

            <a href="bookings.php"
                class="px-6 py-2 bg-darkCard border border-pinkPrimary/30 text-pinkPrimary rounded-lg hover:bg-pinkPrimary/10 transition">
                Reset
            </a>
        </form>

        <!-- TABLE -->
        <div class="bg-darkCard pink-glow rounded-2xl border border-pinkPrimary/30 p-6 shadow-xl">

            <table class="w-full text-left text-gray-300">
                <thead>
                    <tr class="border-b border-pinkPrimary/30 text-pinkPrimary">
                        <th class="py-3">Nama Tamu</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Kamar</th>
                        <th class="py-3">Check-In</th>
                        <th class="py-3">Check-Out</th>
                        <th class="py-3">Jumlah</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($query) === 0): ?>
                        <tr>
                            <td colspan="8" class="py-6 text-center text-gray-400">Tidak ada booking ditemukan 💔</td>
                        </tr>
                    <?php endif; ?>

                    <?php while ($b = mysqli_fetch_assoc($query)): ?>
                        <tr class="border-b border-white/10">

                            <td class="py-3"><?= htmlspecialchars($b['customer_name']) ?></td>
                            <td><?= $b['email'] ?></td>

                            <td class="text-pinkPrimary font-semibold"><?= $b['room_name'] ?></td>

                            <td><?= $b['check_in'] ?></td>
                            <td><?= $b['check_out'] ?></td>

                            <td><?= $b['rooms_count'] ?></td>

                            <td class="text-pinkPrimary font-bold">
                                Rp <?= number_format($b['total_price'], 0, ',', '.') ?>
                            </td>

                            <td class="space-x-3">

                                <a href="booking_edit.php?id=<?= $b['id'] ?>"
                                    class="text-yellow-400 hover:text-yellow-300">
                                    Edit
                                </a>

                                <button onclick="openDeleteModal(<?= $b['id'] ?>)"
                                    class="text-red-400 hover:text-red-300 shake">
                                    Delete
                                </button>

                            </td>
                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>

        </div>

    </main>


    <!-- DELETE MODAL -->
    <div id="deleteModal"
        class="fixed inset-0 bg-black/70 backdrop-blur-lg hidden items-center justify-center z-50">

        <!-- Hearts -->
        <div id="hearts" class="absolute inset-0 pointer-events-none"></div>

        <div id="deleteBox"
            class="modal-box bg-darkCard border border-pinkPrimary/50 p-10 rounded-2xl shadow-2xl w-[90%] max-w-md pink-glow">

            <h2 class="text-3xl font-bold text-pinkPrimary mb-3 text-center">
                Hapus Booking?
            </h2>

            <p class="text-gray-300 text-center mb-6">
                Yakin mau hapus booking ini boo? 😢<br>
                Tindakan tidak bisa dibatalkan.
            </p>

            <div class="flex justify-center gap-4">

                <button onclick="closeDeleteModal()"
                    class="px-6 py-2 rounded-xl bg-gray-600 hover:bg-gray-700 transition">
                    Batal
                </button>

                <a id="deleteLink"
                    href="#"
                    class="px-6 py-2 rounded-xl bg-pinkPrimary text-black font-bold hover:bg-pinkDark transition shadow-xl">
                    Hapus 💔
                </a>

            </div>

        </div>
    </div>


    <!-- DELETE SUCCESS TOAST -->
    <?php if ($deleted): ?>
        <div id="toast"
            class="fixed bottom-6 right-6 bg-pinkPrimary text-black px-6 py-3 rounded-xl shadow-xl font-bold flex items-center gap-2 animate-bounce">
            Berhasil dihapus 💖
        </div>

        <script>
            setTimeout(() => document.getElementById("toast").style.opacity = "0", 2300);
        </script>
    <?php endif; ?>


    <!-- SCRIPT -->
    <script>
        function openDeleteModal(id) {
            const modal = document.getElementById("deleteModal");
            const box = document.getElementById("deleteBox");

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => box.classList.add("active"), 15);

            document.getElementById("deleteLink").href = "booking_delete.php?id=" + id;

            startHearts();
        }

        function closeDeleteModal() {
            const modal = document.getElementById("deleteModal");
            const box = document.getElementById("deleteBox");

            box.classList.remove("active");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
                clearHearts();
            }, 200);
        }

        /* Hearts Animation */
        let heartInterval;

        function startHearts() {
            const c = document.getElementById("hearts");

            heartInterval = setInterval(() => {
                const h = document.createElement("div");
                h.className = "heart";
                h.innerHTML = "💖";
                h.style.left = Math.random() * 100 + "%";
                h.style.bottom = "-10px";
                h.style.fontSize = (Math.random() * 16 + 16) + "px";
                c.appendChild(h);
                setTimeout(() => h.remove(), 4000);
            }, 350);
        }

        function clearHearts() {
            clearInterval(heartInterval);
            document.getElementById("hearts").innerHTML = "";
        }
    </script>

</body>

</html>