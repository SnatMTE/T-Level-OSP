<?php

//General website stuff

$site_name = "ToKa Fitness";

// Database stuff

$db_host = 'localhost';
$db_user = 'root'; 
$db_pass = '';
$db_name = 'toka';

$conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);

// Let us display errors because sometimes PHP.ini is annoying
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Let's start our session cus we will forget later
session_start();

// Let's include our helper functions
include __DIR__ . '/functions/helper.php';
