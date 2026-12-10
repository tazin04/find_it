<?php
// logout.php - Logout handler for students
session_start();
session_unset();
session_destroy();

header("Location: index.php");
exit();
?>
