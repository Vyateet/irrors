<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "Not logged in"]);
    exit;
}

if (isset($_POST['photo_id'])) {
    $photo_id = intval($_POST['photo_id']);
    $user_id = $_SESSION['user_id'];

    // Check if already liked
    $check = $conn->prepare("SELECT id FROM likes WHERE user_id=? AND photo_id=?");
    $check->bind_param("ii", $user_id, $photo_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Unlike
        $delete = $conn->prepare("DELETE FROM likes WHERE user_id=? AND photo_id=?");
        $delete->bind_param("ii", $user_id, $photo_id);
        $delete->execute();
    } else {
        // Like
        $stmt = $conn->prepare("INSERT INTO likes (user_id, photo_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $photo_id);
        $stmt->execute();
    }

    // Return updated like count
    $likes = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE photo_id=$photo_id")->fetch_assoc();
    echo json_encode(["success" => true, "likes" => $likes['cnt']]);
    exit;
}

echo json_encode(["success" => false, "error" => "Invalid request"]);
