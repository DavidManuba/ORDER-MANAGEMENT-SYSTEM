<?php
// ... (PHP logic from previous register.php remains the same)
include 'db_connect.php'; 

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ... (Database check for existing username remains the same)
    $check_stmt = $conn->prepare("SELECT id FROM canteen WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $message = "Username already taken! Please choose another.";
        $message_class = "error";
    } else {
        // ... (Database insert remains the same)
        $insert_stmt = $conn->prepare("INSERT INTO canteen (username, password) VALUES (?, ?)");
        $insert_stmt->bind_param("ss", $username, $password);

        if ($insert_stmt->execute()) {
            $message = "Registration successful! You can now login.";
            $message_class = "success";
        } else {
            $message = "Error: " . $insert_stmt->error;
            $message_class = "error";
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="styles.css"> </head>
<body>
    <div class="container">
        <h2>Register Here</h2>
        <form method="post" action="register.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <?php if ($message): ?>
            <p class="message <?php echo $message_class; ?>"><?php echo $message; ?></p>
        <?php endif; ?>
        <a href="index.php">Already have an account? Login here.</a>
    </div>
</body>
</html>