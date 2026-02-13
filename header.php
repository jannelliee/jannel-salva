<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
    <?php 
        
        $notification_bar = get_field('notification_bar', 'option');

        if ($notification_bar['notification_toggle'] == 1) { ?>
            <div class="notification-bar">
                <div class="container">
                    <?php echo $notification_bar['notification_text'] ?>
                </div>
                <button class="close-top-bar">×</button>
            </div>
        <?php  }
    ?>
    
    
    <div class="header-inner">
        <div class="container">
            <div class="site-logo">
                <?php the_custom_logo(); ?>
            </div>

            <!-- Desktop Menu -->
            <nav class="desktop-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'primary-menu',
                    'container'      => false,
                ));
                ?>
            </nav>

            <button class="menu-toggle" aria-label="Open Menu">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mobile-menu.png" alt="Mobile Menu">
            </button>
        </div>

        <!-- Offcanvas Mobile Menu -->
        <div class="mobile-menu">
            <button class="menu-close" aria-label="Close Menu">
                &times;
            </button>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'mobile-menu-list',
                'container'      => false,
            ));
            ?>
        </div>
    

    <div class="menu-overlay"></div>

</header>
