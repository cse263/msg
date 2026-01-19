<?php
$pdo = new PDO(
    "pgsql:host=172.18.0.3; dbname=arkdb",
    "postgres",
    "postgres",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
session_start();
