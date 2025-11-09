<?php
$row_number = isset($_GET['row']) ? intval($_GET['row']) : 0;
$rows = file_exists("users.csv") ? array_map('str_getcsv', file("users.csv")) : [];
$last_row = $rows[$row_number-1] ?? [];

$fields = ["Full Name","Email","Phone","DOB","Gender","Course","Country","State","City","Pincode","Address","Date Submitted"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submission Report</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Submission Report</h2>
    <?php if(!empty($last_row)) {
        foreach($fields as $i => $field) {
            echo "<p><strong>$field:</strong> ".$last_row[$i]."</p>";
        }
    } else {
        echo "<p>No data found!</p>";
    } ?>
    <a href="index.php"><button>Back to Registration</button></a>
</div>
</body>
</html>
