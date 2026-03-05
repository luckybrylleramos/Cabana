<?php
/**
 * Header template file
 *
 * @package Cabana_Real_Estate
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="header-container">
            <div class="site-logo">
                <?php cabana_display_logo(); ?>
                <?php if (!has_custom_logo()) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <img src="/wp-content/uploads/2026/02/logo.png" alt="Cabana Logo">
                    </a>
                <?php endif; ?>
            </div>

            <nav class="main-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-menu',
                    'container' => false,
                    'fallback_cb' => 'cabana_default_menu',
                    'items_wrap' => '%3$s',
                    'depth' => 2,
                ));
                ?>
            </nav>

            <button class="mobile-menu-button" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#main-content">
            <?php _e('Skip to content', 'cabana-real-estate'); ?>
        </a>

