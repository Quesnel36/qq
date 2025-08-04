<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/auth_functions.php';

$loggedIn = is_logged_in();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal de Trading Pro</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php if (!$loggedIn): ?>
        <?php include 'login.php'; ?>
        <?php include 'register.php'; ?>
    <?php else: ?>
        <?php include 'header.php'; ?>
        <div id="app-container">
            <?php
            $page = $_GET['page'] ?? 'trade-form';
            switch ($page) {
                case 'trade-history': include 'trade_history.php'; break;
                case 'dashboard': include 'dashboard.php'; break;
                case 'admin-panel': include 'admin_panel.php'; break;
                default: include 'trade_form.php';
            }
            ?>
        </div>
    <?php endif; ?>

    <div id="image-modal" class="photo-modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="modal-image">
    </div>

    <script src="scripts.js"></script>
</body>
</html>