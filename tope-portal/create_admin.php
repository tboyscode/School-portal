<?php
// 1. Connect to the database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=tope_portal;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to database successfully!<br>";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// 2. Admin details
$name = "Super Admin";
$email = "admin@example.com";   // change this to your real email!
$password = "admin123";         // change this to the password you want!
$role = "superadmin";

// 3. Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 4. Insert into the database
try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active)
                           VALUES (:name, :email, :password, :role, 1)");
    
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':password' => $hashedPassword,
        ':role' => $role
    ]);

    echo "✅ Super Admin created successfully!";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
