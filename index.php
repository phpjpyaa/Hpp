<?php
require_once 'config.php';

// Roteamento básico
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Painel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    // Incluir páginas baseadas na rota
    switch($page) {
        case 'login':
            include 'pages/login.php';
            break;
        case 'dashboard':
            if (!isLoggedIn()) {
                redirect('index.php');
            }
            include 'pages/dashboard.php';
            break;
        case 'admin':
            if (!isLoggedIn() || !isAdmin()) {
                redirect('index.php?page=dashboard');
            }
            include 'pages/admin.php';
            break;
        default:
            include 'pages/login.php';
    }
    ?>
</body>
</html>