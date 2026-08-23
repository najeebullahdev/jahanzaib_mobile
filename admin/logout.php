<?php
/**
 * ADMIN LOGOUT
 * Destroys session and redirects to login
 */
session_start();
session_unset();
session_destroy();
header("Location: ../admin/login.php");
exit();
