<?php
include '../db/db_connect.php';

$message = '';
$toastClass = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password === $confirmPassword) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE userdata SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashedPassword, $email);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "Password updated successfully";
                $toastClass = "#2e7d32";
            } else {
                $message = "Email not found";
                $toastClass = "#d46873";
            }
        } else {
            $message = "Error updating password";
            $toastClass = "#d46873";
        }
        $stmt->close();
    } else {
        $message = "Passwords do not match";
        $toastClass = "#d46873";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
</head>
<body>
    <h2>Forgot Password</h2>
    <form method="POST" action="">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">New Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required><br><br>

        <button type="submit">Reset Password</button>
        <a href="./login.php">Back to Login</a>
    </form>

    <p style="color: <?php echo htmlspecialchars($toastClass); ?>;"><?php echo htmlspecialchars($message); ?></p>
</body>
</html>