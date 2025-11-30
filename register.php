<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/db.php';

// REGISTER PROCESS
if (isset($_POST['register'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    $emailSafe = mysqli_real_escape_string($conn, $email);

    // cek email sudah ada atau belum
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$emailSafe' LIMIT 1");

    if (mysqli_num_rows($check) > 0) {

        echo "<script>
                setTimeout(() => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Email sudah dipakai 😭',
                        text: 'Coba gunakan email lain ya boo~'
                    });
                }, 200);
              </script>";
    } else {

        // hash password
        $hash = password_hash($pass, PASSWORD_BCRYPT);

        mysqli_query($conn, "
            INSERT INTO users(name, email, password)
            VALUES('$name', '$emailSafe', '$hash')
        ");

        // ambil data user yg baru buat
        $newUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='$emailSafe' LIMIT 1"));

        // AUTO LOGIN USER
        $_SESSION['role']      = 'user';
        $_SESSION['user_id']   = $newUser['id'];
        $_SESSION['user_name'] = $newUser['name'];
        $_SESSION['email']     = $newUser['email'];

        // SweetAlert redirect
        echo "<script>
                setTimeout(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Akun berhasil dibuat 💗',
                        text: 'Selamat datang boo~',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                }, 200);
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8' />
    <title>Register | HomeStay</title>

    <!-- TAILWIND -->
    <script src='https://cdn.tailwindcss.com'></script>

    <!-- SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkPrimary: "#ff4f9a",
                        pinkDark: "#c2185b",
                        darkBg: "#0b0012",
                        darkCard: "#140016",
                    }
                }
            }
        }
    </script>

    <style>
        .heart {
            position: absolute;
            color: #ff66b2;
            opacity: 0.85;
            font-size: 18px;
            animation: floatUp 4s linear infinite;
            filter: drop-shadow(0 0 6px #ff2c8a);
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            100% {
                transform: translateY(-140px) scale(1.5);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="bg-darkBg text-white min-h-screen flex items-center justify-center overflow-hidden relative">

    <!-- Floating hearts -->
    <div id="heartsContainer" class="fixed inset-0 pointer-events-none"></div>

    <div class="bg-darkCard/70 backdrop-blur-xl p-10 rounded-2xl border border-pinkPrimary/50 
                shadow-[0_0_25px_rgba(255,105,180,0.25)] w-[90%] max-w-md">

        <h2 class="text-4xl text-center font-extrabold text-pinkPrimary mb-8">
            Daftar Akun 💗
        </h2>

        <form method="POST" class="space-y-6" autocomplete="off">

            <div>
                <label class="text-sm text-gray-300">Nama Lengkap</label>
                <input type="text" name="name" required
                    class="w-full mt-1 px-4 py-3 rounded-lg bg-black/30 border border-pinkPrimary/40 
                           focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60 outline-none text-base"
                    placeholder="Nama kamu boo~">
            </div>

            <div>
                <label class="text-sm text-gray-300">Email</label>
                <input type="email" name="email" required
                    class="w-full mt-1 px-4 py-3 rounded-lg bg-black/30 border border-pinkPrimary/40 
                           focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60 outline-none text-base"
                    placeholder="email@example.com">
            </div>

            <div>
                <label class="text-sm text-gray-300">Password</label>
                <input type="password" name="password" required
                    class="w-full mt-1 px-4 py-3 rounded-lg bg-black/30 border border-pinkPrimary/40 
                           focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60 outline-none text-base"
                    placeholder="••••••••">
            </div>

            <button type="submit" name="register"
                class="w-full bg-pinkPrimary text-black font-bold py-3 text-lg rounded-xl 
                       shadow-[0_0_18px_rgba(255,105,180,0.7)] hover:bg-pinkDark transition">
                Register 💞
            </button>
        </form>

        <a href="login.php"
            class="block text-center mt-6 text-pinkPrimary hover:text-pinkDark font-medium transition">
            Sudah punya akun? Login dulu boo 💗
        </a>

        <a href="index.php"
            class="block text-center mt-3 text-gray-300 hover:text-pinkPrimary transition">
            Kembali ke Home
        </a>

    </div>

    <script>
        function spawnHeart() {
            const h = document.createElement("div");
            h.className = "heart";
            h.innerHTML = "💖";
            h.style.left = Math.random() * window.innerWidth + "px";
            h.style.bottom = "-10px";
            document.getElementById("heartsContainer").appendChild(h);
            setTimeout(() => h.remove(), 4000);
        }
        setInterval(spawnHeart, 500);
    </script>

</body>

</html>