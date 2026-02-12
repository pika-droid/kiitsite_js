<?php
session_start();
$con = mysqli_connect('localhost:3306', 'root', '', 'kiit_frames');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['admin_username'];
    $password = $_POST['admin_password'];

    $sql = "SELECT * FROM admin_info WHERE username=? AND password=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<html><head><title>Admin Login</title><link rel='stylesheet' href='student_style.css'></head><body><fieldset><legend>Admin Login</legend>";
        echo "<p style='color:red;'>Invalid credentials.</p>";
        echo "<a href='adminpass.html'>Back to Login</a>";
        echo "</fieldset></body></html>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);
} else {
    header("Location: adminpass.html");
    exit();
}
?>
