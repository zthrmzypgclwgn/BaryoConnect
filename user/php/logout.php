<?php
session_start();
session_destroy();
header("Location: ../html/login.html?success=" . urlencode("Logged out successfully"));
exit();
?>