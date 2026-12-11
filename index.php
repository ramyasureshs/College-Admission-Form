<!DOCTYPE html>
<html>
<head>
    <title>College Admission Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>College Admission Application</h2>

    <form action="success.php" method="POST" id="admissionForm">

        <label>Student Name</label>
        <input type="text" name="name" id="name" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Mobile Number</label>
        <input type="tel" name="mobile" pattern="[0-9]{10}" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option>Computer Science</option>
            <option>Information Science</option>
            <option>Electronics</option>
            <option>Mechanical</option>
            <option>Civil</option>
        </select>

        <label>Qualification</label>
        <select name="qualification" required>
            <option value="">Select Qualification</option>
            <option>PUC</option>
            <option>Diploma</option>
            <option>12th Standard</option>
        </select>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <button type="submit">Submit Application</button>

    </form>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>