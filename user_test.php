<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();

// Menambahkan data
$db->insertUser("Riku", "riku@gmail.com");
$db->insertUser("Keonho", "keonho@gmail.com");

// Menampilkan data
$users = $db->getAllUsers();

echo "<h2>Daftar User</h2>";

foreach ($users as $user) {
    echo "ID: " . $user["id"] . "<br>";
    echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
    echo "Email: " . htmlspecialchars($user["email"]) . "<hr>";
}

$db->close();
?>