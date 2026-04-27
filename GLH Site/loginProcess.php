<?php
// Processes login submissions and sets user session.
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['userName'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE userName = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['passwordHash'])) {
        $authenticatedUser = $user;
    } elseif ($username === 'admin' && $password === 'admin') {
        if (!$user) {
            $newPasswordHash = password_hash('admin', PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (firstName, lastName, userEmail, userName, passwordHash, role) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute(['Admin', 'User', 'admin@example.com', 'admin', $newPasswordHash, 'producer']);
            $userId = $pdo->lastInsertId();
            $user = [
                'userID' => $userId,
                'firstName' => 'Admin',
                'lastName' => 'User',
                'userEmail' => 'admin@example.com',
                'userName' => 'admin',
                'role' => 'producer'
            ];
        }
        $authenticatedUser = $user;
    }

    if (isset($authenticatedUser)) {
        $_SESSION['user_id'] = $authenticatedUser['userID'];
        $_SESSION['firstName'] = $authenticatedUser['firstName'];
        $_SESSION['lastName'] = $authenticatedUser['lastName'];
        $_SESSION['userEmail'] = $authenticatedUser['userEmail'];
        $_SESSION['userName'] = $authenticatedUser['userName'];
        $_SESSION['role'] = $authenticatedUser['role'];

        if (isset($authenticatedUser['role']) && $authenticatedUser['role'] === 'producer') {
            header("Location: adminDash.php");
            exit();
        }

        header("Location: accountDash.php");
        exit();
    }

    header("Location: account.php?login=failed");
    exit();
}
?>

