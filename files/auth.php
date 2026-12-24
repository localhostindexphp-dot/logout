<?php
session_start();

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function checkAdmin() {
    checkAuth();
    if ($_SESSION['rol'] !== 'администратор') {
        header("Location: items.php");
        exit;
    }
}
?>