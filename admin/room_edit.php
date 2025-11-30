<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';

// Pastikan admin login
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int) $_GET['id'];
$room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id = $id"));

if (!$room) die("Kamar tidak ditemukan!");

// Update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (int) $_POST['price'];
    $stock = (int) $_POST['stock'];

    $imgName = $room['image'];

    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$imgName");
    }

    mysqli_query($conn, "
        UPDATE rooms SET
            name='$name',
            description='$desc',
            price=$price,
            stock=$stock,
            image='$imgName'
        WHERE id=$id
    ");

    header("Location: rooms.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Kamar | Admin</title>

    <!-- TAILWIND CDN -->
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

        <h1 class="text-4xl font-bold text-pinkPrimary mb-10">Edit Kamar 💗</h1>

        <div class="bg-darkCard border border-pinkPrimary/30 shadow-lg rounded-2xl p-10 max-w-3xl">

            <form method="POST" enctype="multipart/form-data" class="space-y-6">

                <!-- Nama kamar -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Nama Kamar</label>
                    <input type="text" name="name" value="<?= $room['name'] ?>"
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                               focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"
                        required>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Deskripsi</label>
                    <textarea name="description"
                        class="w-full h-32 px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                               focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"><?= $room['description'] ?></textarea>
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Harga (Rp)</label>
                    <input type="number" name="price" value="<?= $room['price'] ?>"
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                               focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"
                        required>
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Stok</label>
                    <input type="number" name="stock" value="<?= $room['stock'] ?>"
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                               focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none"
                        required>
                </div>

                <!-- Gambar -->
                <div>
                    <label class="block text-gray-300 mb-1 font-medium">Gambar Saat Ini</label>
                    <img src="../uploads/<?= $room['image'] ?>"
                        class="w-40 h-28 object-cover rounded-lg border border-white/20 mb-4">

                    <label class="block text-gray-300 mb-1 font-medium">Ganti Gambar</label>
                    <input type="file" name="image"
                        class="w-full px-4 py-3 rounded-xl bg-black/30 border border-pinkPrimary/40 text-white
                               file:bg-pinkPrimary file:text-black file:border-none file:px-4 file:py-2
                               focus:ring-2 focus:ring-pinkPrimary/50 focus:border-pinkPrimary transition outline-none">
                </div>

                <!-- Submit -->
                <button class="w-full py-3 rounded-xl bg-pinkPrimary text-black font-bold text-lg hover:bg-pinkDark transition">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </main>

</body>

</html>