<?php
// ... (PHP logic from previous index.php remains the same)
session_start();
include 'db_connect.php';

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ... (Database check remains the same)
    $stmt = $conn->prepare("SELECT * FROM canteen WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: order.php"); 
        exit;
    } else {
        $message = "Invalid username or password!";
        $message_class = "error";
    }
    $stmt->close();
}
$conn->close();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: order.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="styles.css"> </head>
<body>
    <div class="container">
        <h2>Login Here</h2>
        <form method="post" action="index.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <?php if ($message): ?>
            <p class="message <?php echo $message_class; ?>"><?php echo $message; ?></p>
        <?php endif; ?>
        <a href="register.php">Don't have an account? Register here.</a>
    </div>
</body>
</html>