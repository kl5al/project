<?php

header('Content-Type: text/plain');
require 'config.php';  // 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'error: invalid method';
    exit;
}


$ci     = $_POST['check_in']  ?? '';
$co     = $_POST['check_out'] ?? '';
$adult  = (int)($_POST['adults']  ?? 0);
$child  = (int)($_POST['childs']  ?? 0);
$room   = (int)($_POST['rooms']   ?? 0);


$sql  = "INSERT INTO reservations (check_in, check_out, adults, childs, rooms)
         VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (! $stmt) {
    echo 'error: prepare failed';
    exit;
}

$stmt->bind_param("ssiii", $ci, $co, $adult, $child, $room);
if ($stmt->execute()) {
    echo 'success';
} else {
    echo 'error: insert failed';
}

$stmt->close();
$conn->close();



header('Content-Type: text/plain');
require 'config.php';  // 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'error: invalid method';
    exit;
}

$ci    = $_POST['check_in']  ?? '';
$co    = $_POST['check_out'] ?? '';
$adult = (int)($_POST['adults'] ?? 0);
$child = (int)($_POST['childs'] ?? 0);
$room  = (int)($_POST['rooms']  ?? 0);

$sql  = "INSERT INTO reservations (check_in, check_out, adults, childs, rooms)
         VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo 'error: prepare failed';
    exit;
}

$stmt->bind_param("ssiii", $ci, $co, $adult, $child, $room);
if ($stmt->execute()) {
    echo 'success';
} else {
    echo 'error: insert failed';
}

$stmt->close();
$conn->close();
?>