<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminpass.html");
    exit();
}
$con = mysqli_connect('localhost:3306', 'root', '', 'kiit_frames');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM student_details";
$result = mysqli_query($con, $sql);
?>
<html>
<head>
    <title>All Student Details</title>
    <link rel="stylesheet" href="student_style.css">
</head>
<body>
<fieldset>
<legend>All Student Details</legend>
    <h2>All Student Details</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Address</th>
            <th>Mobile</th>
            <th>Date of Birth</th>
            <th>Gender</th>
            <th>Branch</th>
            <th>Semester</th>
            <th>CGPA</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['roll']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
            <td><?php echo htmlspecialchars($row['dob']); ?></td>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
            <td><?php echo htmlspecialchars($row['branch']); ?></td>
            <td><?php echo htmlspecialchars($row['semester']); ?></td>
            <td><?php echo htmlspecialchars($row['cgpa']); ?></td>
        </tr>
        <?php } ?>
    </table>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</fieldset>
</body>
</html>
<?php
mysqli_close($con);
?>
