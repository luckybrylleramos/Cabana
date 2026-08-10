<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
 *
 * @package Cabana_Real_Estate
 */

get_header();
?>

<main id="main-content" class="main-content">

    <!-- Page Hero -->
    <section class="page-hero contact-hero">
        <div class="page-hero-overlay"></div>
        <div class="page-hero-content">
            <p class="page-hero-eyebrow"><?php _e('Get In Touch', 'cabana-real-estate'); ?></p>
            <h1 class="page-hero-title"><?php _e('Contact Us', 'cabana-real-estate'); ?></h1>
            <p class="page-hero-subtitle"><?php _e('We\'d love to hear from you. Reach out and our team will get back to you shortly.', 'cabana-real-estate'); ?></p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'cabana-real-estate'); ?></a>
            <span class="breadcrumb-sep"><i class="fa fa-chevron-right"></i></span>
            <span><?php _e('Contact', 'cabana-real-estate'); ?></span>
        </div>
    </div>

    <!-- Contact Info Cards -->
    <section class="contact-info-section">
        <div class="container">
            <div class="contact-info-cards">

                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fa fa-location-dot"></i>
                    </div>
                    <h4><?php _e('Address', 'cabana-real-estate'); ?></h4>
                    <p>Office No. 33 - Penthouse, Latifa Tower,<br>Sheikh Zayed Road, Trade Center First,<br>Dubai, United Arab Emirates</p>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <h4><?php _e('Email Us', 'cabana-real-estate'); ?></h4>
                    <p><a href="mailto:info@cabanarealestates.com">info@cabanarealestates.com</a></p>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-icon">
                        <i class="fa fa-phone"></i>
                    </div>
                    <h4><?php _e('Call Now', 'cabana-real-estate'); ?></h4>
                    <p>
                        <span class="contact-call-label"><?php _e('Tel', 'cabana-real-estate'); ?></span>
                        <a href="tel:+97143812024">(04) 381 2024</a>
                    </p>
                    <p>
                        <span class="contact-call-label"><?php _e('Mobile', 'cabana-real-estate'); ?></span>
                        <a href="tel:+971585507715">+971 58 550 7715</a>
                    </p>
                    <!--<p>
                        <span class="contact-call-label"><?php _e('Phone', 'cabana-real-estate'); ?></span>
                        <a href="tel:+447833349789">+44 7833 349789</a>
                    </p>-->
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Form + Map -->
    <section class="contact-main-section">
        <div class="container">
            <div class="contact-main-grid">

                <!-- CF7 Form -->
                <div class="contact-form-wrap">
                    <span class="section-label"><?php _e('Send a Message', 'cabana-real-estate'); ?></span>
                    <h2><?php _e('How Can We Help You?', 'cabana-real-estate'); ?></h2>
                    <p class="contact-form-intro"><?php _e('Fill in the form below and one of our property experts will be in touch with you very soon.', 'cabana-real-estate'); ?></p>
                    <div class="contact-cf7">
                        <?php echo do_shortcode('[contact-form-7 id="fbc4b8b" title="Contact Page"]'); ?>
                    </div>
                </div>

                <!-- Map -->
                <div class="contact-map-wrap">
                    <span class="section-label"><?php _e('Find Us', 'cabana-real-estate'); ?></span>
                    <h2><?php _e('Our Location', 'cabana-real-estate'); ?></h2>
                    <p class="contact-map-address"><i class="fa fa-location-dot"></i> Office No. 33 - Penthouse, Latifa
                        Tower, Sheikh Zayed Road, Trade Center First, Dubai, United Arab Emirates</p>
                    <div class="contact-map-embed">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4285.746925030474!2d55.17132707592753!3d25.10146603557055!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f6b0cebc998c3%3A0x82032c5f95d51280!2sCabana%20Real%20Estate!5e1!3m2!1sen!2sae!4v1772711325086!5m2!1sen!2sae"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
