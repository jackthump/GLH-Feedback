<?php
// Handles user signup, validates input, stores customer account and starts session.
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['userEmail'] ?? '');
    $username = trim($_POST['userName'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($firstName === '' || $lastName === '' || $email === '' || $username === '' || $password === '') {
        header('Location: account.php?signup=failed');
        exit();
    }

    $role = "customer";
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (firstName, lastName, userEmail, userName, passwordHash, role)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    try {
        $stmt->execute([$firstName, $lastName, $email, $username, $hashedPassword, $role]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            header('Location: account.php?signup=duplicate');
            exit();
        }

        header('Location: account.php?signup=failed');
        exit();
    }

    $newUserId = $pdo->lastInsertId();

    $_SESSION['user_id'] = $newUserId;
    $_SESSION['firstName'] = $firstName;
    $_SESSION['lastName'] = $lastName;
    $_SESSION['userEmail'] = $email;
    $_SESSION['userName'] = $username;
    $_SESSION['role'] = $role;

    header("Location: accountDash.php");
    exit();
}
?>

