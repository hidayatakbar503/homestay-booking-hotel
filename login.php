<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/db.php';

// LOGIN PROCESS
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);
    $emailSafe = mysqli_real_escape_string($conn, $email);

    // USER LOGIN
    $qUser = mysqli_query($conn, "SELECT * FROM users WHERE email='$emailSafe' LIMIT 1");
    $user  = mysqli_fetch_assoc($qUser);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['role']      = 'user';
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['email']     = $user['email'];
        header("Location: index.php");
        exit;
    }

    // ADMIN LOGIN
    $qAdmin = mysqli_query($conn, "SELECT * FROM admin WHERE email='$emailSafe' LIMIT 1");
    $admin  = mysqli_fetch_assoc($qAdmin);

    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['role']       = 'admin';
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['email']      = $admin['email'];
        header("Location: admin/index.php");
        exit;
    }

    $error = "Email atau password salah boo 😭";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Login | HomeStay</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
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
        /* Floating Hearts */
        .heart {
            position: absolute;
            color: #ff66b2;
            font-size: 18px;
            opacity: 0.85;
            animation: floatUp 4s linear infinite;
            filter: drop-shadow(0 0 6px #ff2c8a);
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            100% {
                transform: translateY(-120px) scale(1.6);
                opacity: 0;
            }
        }

        /* Error Shake */
        .shake {
            animation: shakeAnim 0.35s ease-in-out;
        }

        @keyframes shakeAnim {
            0% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-6px);
            }

            50% {
                transform: translateX(6px);
            }

            75% {
                transform: translateX(-6px);
            }

            100% {
                transform: translateX(0);
            }
        }
    </style>

</head>

<body class="bg-darkBg text-white min-h-screen flex items-center justify-center overflow-hidden relative">

    <!-- FLOATING HEARTS -->
    <div id="heartsContainer" class="pointer-events-none fixed inset-0 overflow-hidden"></div>

    <!-- LOGIN CARD -->
    <div id="loginCard"
        class="bg-darkCard/70 backdrop-blur-xl p-10 rounded-2xl border border-pinkPrimary/50 shadow-[0_0_25px_rgba(255,105,180,0.25)]
                w-[90%] max-w-md">

        <h2 class="text-4xl text-center font-extrabold text-pinkPrimary mb-8 tracking-wide drop-shadow-[0_0_10px_#ff4f9a]">
            Login
        </h2>

        <?php if (!empty($error)): ?>
            <p id="errorMsg"
                class="text-red-400 text-center text-sm mb-4 font-medium shake">
                <?= htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="space-y-6" autocomplete="off">

            <div>
                <label class="text-sm text-gray-300">Email</label>
                <input type="email" name="email" required
                    class="w-full mt-1 px-4 py-3 rounded-lg bg-black/30 border border-pinkPrimary/40
                           focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60 outline-none text-base"
                    placeholder="boo@example.com">
            </div>

            <div>
                <label class="text-sm text-gray-300">Password</label>
                <input type="password" name="password" required
                    class="w-full mt-1 px-4 py-3 rounded-lg bg-black/30 border border-pinkPrimary/40
                           focus:border-pinkPrimary focus:ring-1 focus:ring-pinkPrimary/60 outline-none text-base">
            </div>

            <!-- Neon Button -->
            <button type="submit" name="login"
                class="w-full bg-pinkPrimary text-black font-bold py-3 text-lg rounded-xl shadow-[0_0_18px_rgba(255,105,180,0.7)]
                       hover:bg-pinkDark hover:shadow-[0_0_25px_rgba(255,105,180,1)]
                       active:scale-95 transition">
                Login 💗
            </button>
        </form>

        <a href="index.php"
            class="block text-center mt-5 text-pinkPrimary hover:text-pinkDark font-medium transition">
            Kembali ke Home
        </a>

        <a href="register.php"
            class="block text-center mt-3 text-white hover:text-pinkDark font-medium transition">
            Belum punya akun? Daftar dulu boo 💗
        </a>


    </div>

    <!-- FLOATING HEART SCRIPT -->
    <script>
        function spawnHeart() {
            const h = document.createElement("div");
            h.className = "heart";
            h.innerHTML = "💖";
            h.style.left = Math.random() * window.innerWidth + "px";
            h.style.bottom = "-10px";
            h.style.fontSize = (Math.random() * 16 + 14) + "px";
            document.getElementById("heartsContainer").appendChild(h);
            setTimeout(() => h.remove(), 4000);
        }
        setInterval(spawnHeart, 500);
    </script>

</body>

</html>