<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminpass.html");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con = mysqli_connect('localhost:3306', 'root', '', 'kiit_frames');
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $roll = $_POST['roll'];
    $sql = "DELETE FROM student_details WHERE roll = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $roll);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Student deleted successfully!'); window.location.href='delete_student.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='delete_student.php';</script>";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($con);
}
?>
<html>
<head>
    <title>Delete Student</title>
    <link rel="stylesheet" href="student_style.css">
</head>
<body>
<fieldset>
<legend>Delete Student</legend>
    <h2>Delete Student</h2>
    <form method="POST" action="delete_student.php">
        <label for="roll">Enter Roll Number to Delete:</label>
        <input type="text" id="roll" name="roll" required>
        <button type="submit">Delete</button>
    </form>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</fieldset>
</body>
</html>
