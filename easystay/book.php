<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = explode("|", $_POST['room_data']);
    $rname = $data[0];
    $price = $data[1];
    $in = $_POST['check_in'];
    $out = $_POST['check_out'];

    $d1 = new DateTime($in); $d2 = new DateTime($out);
    $days = $d1->diff($d2)->days;
    if($days < 1) $days = 1;
    $total = $days * $price;

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_name, check_in, check_out, total_price) VALUES (?, ?, ?, ?, ?)");
    $uid = $_SESSION['user_id'];
    $stmt->bind_param("isssd", $uid, $rname, $in, $out, $total);
    
    if($stmt->execute()) header("Location: profile.php");
    else echo "Hata oluştu.";
}
?>