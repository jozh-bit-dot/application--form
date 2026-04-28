<?php
require_once "dbconfig.php";

$sql = "SELECT * FROM applicants ORDER BY applicant_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Software Engineer Application System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Software Engineer Application System</h1>

    <a href="create.php" class="btn">Add New Applicant</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Position</th>
            <th>Skills</th>
            <th>Experience</th>
            <th>Education</th>
            <th>Date Added</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($applicants as $applicant): ?>
        <tr>
            <td><?php echo $applicant['applicant_id']; ?></td>
            <td><?php echo $applicant['first_name'] . " " . $applicant['last_name']; ?></td>
            <td><?php echo $applicant['email']; ?></td>
            <td><?php echo $applicant['phone_number']; ?></td>
            <td><?php echo $applicant['desired_position']; ?></td>
            <td><?php echo $applicant['skills']; ?></td>
            <td><?php echo $applicant['years_experience']; ?> year/s</td>
            <td><?php echo $applicant['education_level']; ?></td>
            <td><?php echo $applicant['date_added']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $applicant['applicant_id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?php echo $applicant['applicant_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>