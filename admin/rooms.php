<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Delete success toast
$deleted = isset($_GET['deleted']) ? true : false;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Kelola Kamar | Admin</title>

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

    <style>
        /* Floating hearts in modal */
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

        /* Hover shake */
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
                transform: translateX(3px);
            }
        }

        /* Ambient glow */
        .pink-glow {
            box-shadow: 0 0 25px rgba(255, 105, 180, 0.25);
        }

        /* Modal slide */
        .modal-box {
            transform: translateY(-20px) scale(0.9);
            opacity: 0;
            transition: all 0.25s ease-out;
        }

        .modal-box.active {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    </style>
</head>

<body class="bg-darkBg text-white">

    <?php include "sidebar_admin.php"; ?>

    <!-- MAIN CONTENT -->
    <main class="ml-64 p-10">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-8">Kelola Kamar 💗</h1>

        <a href="room_add.php"
            class="bg-pinkPrimary text-black font-semibold px-6 py-3 rounded-lg hover:bg-pinkDark transition">
            + Tambah Kamar
        </a>

        <div class="mt-8 bg-darkCard border border-pinkPrimary/30 rounded-2xl p-6 pink-glow">

            <table class="w-full text-left">
                <thead>
                    <tr class="text-pinkPrimary border-b border-pinkPrimary/40">
                        <th class="py-3">Nama Kamar</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");
                    while ($r = mysqli_fetch_assoc($rooms)):
                    ?>
                        <tr class="border-b border-white/10">
                            <td class="py-4"><?= $r['name'] ?></td>
                            <td>Rp <?= number_format($r['price'], 0, ',', '.') ?></td>
                            <td><?= $r['stock'] ?></td>
                            <td>
                                <img src="../uploads/<?= $r['image'] ?>" width="90"
                                    class="rounded-lg border border-white/10">
                            </td>
                            <td class="space-x-3">
                                <a href="room_edit.php?id=<?= $r['id'] ?>"
                                    class="text-yellow-400 hover:text-yellow-300">
                                    Edit
                                </a>

                                <button onclick="openDeleteModal(<?= $r['id'] ?>)"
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

        <div class="absolute inset-0 pointer-events-none" id="hearts"></div>

        <div id="deleteBox"
            class="modal-box bg-darkCard border border-pinkPrimary/50 p-10 rounded-2xl shadow-2xl w-[90%] max-w-md pink-glow">

            <h2 class="text-3xl font-bold text-pinkPrimary mb-4 text-center drop-shadow">
                Hapus Kamar?
            </h2>

            <p class="text-gray-300 text-center mb-6">
                Kamu yakin mau hapus kamar ini boo? 😭<br>
                Tindakan ini tidak bisa dibatalkan.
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
            setTimeout(() => {
                document.getElementById('toast').style.opacity = "0";
            }, 2500);
        </script>
    <?php endif; ?>


    <!-- SCRIPT -->
    <script>
        function openDeleteModal(id) {
            const modal = document.getElementById("deleteModal");
            modal.classList.remove("hidden");
            modal.classList.add("flex");

            const box = document.getElementById("deleteBox");
            setTimeout(() => box.classList.add("active"), 20);

            // Set link
            document.getElementById("deleteLink").href = "room_delete.php?id=" + id;

            // Floating hearts inside modal
            startHearts();
        }

        function closeDeleteModal() {
            const box = document.getElementById("deleteBox");
            box.classList.remove("active");

            setTimeout(() => {
                const modal = document.getElementById("deleteModal");
                modal.classList.remove("flex");
                modal.classList.add("hidden");
                clearHearts();
            }, 200);
        }

        /* Floating hearts logic */
        let heartInterval;

        function startHearts() {
            const container = document.getElementById("hearts");

            heartInterval = setInterval(() => {
                const h = document.createElement("div");
                h.className = "heart";
                h.innerHTML = "💖";
                h.style.left = Math.random() * 100 + "%";
                h.style.bottom = "0px";
                h.style.fontSize = (Math.random() * 18 + 14) + "px";

                container.appendChild(h);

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