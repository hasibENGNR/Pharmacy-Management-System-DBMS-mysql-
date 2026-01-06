<?php
session_start();

// Delete cookies as well
if (isset($_COOKIE['username'])) {
  setcookie('username', '', time() - 3600, '/');
}
if (isset($_COOKIE['role'])) {
  setcookie('role', '', time() - 3600, '/');
}

session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
