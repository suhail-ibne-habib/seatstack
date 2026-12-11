<?php

$DB_HOST = 'localhost';
$DB_USER = 'seatstack';
$DB_PASS = 'seatstack';
$DB_NAME = 'seatstack';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die('Database connection failed.');
}

mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SEAT_COUNT', 40);
define('FROM_CITY', 'Dhaka');
