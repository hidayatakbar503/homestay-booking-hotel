<?php
session_start();
include '../config/db.php';

// cek admin
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID booking tidak valid");
}

$id = (int) $_GET['id'];

mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");

header("Location: bookings.php?delete=success");
exit;
