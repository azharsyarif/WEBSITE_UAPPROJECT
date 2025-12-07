<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
    header("Location: views/user/home.php");
    exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: views/admin/home.php");
    exit;
}
require_once "views/guest/home.php";
