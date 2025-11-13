<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include('db.php');

if (isset($_GET['id'])) {
    $song_id = $_GET['id'];
    $sql = "SELECT * FROM songs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $song_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $song = $result->fetch_assoc();
}

if ($song) {
    echo "<div class='bg-pink-100 p-6 rounded-lg'>";
    echo "<h1 class='text-3xl font-bold text-pink-500'>Now Playing: " . $song['title'] . "</h1>";
    echo "<audio controls class='mt-4'><source src='" . $song['file_path'] . "' type='audio/mp3'></audio>";
    echo "</div>";
} else {
    echo "<p class='text-center text-red-500'>Song not found.</p>";
}
?>
