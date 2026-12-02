<?php require_once __DIR__ . "/../includes/bootstrap.php";
if (empty($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}
