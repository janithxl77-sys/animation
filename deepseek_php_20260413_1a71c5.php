<?php include 'config.php';
if(isset($_POST['email'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32));
    $db->exec("UPDATE users SET reset_token='$token' WHERE email='$email'");
    $link = "http://".$_SERVER['HTTP_HOST']."/reset_password.php?token=$token";
    mail($email, "Password Reset", "Click link: $link", "From: admin@yourdomain.com");
    echo "Reset link sent to email";
}
?>
<form method="post">
    <input type="email" name="email" required>
    <button type="submit">Send Reset Link</button>
</form>