<?php
session_start();
if (!isset($_SESSION['admin_logueado'])) {
    header("Location: login.php");
    exit;
}
?>