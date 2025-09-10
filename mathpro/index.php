<?php
require_once 'config/config.php';
require_once 'includes/db.php';
$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'login': require 'views/login.php'; break;
    case 'register': require 'views/register.php'; break;
    case 'exam': require 'controllers/exam.php'; break;
    default: require 'views/home.php';
}
                      

