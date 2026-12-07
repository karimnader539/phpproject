<?php
session_start();

if (isset($_SESSION['3ohda_userstate'])) {
    header('location:views/main_page.php');
    exit;
}

require_once "views/login.html";
