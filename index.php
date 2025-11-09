<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data = [
        $_POST['fullname'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['dob'] ?? '',
        $_POST['gender'] ?? '',
        $_POST['course'] ?? '',
        $_POST['country'] ?? '',
        $_POST['state'] ?? '',
        $_POST['city'] ?? '',
        $_POST['pincode'] ?? '',
        $_POST['address'] ?? '',
        date('Y-m-d H:i:s')
    ];

    $file_path = "users.csv";

    if (($file = fopen($file_path, "a")) !== FALSE) {
        if(fputcsv($file, $data) !== FALSE){
            fclose($file);
            $row_count = count(file($file_path));
            header("Location: report.php?row=" . $row_count);
            exit();
        } else {
            $error = "Failed to write data to CSV.";
        }
    } else {
        $error = "Cannot open CSV file. Make sure 'users.csv' exists and is writable.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Registration Form</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <div class="gender-options">
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <label><input type="radio" name="gender" value="Other"> Other</label>
        </div>

        <label>Course</label>
        <select name="course" required>
            <option value="">--Select--</option>
            <option>BCA</option>
            <option>BBA</option>
            <option>B.Tech CSE</option>
            <option>MBA</option>
            <option>MCA</option>
        </select>

        <label>Country</label>
        <input type="text" name="country" required>

        <label>State</label>
        <input type="text" name="state" required>

        <label>City</label>
        <input type="text" name="city" required>

        <label>Pincode</label>
        <input type="text" name="pincode" required>

        <label>Address</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit">Submit</button>
    </form>
    <a href="users.php"><button>View All Users</button></a>
</div>
</body>
</html>
