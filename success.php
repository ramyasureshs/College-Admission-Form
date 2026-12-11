<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Please submit the application form first.");
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST['name']);
$dob = clean($_POST['dob']);
$email = clean($_POST['email']);
$mobile = clean($_POST['mobile']);
$gender = clean($_POST['gender']);
$department = clean($_POST['department']);
$qualification = clean($_POST['qualification']);
$address = clean($_POST['address']);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admission Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Application Submitted Successfully!</h2>

    <h3>Student Details</h3>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Mobile:</b> <?php echo $mobile; ?></p>
    <p><b>Gender:</b> <?php echo $gender; ?></p>
    <p><b>Department:</b> <?php echo $department; ?></p>
    <p><b>Qualification:</b> <?php echo $qualification; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>

    <button onclick="window.print()">Print Application</button>

    <a href="index.php">Go Back</a>

</div>

</body>
</html>