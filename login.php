<?php
session_start();
include 'passconfig.php'; // Your DB connection

$message = "";

// --- LOGIN PROCESS ---
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $message = "Incorrect username or password!";
    }
}

// --- SECURE CHANGE PASSWORD ---
if (isset($_POST['change_password'])) {
    $username = $_POST['cp_username'];
    $current = hash('sha256', $_POST['cp_current']);
    $newpass = $_POST['cp_newpass'];
    $confirmpass = $_POST['cp_confirmpass'];

    if ($newpass !== $confirmpass) {
        $message = "New passwords do not match!";
    } else {
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$current'";
        $res = $conn->query($sql);

        if ($res->num_rows == 1) {
            $hashed = hash('sha256', $newpass);
            $update = $conn->query("UPDATE users SET password='$hashed' WHERE username='$username'");
            $message = $update ? "Password updated successfully!" : "Error updating password!";
        } else {
            $message = "Current password is incorrect!";
        }
    }
}

// --- Redirect if already logged in ---
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Product Tracker</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .box {
            width: 350px;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px #ccc;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: none;
            background: black;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .success {
            color: green;
            margin-top: 10px;
        }

        .link-btn {
            background: none;
            border: none;
            color: blue;
            cursor: pointer;
            text-decoration: underline;
            margin-top: 15px;
            font-size: 14px;
        }

        /* Change Password Modal */
        #changePassModal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #changePassModal .modal-content {
            background: #fff;
            width: 350px;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px #00000050;
        }

        #changePassModal input {
            margin: 8px 0;
        }

        #changePassModal button {
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Product Tracker Login</h3>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <button class="link-btn" onclick="document.getElementById('changePassModal').style.display='flex'">Change Password</button>

    <?php if($message != ""): ?>
        <p class="<?= strpos($message,'successfully')!==false?'success':'error' ?>"><?= $message ?></p>
    <?php endif; ?>
</div>

<!-- Secure Change Password Modal -->
<div id="changePassModal">
    <div class="modal-content">
        <h4>Change Password</h4>
        <form method="POST">
            <input type="text" name="cp_username" placeholder="Username" required>
            <input type="password" name="cp_current" placeholder="Current Password" required>
            <input type="password" name="cp_newpass" placeholder="New Password" required>
            <input type="password" name="cp_confirmpass" placeholder="Confirm New Password" required>
            <button type="submit" name="change_password">Submit</button>
        </form>
        <button class="link-btn" onclick="document.getElementById('changePassModal').style.display='none'">Cancel</button>
    </div>
</div>

</body>
</html>
