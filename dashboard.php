<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="dashboard-box">

        <h2>STUDENT DASHBOARD</h2>

        <p class="welcome">
            Welcome,
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </p>

        <p>You have successfully logged in!</p>

        <hr>

        <h3>Student Portal</h3>

        <div class="dashboard-links">
            <a href="#" class="dashboard-btn">My Profile</a>
            <a href="#" class="dashboard-btn">My Courses</a>
            <a href="#" class="dashboard-btn">My Results</a>
        </div>

        <a href="logout.php" class="btn">LOGOUT</a>

    </div>

</body>
</html>