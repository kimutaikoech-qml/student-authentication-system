<?php
session_start();
require 'db.php';

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST['action'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // REGISTRATION
    if ($action == "register") {

        if (empty($username) || empty($password)) {
            $message = "Please fill in all registration fields.";
            $messageType = "error";

        } elseif (strlen($password) < 8) {
            $message = "Password must be at least 8 characters.";
            $messageType = "error";

        } else {
            try {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (username, password)
                        VALUES (:username, :password)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hashedPassword
                ]);

                $message = "Registration successful! You can now log in.";
                $messageType = "success";

            } catch (PDOException $e) {
                $message = "Username already exists or registration failed.";
                $messageType = "error";
            }
        }
    }

    // LOGIN
    elseif ($action == "login") {

        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Invalid username or password.";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login and Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="auth-container">

    <!-- LOGIN FORM -->
    <div class="auth-card">

        <h2>STUDENT LOGIN</h2>

        <p>Welcome back to the Student Portal</p>

        <form method="POST" action="login.php">

            <input type="hidden" name="action" value="login">

            <input type="text"
                   name="username"
                   placeholder="Enter Username"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Enter Password"
                   required>

            <button type="submit">LOGIN</button>

        </form>

    </div>


    <!-- REGISTRATION FORM -->
    <div class="auth-card">

        <h2>CREATE ACCOUNT</h2>

        <p>Register as a new student</p>

        <form method="POST" action="login.php">

            <input type="hidden" name="action" value="register">

            <input type="text"
                   name="username"
                   placeholder="Choose Username"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Create Password"
                   minlength="8"
                   required>

            <button type="submit">REGISTER</button>

        </form>

    </div>

    <?php if (!empty($message)): ?>
        <p class="<?php echo htmlspecialchars($messageType); ?> auth-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

</div>

</body>
</html>