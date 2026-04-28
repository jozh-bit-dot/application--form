<?php
require_once "dbconfig.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $desired_position = $_POST['desired_position'];
    $skills = $_POST['skills'];
    $years_experience = $_POST['years_experience'];
    $education_level = $_POST['education_level'];

    $sql = "INSERT INTO applicants 
            (first_name, last_name, email, phone_number, desired_position, skills, years_experience, education_level)
            VALUES 
            (:first_name, :last_name, :email, :phone_number, :desired_position, :skills, :years_experience, :education_level)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':phone_number' => $phone_number,
        ':desired_position' => $desired_position,
        ':skills' => $skills,
        ':years_experience' => $years_experience,
        ':education_level' => $education_level
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Applicant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Add New Applicant</h2>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" required>

        <label>Desired Position:</label>
        <input type="text" name="desired_position" value="Software Engineer" required>

        <label>Skills:</label>
        <textarea name="skills" required></textarea>

        <label>Years of Experience:</label>
        <input type="number" name="years_experience" required>

        <label>Education Level:</label>
        <select name="education_level" required>
            <option value="">Select Education Level</option>
            <option value="Senior High School Graduate">Senior High School Graduate</option>
            <option value="College Undergraduate">College Undergraduate</option>
            <option value="Bachelor's Degree">Bachelor's Degree</option>
            <option value="Master's Degree">Master's Degree</option>
        </select>

        <button type="submit">Save Applicant</button>
        <a href="index.php" class="btn btn-back">Back</a>
    </form>
</div>

</body>
</html>