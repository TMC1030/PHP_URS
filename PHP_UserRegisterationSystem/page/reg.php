<?php
include '../db/db_connect.php';

$message = '';
$toastClass = '';

if ($_SERVER['REQUEST_METHOD']=="POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    // Check if email exists
    $checkEmailStmt = $conn->prepare("SELECT id FROM userdata WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $checkEmailStmt->store_result();

    if ($checkEmailStmt->num_rows > 0) {
        $message = "Email exists";
        $toastClass = "#5896d8";
    } else {
        $stmt = $conn->prepare("INSERT INTO userdata (first_name, last_name, email, `password`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $message = "Register success";
            $toastClass = "#6ce789";
        } else {
            $message = "Error: " . $stmt->error;
            $toastClass = "#d46873";
        }
        $stmt->close();
    }
    $checkEmailStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required><br><br>
        
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <button type="submit">Register</button>
        <p class="text-center" style="font-weight: 600; 
                color: black;">I have an Account <a href="./login.php" class="btn btn-light my-2 my-sm-0"
                      type="submit" style="font-weight:bolder;color:blue;">
                        login</a>
    </form>
    
    <p style="color: <?php echo $toastClass; ?>;"><?php echo $message; ?></p>
</body>
</html>