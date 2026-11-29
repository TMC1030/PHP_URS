<?php
session_start();
include '../db/db_connect.php';

$message = '';
$toastClass = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM userdata WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    $loginSuccess = false;
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_password);
        $stmt->fetch();
        if (password_verify($password, $db_password)) {
            $loginSuccess = true;
        }
    }

    $stmt->close();
    $conn->close();

    if ($loginSuccess) {
        session_regenerate_id(true);
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid email or password";
        $toastClass = "#d46873";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
        <a href="./reg.php" style="font-weight:bolder;color:blue;">Register</a> OR 
        <a href="./resetpassword.php" style="text-decoration: none;">Forgot Password</a>
    </form>
    
    <p style="color: <?php echo htmlspecialchars($toastClass); ?>;"><?php echo htmlspecialchars($message); ?></p>
</body>
</html>