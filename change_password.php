<?php
session_start();
include 'passconfig.php';

// Redirect kung hindi naka-login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username'];
    $current = hash('sha256', $_POST['current_password']);
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Check current password
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$current'";
    $result = $conn->query($sql);

    if ($result->num_rows != 1) {
        $message = "Current password is incorrect!";
    } elseif ($new !== $confirm) {
        $message = "New password and confirm password do not match!";
    } else {
        $new_hash = hash('sha256', $new);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE username=?");
        $stmt->bind_param("ss", $new_hash, $username);
        if($stmt->execute()) {
            $message = "Password changed successfully!";
        } else {
            $message = "Error updating password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        body { font-family: Arial; background: #f1f1f1; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { width: 350px; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px #ccc; text-align:center; }
        input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border:1px solid #ccc; }
        button { width: 100%; padding: 10px; margin-top:10px; border-radius: 5px; border:none; background:black; color:white; cursor:pointer; }
        .error { color: red; margin-top: 10px; }
        .success { color: green; margin-top: 10px; }
        a { display:block; margin-top:10px; text-decoration:none; color:#333; }
    </style>
</head>
<body>
<div class="box">
    <h3>Change Password</h3>
    <form method="POST">
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Change Password</button>
    </form>
    <?php if ($message != ""): ?>
        <p class="<?= strpos($message,'successfully')!==false?'success':'error' ?>"><?= $message ?></p>
    <?php endif; ?>
    <a href="index.php">Back to Dashboard</a>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
