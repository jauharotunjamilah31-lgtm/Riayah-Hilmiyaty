<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        header('Location: login.php');
    } else {
        echo "<p class='text-red-500 text-center'>Terjadi kesalahan: " . $stmt->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - RuangNadin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-100">
    <div class="flex justify-center items-center min-h-screen">
        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg w-96">
            <h2 class="text-3xl font-bold text-pink-500 mb-6 text-center">Daftar untuk RuangNadin</h2>
            <input type="text" name="username" placeholder="Username" required class="w-full p-3 mb-4 border rounded-md focus:outline-none focus:ring-2 focus:ring-pink-500">
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 mb-4 border rounded-md focus:outline-none focus:ring-2 focus:ring-pink-500">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 mb-4 border rounded-md focus:outline-none focus:ring-2 focus:ring-pink-500">
            <button type="submit" class="w-full bg-pink-500 text-white p-3 rounded-md hover:bg-pink-600 transition">Daftar</button>
            <p class="text-center mt-4 text-pink-500">Sudah punya akun? <a href="login.php" class="text-pink-600">Login</a></p>
        </form>
    </div>
</body>
</html>
