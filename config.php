<?php
// config.php - Configurações principais
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CONFIGURE AQUI SUAS INFORMAÇÕES DO BANCO!
define('DB_HOST', 'localhost');
define('DB_NAME', 'shivmodd_fucku');
define('DB_USER', 'root'); // Altere para seu usuário
define('DB_PASS', ''); // Altere para sua senha
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/');

// Conexão com banco de dados
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erro de conexão com o banco de dados. Verifique as configurações.");
}

// Funções auxiliares
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['a_level']) && $_SESSION['a_level'] >= 99;
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function getBaseUrl() {
    return BASE_URL;
}
?>