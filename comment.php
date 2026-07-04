<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "Not logged in"]);
    exit;
}

if (isset($_POST['photo_id'], $_POST['comment'])) {
    $photo_id = intval($_POST['photo_id']);
    $user_id = $_SESSION['user_id'];
    $comment = trim($_POST['comment']);

    if (!empty($comment)) {
        // Insert
        $stmt = $conn->prepare("INSERT INTO comments (user_id, photo_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $photo_id, $comment);
        $stmt->execute();

        // Count
        $count = $conn->query("SELECT COUNT(*) as cnt FROM comments WHERE photo_id=$photo_id")->fetch_assoc();
        $user = $conn->query("SELECT name FROM users WHERE id=$user_id")->fetch_assoc();

        echo json_encode([
            "success" => true,
            "user" => htmlspecialchars($user['name']),
            "comment" => htmlspecialchars($comment),
            "comment_count" => $count['cnt']
        ]);
        exit;
    }
}

echo json_encode(["success" => false, "error" => "Empty comment"]);
