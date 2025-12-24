<?php
// Include config and functions
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Set default values
$page_title = isset($page_title) ? $page_title : 'Program Details – ' . SITE_NAME;
$page_description = isset($page_description) ? $page_description : DEFAULT_DESCRIPTION;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <title><?php echo sanitize_output($page_title); ?></title>
    <meta name="description" content="<?php echo sanitize_output($page_description); ?>">
    
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header>
    <div class="header-container">
        <div class="logo-container">
            <a href="../index.php">
                <img src="../assets/images/logo.png" alt="<?php echo sanitize_output(SITE_NAME); ?> Logo" height="75">
            </a>
        </div>
        <nav class="main-nav" role="navigation" aria-label="Main Navigation">
            <a href="../index.php" class="nav-link">Home</a>
            <a href="../programs.php" class="nav-link">Programs</a>
        </nav>
    </div>
</header>
