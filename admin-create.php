<?php
// require 'database.php';

// $email = "admin@lusports.com";
// $password = "Admin@123";
// $password_hash = password_hash($password, PASSWORD_DEFAULT);

// $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
// $stmt->execute([$email]);

// if ($stmt->fetch()) {
//     echo "Admin user already exists! You can login with email: admin@lusports.com";
// } else {
//     $sql = "INSERT INTO users (user_type, full_name, email, password_hash, status) 
//             VALUES ('admin', 'Super Admin', ?, ?, 'active')";
//     $stmt = $conn->prepare($sql);
    
//     if($stmt->execute([$email, $password_hash])){
//         echo "Admin successfully created!<br>";
//         echo "Email: admin@lusports.com<br>";
//         echo "Password: Admin@123<br>";
//         echo "<b>Please delete this file (admin-create.php) now for security.</b>";
//     }
// }
?>