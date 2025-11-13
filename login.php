<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
        } else {
            echo "<p class='text-red-500 text-center'>Password salah!</p>";
        }
    } else {
        echo "<p class='text-red-500 text-center'>Email tidak ditemukan!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangNadin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-100">
    <div class="flex justify-center items-center min-h-screen">
        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg w-96">
            <h2 class="text-3xl font-bold text-pink-500 mb-6 text-center">Login to RuangNadin</h2>
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 mb-4 border rounded-md focus:outline-none focus:ring-2 focus:ring-pink-500">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 mb-4 border rounded-md focus:outline-none focus:ring-2 focus:ring-pink-500">
            <button type="submit" class="w-full bg-pink-500 text-white p-3 rounded-md hover:bg-pink-600 transition">Login</button>
            <p class="text-center mt-4 text-pink-500">Belum punya akun? <a href="register.php" class="text-pink-600">Daftar</a></p>
        </form>
    </div>
</body>
</html>
