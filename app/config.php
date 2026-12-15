<?php
const DSN = 'mysql:host=localhost;dbname=quizzeo;charset=utf8mb4';
const USER = 'root';
const PASS = '';
define('OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
?>