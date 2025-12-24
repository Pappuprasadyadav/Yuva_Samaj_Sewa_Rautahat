<?php
// Include config and functions
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Set default values
$page_title = isset($page_title) ? $page_title : SITE_NAME . ' – Official NGO Website';
$page_description = isset($page_description) ? $page_description : DEFAULT_DESCRIPTION;
$page_keywords = isset($page_keywords) ? $page_keywords : DEFAULT_KEYWORDS;
$page_image = isset($page_image) ? $page_image : SITE_URL . '/assets/images/logo.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title><?php echo sanitize_output($page_title); ?></title>
    <meta name="title" content="<?php echo sanitize_output($page_title); ?>">
    <meta name="description" content="<?php echo sanitize_output($page_description); ?>">
    <meta name="keywords" content="<?php echo sanitize_output($page_keywords); ?>">
    <meta name="author" content="<?php echo sanitize_output(SITE_NAME); ?>">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo sanitize_output($page_title); ?>">
    <meta property="og:description" content="<?php echo sanitize_output($page_description); ?>">
    <meta property="og:image" content="<?php echo sanitize_output($page_image); ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="twitter:title" content="<?php echo sanitize_output($page_title); ?>">
    <meta property="twitter:description" content="<?php echo sanitize_output($page_description); ?>">
    <meta property="twitter:image" content="<?php echo sanitize_output($page_image); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Google Fonts (Optimized with font-display: swap) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- HEADER -->
<header>
    <div class="header-container">
        <div class="logo-container">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="<?php echo sanitize_output(SITE_NAME); ?> Logo" height="75">
            </a>
        </div>
        <nav class="main-nav" role="navigation" aria-label="Main Navigation">
            <?php
            $current_page = get_current_page();
            $nav_items = [
                'index' => 'Home',
                'programs' => 'Programs',
                'gallery' => 'Gallery',
                'donate' => 'Donate',
                'contact' => 'Contact',
                'volunteer' => 'Volunteer',
                'about' => 'About',
            ];
            
            foreach ($nav_items as $file => $label) {
                $active = is_active_page($file) ? ' active' : '';
                $url = ($file === 'index') ? 'index.php' : $file . '.php';
                echo '<a href="' . $url . '" class="nav-link' . $active . '" aria-label="' . sanitize_output($label) . '">' . sanitize_output($label) . '</a>';
            }
            ?>
        </nav>
        <button class="mobile-menu-toggle" aria-label="Toggle Mobile Menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
