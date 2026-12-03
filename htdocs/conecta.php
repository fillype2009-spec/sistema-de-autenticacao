<?php
session_start();

try {
    $conn = new PDO('mysql:host=127.0.0.1;port=3306;dbname=sistema;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados.');
}
