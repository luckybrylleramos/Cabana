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
    <?php wp_head(); ?>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }

    // Set defaults - denied for new visitors
    gtag('consent', 'default', {
        analytics_storage: 'denied',
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        wait_for_update: 500
    });

    // Restore consent for returning visitors immediately
    (function() {
        var raw = (document.cookie.match('(?:^|;)\\s*cabana_cookie_consent=([^;]*)') || [])[1];
        if (raw) {
        try {
            var saved = JSON.parse(decodeURIComponent(raw));
            gtag('consent', 'update', {
            analytics_storage:  saved.analytics ? 'granted' : 'denied',
            ad_storage:         saved.ads       ? 'granted' : 'denied',
            ad_user_data:       saved.ads       ? 'granted' : 'denied',
            ad_personalization: saved.ads       ? 'granted' : 'denied'
            });
        } catch(e) {}
        }
    })();
    </script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MCRS4H7Q');</script>
    <!-- End Google Tag Manager -->

    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '971770402266507');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=971770402266507&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>

<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MCRS4H7Q"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="header-container">
            <div class="site-logo">
                <?php cabana_display_logo(); ?>
                <?php if (!has_custom_logo()) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <img src="/wp-content/uploads/2026/03/logo.png" alt="Cabana Logo">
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

