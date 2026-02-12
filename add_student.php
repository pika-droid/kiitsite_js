
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="student_style.css">
</head>
<body>
<fieldset>
<legend>Add Student</legend>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con = mysqli_connect('localhost:3306', 'root', '', 'kiit_frames');
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST['name'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $dob = $_POST['dob'];
    $roll = $_POST['roll'];
    $gender = $_POST['gender'];
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $cgpa = $_POST['cgpa'];

    // Check for duplicate mobile number
    $check_mobile_sql = "SELECT roll FROM student_details WHERE mobile = ?";
    $check_stmt = mysqli_prepare($con, $check_mobile_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $mobile);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        echo "<p style='color:red;'>Error: Mobile number already exists.</p>";
        mysqli_stmt_close($check_stmt);
        mysqli_close($con);
        echo "<a href='student_details.html'>Back to Form</a>";
        exit();
    }
    mysqli_stmt_close($check_stmt);

    $sql = "INSERT INTO student_details (roll, name, address, mobile, dob, gender, branch, semester, cgpa)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssid", $roll, $name, $address, $mobile, $dob, $gender, $branch, $semester, $cgpa);

    try {
        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color:green;'>Student added successfully!</p>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            echo "<p style='color:red;'>A student with this roll number already exists.</p>";
        } else {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);
    echo "<a href='student_details.html'>Back to Form</a>";
} else {
    echo "<p>No data submitted.</p>";
}
?>
</fieldset>
</body>
</html>
