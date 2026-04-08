<?php
$host = 'db_claviculario'; 
$db   = 'claviculario_virtual';
$user = 'user_claviculario';
$pass = 'senha_chave_123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
