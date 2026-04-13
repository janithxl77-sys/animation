<?php session_start(); include 'config.php'; ?>
<?php if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindValue(':email', $email);
    $res = $stmt->execute();
    $user = $res->fetchArray(SQLITE3_ASSOC);
    if($user && password_verify($pass, $user['password'])) {
        $_SESSION['admin'] = $user['email'];
        header("Location: admin_panel.php");
    } else $error = "Invalid";
} ?>
<form method="post">
    <input type="email" name="email" placeholder="Admin Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>
<a href="forgot_password.php">Forgot Password?</a>