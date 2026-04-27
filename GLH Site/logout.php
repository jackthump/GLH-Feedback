<?php
// Logs out the user and destroys session.
session_start();
session_destroy();
header("Location: account.php");
exit();
?>