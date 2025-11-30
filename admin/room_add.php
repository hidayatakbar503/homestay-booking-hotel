<?php
session_start();
include '../config/db.php';

// Pastikan admin login
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = null;

// Jika submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (int) $_POST['price'];
    $stock = (int) $_POST['stock'];

    // Default image
    $imgName = "default.jpg";

    // Upload jika ada gambar
    if (!empty($_FILES['image']['name'])) {

        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            $error = "Format gambar harus JPG / PNG / WEBP ya boo 💗";
        } else {
            $newImg = "room_" . time() . "_" . rand(100, 999) . "." . $ext;
            move_uploaded_file($file['tmp_name'], "../uploads/$newImg");
            $imgName = $newImg;
        }
    }

    if (!$error) {
        mysqli_query($conn, "
            INSERT INTO rooms (name, description, price, stock, image)
            VALUES ('$name', '$desc', $price, $stock, '$imgName')
        ");

        header("Location: rooms.php?added=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Kamar | Admin</title>

    <!-- TAILWIND -->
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

</head>

<body class="bg-darkBg text-white">

    <?php include "sidebar_admin.php"; ?>

    <main class="ml-64 p-10">

        <h1 class="text-4xl font-bold text-pinkPrimary mb-10">Tambah Kamar 💗</h1>

        <div class="bg-darkCard border border-pinkPrimary/30 shadow-lg rounded-2xl p-10 max-w-3xl">

            <!-- ERROR ALERT -->
            <?php if ($error): ?>
                <div class="bg-red-500/20 border border-red-500/40 text-red-300 px-4 py-3 mb-4 rounded-lg">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">

                <!-- Nama -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Nama Kamar</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                           focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"
                        placeholder="Contoh: Pink Luxury Suite">
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Deskripsi</label>
                    <textarea name="description" required
                        class="w-full h-32 px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                           focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"
                        placeholder="Deskripsikan kamar boo 💗"></textarea>
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Harga (Rp)</label>
                    <input type="number" name="price" required
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                           focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none">
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Stok</label>
                    <input type="number" name="stock" required
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                           focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none">
                </div>

                <!-- Gambar -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Upload Gambar</label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                           file:bg-pinkPrimary file:text-black file:border-none file:px-4 file:py-2
                           focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none">
                </div>

                <!-- BUTTON -->
                <button
                    class="w-full py-3 rounded-xl bg-pinkPrimary text-black font-bold text-lg hover:bg-pinkDark transition">
                    Simpan Kamar 💗
                </button>

            </form>

        </div>

    </main>

</body>

</html>