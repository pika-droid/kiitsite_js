<html>
<head>
    <title>Student Search Results</title>
    <link rel="stylesheet" href="student_style.css">
    <style>
        .search-result-container {
            max-width: 700px;
            margin: 30px auto;
            padding: 24px;
            background: #b2e5c7;
            border: 1.5px solid #7fd6a7;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(33, 140, 74, 0.08);
        }
        .result-title {
            color: #218c4a;
            font-size: 1.5em;
            margin-bottom: 20px;
            text-align: center;
        }
        .result-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #7fd6a7;
            color: #145f33;
        }
        .result-item:last-child {
            border-bottom: none;
        }
        .result-label {
            font-weight: bold;
        }
        .result-value {
            text-align: right;
        }
        .error-message {
            color: #d32f2f;
            background: #ffebee;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin: 20px auto;
        }
        .search-again {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #218c4a;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            width: 100%;
            box-sizing: border-box;
            border: none;
            cursor: pointer;
        }
        .search-again:hover {
            background: #145f33;
        }
    </style>
</head>
<body>
<div class="search-result-container">
    <div class="result-title">Student Search Results</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_roll = $_POST['search_roll'];
    
    if (empty($search_roll)) {
        echo "<div class='error-message'>Please enter a roll number to search.</div>";
    } else {
        $con = mysqli_connect('localhost:3306', 'root', '', 'kiit_frames');
        if (!$con) {
            echo "<div class='error-message'>Connection failed: " . mysqli_connect_error() . "</div>";
        } else {
            $sql = "SELECT * FROM student_details WHERE roll = ?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "s", $search_roll);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
                $student = mysqli_fetch_assoc($result);
                ?>
                <div class="result-item">
                    <span class="result-label">Roll Number:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['roll']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Name:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['name']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Address:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['address']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Mobile Number:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['mobile']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Date of Birth:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['dob']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Gender:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['gender']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Branch:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['branch']); ?></span>
                </div>
                <div class="result-item">
                    <span class="result-label">Semester:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['semester']); ?></span>
                </div>
                <div class="result-item" style="border-bottom: none;">
                    <span class="result-label">CGPA:</span>
                    <span class="result-value"><?php echo htmlspecialchars($student['cgpa']); ?></span>
                </div>
                <?php
            } else {
                echo "<div class='error-message'>No student found with roll number: " . htmlspecialchars($search_roll) . "</div>";
            }
            
            mysqli_stmt_close($stmt);
            mysqli_close($con);
        }
    }
} else {
    echo "<div class='error-message'>Invalid request.</div>";
}
?>
    <button class="search-again" onclick="location.href='search_student_page.html';">Back to Search</Search></button>
</div>
</body>
</html>
