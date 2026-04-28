<?php
require_once "dbconfig.php";

$id = $_GET['id'];

$sql = "DELETE FROM applicants WHERE applicant_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: index.php");
exit();
?>