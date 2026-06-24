<?php

include_once("../includes/auth_check.php");
include_once("../includes/db.php");

$id = (int) $_GET["id"];

$stmt = $conn->prepare("DELETE FROM entries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: dashboard.php");
exit();