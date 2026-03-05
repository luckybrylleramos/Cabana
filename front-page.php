<?php
/**
 * Front Page Template
 *
 * @package Cabana_Real_Estate
 */

// This file should only be accessed through WordPress
if (!function_exists('get_header')) {
    die(
        '<h1>WordPress Not Installed</h1>' .
        '<p>This theme requires WordPress to be properly installed and configured.</p>' .
        '<p>Please ensure WordPress core files are in the parent directory.</p>'
    );
}

get_header();
?>

<!-- Hero Section -->
<section class="hero" style="background-image: url('<?php echo esc_url(CABANA_THEME_URI); ?>/images/hero-bg.jpg');">
    <div class="hero-content">
        <h1><?php _e('Find Your Dream Property', 'cabana-real-estate'); ?></h1>
        <p><?php _e('Discover premium real estate opportunities in Dubai and beyond', 'cabana-real-estate'); ?></p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-primary btn-lg">
                <?php _e('View Properties', 'cabana-real-estate'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-outline btn-lg">
                <?php _e('Contact Us', 'cabana-real-estate'); ?>
            </a>
        </div>
    </div>
</section>

<main id="main-content" class="main-content">

    <!-- Featured Properties Section -->
    <section class="section featured-properties-section section-enhanced">
        <!-- Decorative background blobs -->
        <div class="se-blob se-blob-1" aria-hidden="true"></div>
        <div class="se-blob se-blob-2" aria-hidden="true"></div>

        <div class="container" style="position:relative; z-index:1;">
            <div class="section-header section-header--accented featured-section-header">
                <span class="section-eyebrow"><?php _e('Hand-Picked For You', 'cabana-real-estate'); ?></span>
                <h2><?php _e('Luxury Living Starts Here', 'cabana-real-estate'); ?></h2>
                <p><?php _e('Where quality living meets smart investment.', 'cabana-real-estate'); ?></p>
            </div>

            <div class="grid grid-2 featured-grid">
                <?php
                $featured = cabana_get_featured_properties(2);

                if ($featured->have_posts()) :
                    while ($featured->have_posts()) :
                        $featured->the_post();
                        get_template_part('template-parts/content', 'property-card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>' . __('No featured properties found.', 'cabana-real-estate') . '</p>';
                endif;
                ?>
            </div>

            <div class="section-cta-row">
                <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-secondary section-cta-btn">
                    <?php _e('View All Properties', 'cabana-real-estate'); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left:8px;vertical-align:middle;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section">
        <div class="container">
            <h2><?php _e('Our Partners', 'cabana-real-estate'); ?></h2>
            <div class="partners-carousel-wrapper">
                <div class="partners-carousel">
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Sobha_logo.png" alt="Sobha" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Samana_logo.png" alt="Samana" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Imitiaz_logo.png" alt="Imitiaz" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Emaar_logo.png" alt="Emaar" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Danube_logo.png" alt="Danube" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Damac_logo.png" alt="Damac" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/BNW_logo.png" alt="BNW" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Azizi_logo.png" alt="Azizi" loading="lazy">
                    </div>
                    <!-- Duplicate items for infinite scroll effect -->
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Sobha_logo.png" alt="Sobha" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Samana_logo.png" alt="Samana" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Imitiaz_logo.png" alt="Imitiaz" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Emaar_logo.png" alt="Emaar" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Danube_logo.png" alt="Danube" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Damac_logo.png" alt="Damac" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/BNW_logo.png" alt="BNW" loading="lazy">
                    </div>
                    <div class="partner-item">
                        <img src="/wp-content/uploads/2026/03/Azizi_logo.png" alt="Azizi" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Let's Talk Section -->
    <section class="section lets-talk-section section-enhanced--deep" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="section-header">
                <h2><?php _e("Let's Talk", 'cabana-real-estate'); ?></h2>
                <p><?php _e('Get in touch with our team to discuss your real estate needs', 'cabana-real-estate'); ?></p>
            </div>

            <div class="lets-talk-content">
                <!-- Left Side: Contact Information -->
                <div class="contact-info-section">
                    <div class="contact-intro">
                        <h3><?php _e('Get in Touch', 'cabana-real-estate'); ?></h3>
                        <p><?php _e('Have questions about our properties or services? Our dedicated team is here to help you find the perfect real estate solution. Contact us today and let\'s start your real estate journey together.', 'cabana-real-estate'); ?></p>
                    </div>

                    <div class="contact-details">
                        <!-- Email -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4><?php _e('Email', 'cabana-real-estate'); ?></h4>
                                <p><a href="mailto:info@cabana-realestate.com">info@cabanarealestate.com</a></p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4><?php _e('Phone', 'cabana-real-estate'); ?></h4>
                                <p><a href="tel:+971501234567">+971 50 123 4567</a></p>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4><?php _e('Location', 'cabana-real-estate'); ?></h4>
                                <p><?php _e('Office #14, Floor 39, The One Tower, Sheikh Zayed Road, Dubai, UAE'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Contact Form -->
                <div class="contact-form-section">
                    <?php echo do_shortcode('[contact-form-7 id="7ef4ada" title="Contact form 1"]'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2><?php _e('About Cabana Real Estate', 'cabana-real-estate'); ?></h2>
            </div>

            <div class="about-preview">
                <div class="about-image">
                    <img src="/wp-content/uploads/2026/03/1.png"
                         alt="<?php _e('About Cabana', 'cabana-real-estate'); ?>">
                </div>
                <div class="about-content">
                    <h3><?php _e('Trusted Real Estate Partner in Dubai', 'cabana-real-estate'); ?></h3>
                    <p><?php _e('With over a decade of experience in the Dubai real estate market, Cabana Real Estate is your trusted partner for finding premium properties. We specialize in luxury apartments, villas, and commercial spaces across Dubai\'s most prestigious locations.', 'cabana-real-estate'); ?></p>

                    <div class="about-features">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35"
                                     fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M10.2077 1.82324C10.8117 1.82324 11.3014 2.31294 11.3014 2.91699V5.46908H11.666C11.6878 5.46908 11.7096 5.46908 11.7313 5.46908C12.3625 5.469 12.9412 5.46893 13.4119 5.53222C13.9304 5.60191 14.4783 5.7659 14.9289 6.21656C15.3797 6.66723 15.5436 7.21515 15.6133 7.73356C15.6766 8.20434 15.6766 8.78305 15.6764 9.41425C15.6764 9.43593 15.6764 9.45768 15.6764 9.47949V11.495C15.774 11.5722 15.8686 11.6563 15.9601 11.7479C16.6243 12.4121 16.8952 13.2387 17.0182 14.1542C17.1033 14.7864 17.1263 15.5381 17.1324 16.4066H17.8639V11.2441C17.8639 9.40898 17.8638 7.90885 18.0325 6.76422C18.2075 5.57731 18.5972 4.51756 19.59 3.82949C20.583 3.1414 21.712 3.14863 22.8848 3.40161C24.0158 3.64556 25.4204 4.17233 27.1386 4.81672L27.2785 4.86915C28.1469 5.19478 28.8818 5.47031 29.459 5.7634C30.073 6.07509 30.6038 6.45142 31.004 7.02892C31.4041 7.60644 31.5702 8.23553 31.6465 8.91984C31.7181 9.56329 31.7181 10.3481 31.7181 11.2755V30.9899H32.0827C32.6867 30.9899 33.1764 31.4796 33.1764 32.0837C33.1764 32.6877 32.6867 33.1774 32.0827 33.1774H2.91602C2.31196 33.1774 1.82227 32.6877 1.82227 32.0837C1.82227 31.4796 2.31196 30.9899 2.91602 30.9899H3.2806V17.4245C3.28056 16.1142 3.28051 15.0216 3.39713 14.1542C3.52023 13.2387 3.791 12.4121 4.45523 11.7479C4.54677 11.6563 4.64141 11.5722 4.73893 11.495V9.47949C4.73893 9.45768 4.73893 9.43593 4.73893 9.41423C4.73886 8.78304 4.73879 8.20433 4.80208 7.73356C4.87177 7.21515 5.03576 6.66723 5.48642 6.21656C5.93708 5.7659 6.48501 5.60191 7.00342 5.53222C7.47418 5.46893 8.05289 5.469 8.68409 5.46908C8.70577 5.46908 8.72753 5.46908 8.74935 5.46908H9.11393V2.91699C9.11393 2.31294 9.60363 1.82324 10.2077 1.82324ZM6.92643 10.6813C7.78322 10.5732 8.85403 10.5732 10.1319 10.5732H10.2835C11.5613 10.5732 12.6321 10.5732 13.4889 10.6813V9.47949C13.4889 8.7611 13.4866 8.33235 13.4453 8.02504C13.4264 7.88424 13.4041 7.8137 13.391 7.78193C13.388 7.77458 13.3856 7.76974 13.3841 7.76693L13.3821 7.76338L13.3786 7.76137C13.3758 7.7599 13.3709 7.75754 13.3636 7.75452C13.3318 7.74145 13.2613 7.71915 13.1205 7.70021C12.8132 7.65889 12.3844 7.65658 11.666 7.65658H8.74935C8.03096 7.65658 7.60221 7.65889 7.29489 7.70021C7.15409 7.71915 7.08355 7.74145 7.05179 7.75452C7.04444 7.75754 7.0396 7.7599 7.03678 7.76137L7.03324 7.76338L7.03123 7.76693C7.02975 7.76974 7.02739 7.77458 7.02437 7.78193C7.01131 7.8137 6.98901 7.88424 6.97007 8.02504C6.92875 8.33235 6.92643 8.7611 6.92643 9.47949V10.6813ZM5.4681 30.9899H9.11393V23.2578C9.11389 21.9475 9.11386 20.8549 9.23047 19.9875C9.35356 19.072 9.62433 18.2454 10.2886 17.5813C10.9528 16.917 11.7794 16.6462 12.6949 16.5231C13.3264 16.4382 14.0773 16.4152 14.9446 16.4089C14.9385 15.5774 14.9181 14.95 14.8503 14.4457C14.7597 13.7727 14.6034 13.4847 14.4133 13.2947C14.2233 13.1046 13.9353 12.9483 13.2623 12.8578C12.5579 12.7631 11.6135 12.7607 10.2077 12.7607C8.80183 12.7607 7.85748 12.7631 7.15304 12.8578C6.48008 12.9483 6.19206 13.1046 6.00202 13.2947C5.81197 13.4847 5.65561 13.7727 5.56514 14.4457C5.47042 15.1501 5.4681 16.0945 5.4681 17.5003V30.9899ZM11.3014 30.9899H23.6973V23.3337C23.6973 21.9278 23.6949 20.9834 23.6003 20.279C23.5097 19.606 23.3534 19.318 23.1634 19.128C22.9733 18.938 22.6853 18.7816 22.0123 18.6911C21.3079 18.5964 20.3635 18.5941 18.9577 18.5941H16.041C14.6352 18.5941 13.6908 18.5964 12.9864 18.6911C12.3134 18.7816 12.0254 18.938 11.8354 19.128C11.6453 19.318 11.4889 19.606 11.3985 20.279C11.3038 20.9834 11.3014 21.9278 11.3014 23.3337V30.9899ZM25.8848 30.9899H29.5306V11.3345C29.5306 10.3323 29.529 9.67017 29.4724 9.16213C29.4189 8.68138 29.3251 8.44689 29.206 8.27492C29.0868 8.10296 28.9002 7.93291 28.4688 7.71395C28.0131 7.48254 27.3936 7.24858 26.4553 6.89668C24.6315 6.21278 23.3782 5.74584 22.4236 5.53992C21.4921 5.33902 21.0985 5.44557 20.836 5.62744C20.5735 5.80932 20.3355 6.14055 20.1967 7.08316C20.0543 8.0493 20.0514 9.38673 20.0514 11.3345V16.4089C20.9199 16.415 21.6716 16.4381 22.3038 16.5231C23.2194 16.6462 24.046 16.917 24.7101 17.5813C25.3743 18.2454 25.6452 19.072 25.7682 19.9875C25.8849 20.8549 25.8848 21.9475 25.8848 23.2578V30.9899ZM7.03324 7.76338C7.03382 7.76279 7.03372 7.76299 7.03324 7.76338C7.03283 7.76388 7.03257 7.76404 7.03324 7.76338ZM13.4889 21.8753C13.4889 21.2713 13.9786 20.7816 14.5827 20.7816H20.416C21.0201 20.7816 21.5098 21.2713 21.5098 21.8753C21.5098 22.4794 21.0201 22.9691 20.416 22.9691H14.5827C13.9786 22.9691 13.4889 22.4794 13.4889 21.8753ZM13.4889 26.2503C13.4889 25.6463 13.9786 25.1566 14.5827 25.1566H20.416C21.0201 25.1566 21.5098 25.6463 21.5098 26.2503C21.5098 26.8544 21.0201 27.3441 20.416 27.3441H14.5827C13.9786 27.3441 13.4889 26.8544 13.4889 26.2503Z"
                                          fill="#217DE4"/>
                                </svg>
                            </div>
                            <div class="feature-text">
                                <h4><?php _e('1000+ Properties', 'cabana-real-estate'); ?></h4>
                                <p><?php _e('Extensive portfolio', 'cabana-real-estate'); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35"
                                     fill="none">
                                    <path d="M18.647 8.46903C19.0558 8.63832 19.3222 9.03714 19.3222 9.47953V15.3128C19.3222 15.9169 18.8325 16.4066 18.2285 16.4066C17.6244 16.4066 17.1347 15.9169 17.1347 15.3128V12.1201L16.8143 12.4404C16.3872 12.8676 15.6948 12.8676 15.2676 12.4404C14.8405 12.0133 14.8405 11.3208 15.2676 10.8936L17.4551 8.70613C17.7679 8.39332 18.2384 8.29974 18.647 8.46903Z"
                                          fill="#217DE4"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M10.9345 2.34414C12.6304 2.05802 14.8341 1.82324 17.4996 1.82324C20.165 1.82324 22.3687 2.05802 24.0646 2.34414L24.2614 2.37716C25.7346 2.62377 26.959 2.82875 27.9165 4.00794C28.5306 4.76423 28.7287 5.58156 28.7743 6.49462L29.4914 6.73362C30.1667 6.95872 30.7587 7.156 31.2284 7.37448C31.736 7.61067 32.2014 7.9149 32.5571 8.40842C32.9128 8.90193 33.0542 9.43956 33.1177 9.9959C33.1764 10.5105 33.1764 11.1345 33.1763 11.8465V12.0582C33.1763 12.6442 33.1764 13.1618 33.1331 13.5946C33.0862 14.0637 32.9823 14.5198 32.723 14.9605C32.4637 15.4013 32.1155 15.7136 31.7282 15.9823C31.3707 16.2304 30.9183 16.4817 30.406 16.7662L26.5552 18.9057C25.7685 20.4534 24.6878 21.8335 23.2016 22.8302C21.926 23.6857 20.3987 24.2273 18.5931 24.3818V27.3441H20.6788C21.8954 27.3441 22.9427 28.2027 23.1813 29.3957L23.5002 30.9899H26.2494C26.8534 30.9899 27.3431 31.4796 27.3431 32.0837C27.3431 32.6877 26.8534 33.1774 26.2494 33.1774H8.74935C8.1453 33.1774 7.6556 32.6877 7.6556 32.0837C7.6556 31.4796 8.1453 30.9899 8.74935 30.9899H11.4985L11.8174 29.3957C12.056 28.2027 13.1034 27.3441 14.3199 27.3441H16.4056V24.3818C14.6002 24.2272 13.073 23.6857 11.7975 22.8302C10.3114 21.8335 9.23086 20.4537 8.44424 18.9062L4.59255 16.7662C4.08029 16.4817 3.62788 16.2304 3.2705 15.9823C2.88318 15.7136 2.53491 15.4013 2.27556 14.9605C2.01621 14.5198 1.91239 14.0637 1.86551 13.5946C1.82225 13.1617 1.82227 12.6442 1.82228 12.0582L1.82227 11.8464C1.82221 11.1345 1.82215 10.5105 1.88089 9.9959C1.9444 9.43956 2.08588 8.90193 2.44157 8.40842C2.79727 7.9149 3.26255 7.61067 3.77027 7.37448C4.23991 7.156 4.83188 6.95872 5.50727 6.73362L6.22485 6.49443C6.27052 5.58145 6.46864 4.76418 7.08265 4.00794C8.04011 2.82875 9.26463 2.62377 10.7379 2.37716L10.9345 2.34414ZM13.7294 30.9899H21.2694L21.0362 29.8247C21.0023 29.6542 20.8526 29.5316 20.6788 29.5316H14.3199C14.1461 29.5316 13.9965 29.6542 13.9624 29.8247L13.7294 30.9899ZM6.27325 8.78413C6.37762 11.0012 6.62806 13.4516 7.25162 15.7411L5.69748 14.8777C5.12997 14.5624 4.77462 14.3635 4.51769 14.1852C4.28084 14.0208 4.2037 13.9239 4.1609 13.8512C4.11809 13.7785 4.07083 13.6639 4.04216 13.3771C4.01107 13.0659 4.0098 12.6587 4.00978 12.0095V11.9037C4.00975 11.1175 4.01139 10.6198 4.05429 10.244C4.09399 9.89614 4.15897 9.76683 4.21618 9.68745C4.27339 9.60807 4.37552 9.50554 4.69295 9.35787C5.03588 9.19833 5.50759 9.03935 6.2534 8.79075L6.27325 8.78413ZM27.7476 15.7407L29.3012 14.8777C29.8686 14.5624 30.224 14.3635 30.4809 14.1852C30.7178 14.0208 30.795 13.9239 30.8377 13.8512C30.8806 13.7785 30.9278 13.6639 30.9564 13.3771C30.9876 13.0659 30.9888 12.6587 30.9888 12.0095V11.9037C30.9889 11.1175 30.9872 10.6198 30.9443 10.244C30.9046 9.89614 30.8396 9.76683 30.7824 9.68745C30.7253 9.60807 30.623 9.50554 30.3057 9.35787C29.9627 9.19833 29.4911 9.03935 28.7453 8.79075L28.7259 8.7843C28.6215 11.0012 28.3711 13.4515 27.7476 15.7407ZM17.4996 4.01074C14.963 4.01074 12.8811 4.23414 11.2985 4.50116C9.53837 4.79813 9.16864 4.90922 8.78087 5.3868C8.39871 5.85746 8.36243 6.3026 8.44089 8.27888C8.57165 11.5727 9.00616 15.1272 10.3518 17.8305C11.0161 19.1649 11.8845 20.2547 13.016 21.0135C14.1402 21.7676 15.5905 22.2399 17.4996 22.2399C19.4086 22.2399 20.8589 21.7676 21.9831 21.0135C23.1147 20.2547 23.9831 19.1649 24.6474 17.8305C25.993 15.1272 26.4276 11.5727 26.5582 8.27888C26.6367 6.3026 26.6004 5.85746 26.2183 5.3868C25.8305 4.90922 25.4608 4.79813 23.7008 4.50116C22.118 4.23414 20.0361 4.01074 17.4996 4.01074Z"
                                          fill="#217DE4"/>
                                </svg>
                            </div>
                            <div class="feature-text">
                                <h4><?php _e('Expert Team', 'cabana-real-estate'); ?></h4>
                                <p><?php _e('Professional consultants', 'cabana-real-estate'); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35"
                                     fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M13.4902 28.4375C13.4902 27.8335 13.9799 27.3438 14.584 27.3438H20.4173C21.0214 27.3438 21.5111 27.8335 21.5111 28.4375C21.5111 29.0415 21.0214 29.5312 20.4173 29.5312H14.584C13.9799 29.5312 13.4902 29.0415 13.4902 28.4375ZM14.4625 32.0833C14.4625 31.4793 14.9522 30.9896 15.5563 30.9896H19.445C20.0491 30.9896 20.5388 31.4793 20.5388 32.0833C20.5388 32.6874 20.0491 33.1771 19.445 33.1771H15.5563C14.9522 33.1771 14.4625 32.6874 14.4625 32.0833Z"
                                          fill="#217DE4"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M6.19727 11.985C6.19727 6.29058 11.38 1.82324 17.4993 1.82324C23.6187 1.82324 28.8014 6.29058 28.8014 11.985V11.9898C28.7874 15.2074 27.4035 18.4128 24.9449 20.7445L24.942 20.7475L23.3318 22.263C23.0998 22.4814 22.9681 22.7861 22.9681 23.1047C22.9681 24.6406 21.723 25.8857 20.1871 25.8857H14.8116C13.2757 25.8857 12.0306 24.6406 12.0306 23.1047C12.0306 22.7861 11.899 22.4814 11.6669 22.263L10.0568 20.7475L10.0538 20.7445C7.59525 18.4128 6.21128 15.2074 6.19728 11.9898L6.19727 11.985ZM8.38477 11.9826C8.39678 14.5866 9.52257 17.2251 11.5576 19.156L11.5591 19.1574L13.1661 20.67C13.8374 21.3019 14.2181 22.1829 14.2181 23.1047C14.2181 23.4325 14.4838 23.6982 14.8116 23.6982H20.1871C20.5149 23.6982 20.7806 23.4325 20.7806 23.1047C20.7806 22.1829 21.1612 21.3019 21.8325 20.67L23.4396 19.1574L23.441 19.1561C25.4761 17.2251 26.602 14.5866 26.6139 11.9825C26.6123 7.72873 22.6548 4.01074 17.4993 4.01074C12.3438 4.01074 8.38622 7.72881 8.38477 11.9826Z"
                                          fill="#217DE4"/>
                                </svg>
                            </div>
                            <div class="feature-text">
                                <h4><?php _e('Premium Service', 'cabana-real-estate'); ?></h4>
                                <p><?php _e('24/7 support', 'cabana-real-estate'); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35"
                                     fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M15.9652 1.82324H19.0335C20.3438 1.8232 21.4364 1.82317 22.3038 1.93978C23.2194 2.06288 24.046 2.33365 24.7101 2.99787C25.3743 3.6621 25.6452 4.48868 25.7682 5.40421C25.8013 5.65077 25.8251 5.91552 25.842 6.19829C26.7016 6.19878 27.4283 6.20438 28.0271 6.26531C28.7176 6.33555 29.3582 6.48825 29.9357 6.87412C30.3737 7.16672 30.7496 7.5427 31.0422 7.98059C31.428 8.55809 31.5809 9.19884 31.651 9.88931C31.7181 10.549 31.7181 11.3638 31.7181 12.3403V30.9899H32.0827C32.6867 30.9899 33.1764 31.4796 33.1764 32.0837C33.1764 32.6877 32.6867 33.1774 32.0827 33.1774H2.91602C2.31196 33.1774 1.82227 32.6877 1.82227 32.0837C1.82227 31.4796 2.31196 30.9899 2.91602 30.9899H3.2806V12.3402C3.28057 11.3638 3.28056 10.549 3.34765 9.88931C3.4179 9.19884 3.5706 8.55809 3.95648 7.98059C4.24906 7.5427 4.62505 7.16672 5.06294 6.87412C5.64044 6.48825 6.28119 6.33555 6.97167 6.26531C7.57051 6.20438 8.29719 6.19878 9.15662 6.19829C9.17359 5.91552 9.19732 5.65077 9.23047 5.40421C9.35356 4.48868 9.62433 3.6621 10.2886 2.99787C10.9528 2.33365 11.7794 2.06288 12.6949 1.93978C13.5623 1.82317 14.6549 1.8232 15.9652 1.82324ZM9.11398 8.3859C8.26434 8.38684 7.66414 8.39365 7.19306 8.44157C6.67554 8.49421 6.43642 8.58728 6.27826 8.69297C6.07921 8.82596 5.90831 8.99686 5.77531 9.19591C5.66964 9.35406 5.57657 9.59318 5.52392 10.1107C5.46943 10.6465 5.4681 11.3493 5.4681 12.3962V30.9899H9.11393V21.5107H8.02018C7.41613 21.5107 6.92643 21.021 6.92643 20.417C6.92643 19.813 7.41613 19.3232 8.02018 19.3232H9.11393V17.1357H8.02018C7.41613 17.1357 6.92643 16.646 6.92643 16.042C6.92643 15.438 7.41613 14.9482 8.02018 14.9482H9.11393V12.7607H8.02018C7.41613 12.7607 6.92643 12.2711 6.92643 11.667C6.92643 11.0629 7.41613 10.5732 8.02018 10.5732H9.11393V8.67451C9.11393 8.57711 9.11392 8.4809 9.11398 8.3859ZM11.3014 30.9899H16.4056V27.7087C16.4056 27.1046 16.8953 26.6149 17.4993 26.6149C18.1034 26.6149 18.5931 27.1046 18.5931 27.7087V30.9899H23.6973V8.75033C23.6973 7.34448 23.6949 6.40012 23.6003 5.69569C23.5097 5.02273 23.3534 4.73472 23.1634 4.54467C22.9733 4.35462 22.6853 4.19826 22.0123 4.10778C21.3079 4.01308 20.3635 4.01074 18.9577 4.01074H16.041C14.6352 4.01074 13.6908 4.01308 12.9864 4.10778C12.3134 4.19826 12.0254 4.35462 11.8354 4.54467C11.6453 4.73472 11.4889 5.02273 11.3985 5.69569C11.3038 6.40012 11.3014 7.34448 11.3014 8.75033V30.9899ZM25.8848 12.7607H26.9785C27.5826 12.7607 28.0723 12.2711 28.0723 11.667C28.0723 11.0629 27.5826 10.5732 26.9785 10.5732H25.8848V8.67451C25.8848 8.57711 25.8848 8.4809 25.8848 8.3859C26.7344 8.38684 27.3345 8.39365 27.8057 8.44157C28.3231 8.49421 28.5623 8.58728 28.7205 8.69297C28.9194 8.82596 29.0903 8.99686 29.2233 9.19591C29.3291 9.35406 29.4221 9.59318 29.4747 10.1107C29.5293 10.6465 29.5306 11.3493 29.5306 12.3962V30.9899H25.8848V21.5107H26.9785C27.5826 21.5107 28.0723 21.021 28.0723 20.417C28.0723 19.813 27.5826 19.3232 26.9785 19.3232H25.8848V17.1357H26.9785C27.5826 17.1357 28.0723 16.646 28.0723 16.042C28.0723 15.438 27.5826 14.9482 26.9785 14.9482H25.8848V12.7607ZM17.4993 8.38574C16.4925 8.38574 15.6764 9.2019 15.6764 10.2087C15.6764 11.2154 16.4925 12.0316 17.4993 12.0316C18.5062 12.0316 19.3223 11.2154 19.3223 10.2087C19.3223 9.2019 18.5062 8.38574 17.4993 8.38574ZM13.4889 10.2087C13.4889 7.99377 15.2844 6.19824 17.4993 6.19824C19.7143 6.19824 21.5098 7.99377 21.5098 10.2087C21.5098 12.4236 19.7143 14.2191 17.4993 14.2191C15.2844 14.2191 13.4889 12.4236 13.4889 10.2087ZM13.4889 17.5003C13.4889 16.8963 13.9786 16.4066 14.5827 16.4066H20.416C21.0201 16.4066 21.5098 16.8963 21.5098 17.5003C21.5098 18.1044 21.0201 18.5941 20.416 18.5941H14.5827C13.9786 18.5941 13.4889 18.1044 13.4889 17.5003ZM13.4889 21.8753C13.4889 21.2713 13.9786 20.7816 14.5827 20.7816H20.416C21.0201 20.7816 21.5098 21.2713 21.5098 21.8753C21.5098 22.4794 21.0201 22.9691 20.416 22.9691H14.5827C13.9786 22.9691 13.4889 22.4794 13.4889 21.8753Z"
                                          fill="#217DE4"/>
                                </svg>
                            </div>
                            <div class="feature-text">
                                <h4><?php _e('Prime Locations', 'cabana-real-estate'); ?></h4>
                                <p><?php _e('Best neighborhoods', 'cabana-real-estate'); ?></p>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-outline"
                       style="margin-top: 1.5rem;">
                        <?php _e('Learn More', 'cabana-real-estate'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <div class="cta-section" style="margin: 0 2rem;">
        <h2><?php _e('Ready to Find Your Perfect Property?', 'cabana-real-estate'); ?></h2>
        <p><?php _e('Our expert team is here to help you navigate the Dubai real estate market and find the perfect home or investment property.', 'cabana-real-estate'); ?></p>
        <div class="cta-buttons">
            <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-outline">
                <?php _e('Browse Properties', 'cabana-real-estate'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-secondary">
                <?php _e('Get in Touch', 'cabana-real-estate'); ?>
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>

