<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$id = $_GET['id'];

$con = mysqli_connect("localhost", "root", "", "todo");
if (!$con) {
    die("DB Connection failed");
}

$stmt = $con->prepare(
    "DELETE FROM content WHERE cont_id = ? AND user_id = ?"
);
$stmt->bind_param("ii", $id, $userId);
$stmt->execute();
$stmt->close();

header("Location: main.php");
exit;
?>