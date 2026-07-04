<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['photo_id'])) {
    $photo_id = $_POST['photo_id'];
    $user_id = $_SESSION['user_id'];

    // Check ownership
    $stmt = $conn->prepare("SELECT file_path FROM photos WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $photo_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($photo = $result->fetch_assoc()) {
        // Delete image file
        if (file_exists($photo['file_path'])) {
            unlink($photo['file_path']);
        }

        // Delete DB record
        $del = $conn->prepare("DELETE FROM photos WHERE id = ?");
        $del->bind_param("i", $photo_id);
        $del->execute();
    }

    header("Location: explore.php");
    exit;
}
?>
