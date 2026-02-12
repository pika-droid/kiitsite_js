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
$student = null;
if (isset($_POST['search'])) {
    $roll = $_POST['roll'];
    $sql = "SELECT * FROM student_details WHERE roll = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $roll);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}
if (isset($_POST['update'])) {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $cgpa = $_POST['cgpa'];

    // Check for duplicate mobile number (excluding current student)
    $check_mobile_sql = "SELECT roll FROM student_details WHERE mobile = ? AND roll != ?";
    $check_stmt = mysqli_prepare($con, $check_mobile_sql);
    mysqli_stmt_bind_param($check_stmt, "ss", $mobile, $roll);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        echo "<script>alert('Error: Mobile number already exists for another student.'); window.location.href='modify_student.php';</script>";
        mysqli_stmt_close($check_stmt);
        mysqli_close($con);
        exit();
    }
    mysqli_stmt_close($check_stmt);

    $sql = "UPDATE student_details SET name=?, address=?, mobile=?, dob=?, gender=?, branch=?, semester=?, cgpa=? WHERE roll=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssids", $name, $address, $mobile, $dob, $gender, $branch, $semester, $cgpa, $roll);
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Student details updated successfully!'); window.location.href='modify_student.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='modify_student.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($con);
?>
<html>
<head>
    <title>Modify Student Details</title>
    <link rel="stylesheet" href="student_style.css">
</head>
<body>
<fieldset>
<legend>Modify Student Details</legend>
    <h2>Modify Student Details</h2>
    <form method="POST" action="modify_student.php">
        <label for="roll">Enter Roll Number to Search:</label>
        <input type="text" id="roll" name="roll" value="<?php echo isset($_POST['roll']) ? htmlspecialchars($_POST['roll']) : ''; ?>" required>
        <button type="submit" name="search">Search</button>
    </form>
    <?php if ($student) { ?>
    <form method="POST" action="modify_student.php">
        <label for="show_roll">Roll Number (Read-only):</label>
        <input type="text" id="show_roll" name="roll" value="<?php echo htmlspecialchars($student['roll']); ?>" readonly style="background-color: #e9ecef;">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($student['address']); ?>" required>
        <label for="mobile">Mobile Number:</label>
        <input type="tel" id="mobile" name="mobile" value="<?php echo htmlspecialchars($student['mobile']); ?>" pattern="[0-9]{10}" maxlength="10" required>
        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($student['dob']); ?>" required>
        <label>Gender:</label>
        <div class="gender-group">
            <label><input type="radio" name="gender" value="Male" <?php if($student['gender']==='Male') echo 'checked'; ?>> Male</label>
            <label><input type="radio" name="gender" value="Female" <?php if($student['gender']==='Female') echo 'checked'; ?>> Female</label>
            <label><input type="radio" name="gender" value="Other" <?php if($student['gender']==='Other') echo 'checked'; ?>> Other</label>
        </div>
        <label for="branch">Branch:</label>
        <select id="branch" name="branch" required>
            <option value="">Select Branch</option>
            <option value="CSE" <?php if($student['branch']==='CSE') echo 'selected'; ?>>CSE</option>
            <option value="ECE" <?php if($student['branch']==='ECE') echo 'selected'; ?>>ECE</option>
            <option value="ME" <?php if($student['branch']==='ME') echo 'selected'; ?>>ME</option>
            <option value="CE" <?php if($student['branch']==='CE') echo 'selected'; ?>>CE</option>
            <option value="EE" <?php if($student['branch']==='EE') echo 'selected'; ?>>EE</option>
            <option value="IT" <?php if($student['branch']==='IT') echo 'selected'; ?>>IT</option>
        </select>
        <label for="semester">Semester:</label>
        <select id="semester" name="semester" required>
            <option value="">Select Semester</option>
            <?php for($i=1;$i<=8;$i++) { ?>
                <option value="<?php echo $i; ?>" <?php if($student['semester']==$i) echo 'selected'; ?>><?php echo $i; ?></option>
            <?php } ?>
        </select>
        <label for="cgpa">CGPA:</label>
        <input type="number" id="cgpa" name="cgpa" step="0.01" min="4" max="10" value="<?php echo htmlspecialchars($student['cgpa']); ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
    <?php } ?>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</fieldset>
</body>
</html>
