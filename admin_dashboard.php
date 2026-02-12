<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminpass.html");
    exit();
}
?>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="student_style.css">
    <style>
        .dashboard-container {
            max-width: 500px;
            margin: 40px auto;
            background: #f8fff9;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(33,140,74,0.10);
            padding: 32px 32px 24px 32px;
            text-align: center;
        }
        .dashboard-title {
            color: #218c4a;
            font-size: 2em;
            margin-bottom: 18px;
        }
        .dashboard-actions {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin: 30px 0 20px 0;
        }
        .dashboard-actions a {
            display: block;
            background: linear-gradient(90deg, #218c4a 60%, #7fd6a7 100%);
            color: #fff;
            text-decoration: none;
            font-size: 1.1em;
            font-weight: bold;
            padding: 14px 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(33,140,74,0.08);
            transition: background 0.2s, color 0.2s, transform 0.1s;
        }
        .dashboard-actions a:hover {
            background: linear-gradient(90deg, #145f33 60%, #9fd8b6 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.03);
        }
        .logout-link {
            display: inline-block;
            margin-top: 18px;
            color: #218c4a;
            background: #eaf7ee;
            border: 1px solid #7fd6a7;
            border-radius: 6px;
            padding: 8px 22px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s, color 0.2s;
        }
        .logout-link:hover {
            background: #b2e5c7;
            color: #145f33;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="dashboard-title">Admin Dashboard</div>
    <div class="dashboard-actions">
        <a href="student_details.html">Add New Student</a>
        <a href="delete_student.php">Delete Student</a>
        <a href="modify_student.php">Modify Student Details</a>
        <a href="display_students.php">Display All Students</a>
    </div>
    <a class="logout-link" href="logout.php">Logout</a>
</div>
</body>
</html>
