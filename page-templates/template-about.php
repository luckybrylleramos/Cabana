<?php
/**
 * Template Name: About Page
 * Template Post Type: page
 *
 * @package Cabana_Real_Estate
 */

get_header();
?>

<main id="main-content" class="main-content">

    <!-- Page Hero -->
    <section class="page-hero about-hero">
        <div class="page-hero-overlay"></div>
        <div class="page-hero-content">
            <p class="page-hero-eyebrow"><?php _e('About Us', 'cabana-real-estate'); ?></p>
            <h1 class="page-hero-title"><?php _e('Cabana Real Estate', 'cabana-real-estate'); ?></h1>
            <p class="page-hero-subtitle"><?php _e('Helping investors building their dream &amp; business goals go to the perfection', 'cabana-real-estate'); ?></p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'cabana-real-estate'); ?></a>
            <span class="breadcrumb-sep"><i class="fa fa-chevron-right"></i></span>
            <span><?php _e('About Us', 'cabana-real-estate'); ?></span>
        </div>
    </div>

    <!-- Company Introduction -->
    <section class="about-intro-section">
        <div class="container">
            <div class="about-intro-grid">
                <div class="about-intro-text">
                    <span class="section-label"><?php _e('Who We Are', 'cabana-real-estate'); ?></span>
                    <h2><?php _e('Dubai\'s Trusted Property Advisory', 'cabana-real-estate'); ?></h2>
                    <p><?php _e('Cabana Real Estate is a Dubai based Property Advisory and Development Company Registered under Real Estate Regulatory Agency Dubai UAE. The RERA Identification Number is 28539 with the advisory and service activities of sale, purchase and renting or lease the properties.', 'cabana-real-estate'); ?></p>
                    <p><?php _e('This includes operating of self-owned or leased real estate such as apartment buildings and dwellings, non-residential buildings etc. also include operating of apartment Hotels and residential home sites.', 'cabana-real-estate'); ?></p>
                    <div class="about-badge">
                        <div class="about-badge-item">
                            <i class="fa fa-shield-halved"></i>
                            <div>
                                <strong><?php _e('RERA Registered', 'cabana-real-estate'); ?></strong>
                                <span><?php _e('ID: 28539', 'cabana-real-estate'); ?></span>
                            </div>
                        </div>
                        <div class="about-badge-item">
                            <i class="fa fa-location-dot"></i>
                            <div>
                                <strong><?php _e('Based in Dubai', 'cabana-real-estate'); ?></strong>
                                <span><?php _e('UAE', 'cabana-real-estate'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-intro-image">
                    <img src="/wp-content/uploads/2026/03/about-img.jpg" alt="<?php _e('About Cabana Real Estate', 'cabana-real-estate'); ?>" class="about-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="vision-mission-section">
        <div class="container">
            <div class="vm-grid">
                <div class="vm-card vm-vision">
                    <div class="vm-icon"><i class="fa fa-eye"></i></div>
                    <h3><?php _e('Our Vision', 'cabana-real-estate'); ?></h3>
                    <blockquote>
                        <?php _e('"To be the leader of real estate in the Mina region and across the world with a renowned reputation of honesty, integrity, impeccable customer service, helping others, and serving our community."', 'cabana-real-estate'); ?>
                    </blockquote>
                </div>
                <div class="vm-card vm-mission">
                    <div class="vm-icon"><i class="fa fa-bullseye"></i></div>
                    <h3><?php _e('Our Mission', 'cabana-real-estate'); ?></h3>
                    <blockquote>
                        <?php _e('"To develop a world class real estate concept across the entire nation and to become the world\'s most valuable and reputed real estate company."', 'cabana-real-estate'); ?>
                    </blockquote>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Goals -->
    <section class="about-goals-section">
        <div class="container">
            <div class="section-header-centered">
                <span class="section-label"><?php _e('What Drives Us', 'cabana-real-estate'); ?></span>
                <h2><?php _e('Our Goals', 'cabana-real-estate'); ?></h2>
            </div>
            <div class="goals-list">
                <div class="goal-item">
                    <span class="goal-icon"><i class="fa fa-chart-line"></i></span>
                    <p><?php _e('We strive to understand our markets and our clients\' needs.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="goal-item">
                    <span class="goal-icon"><i class="fa fa-handshake"></i></span>
                    <p><?php _e('Relationships are everything to us; we connect people to their homes and to their communities.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="goal-item">
                    <span class="goal-icon"><i class="fa fa-heart"></i></span>
                    <p><?php _e('We believe that working with "all heart" can change the world.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="goal-item">
                    <span class="goal-icon"><i class="fa fa-star"></i></span>
                    <p><?php _e('We love what we do and it shows.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="goal-item">
                    <span class="goal-icon"><i class="fa fa-user-check"></i></span>
                    <p><?php _e('Our clients\' needs and best interests are the heart of everything we do.', 'cabana-real-estate'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Buy With Cabana -->
    <section class="why-cabana-section">
        <div class="container">
            <div class="why-cabana-grid">
                <div class="why-cabana-text">
                    <span class="section-label"><?php _e('Your Best Choice', 'cabana-real-estate'); ?></span>
                    <h2><?php _e('Why Buy With Cabana Real Estate?', 'cabana-real-estate'); ?></h2>
                    <p><?php _e('We love helping our buyers find their dream home! That\'s why we work with each client individually, taking the time to understand their unique lifestyle, needs and wishes.', 'cabana-real-estate'); ?></p>
                    <p><?php _e('We are offering the most premium experience whether you need to buy, sell or rent. We are dedicated to each client on his way to make goals without stress, providing information at the right time.', 'cabana-real-estate'); ?></p>
                    <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-primary btn-lg" style="margin-top:1rem;">
                        <?php _e('Browse Properties', 'cabana-real-estate'); ?>
                    </a>
                </div>
                <div class="why-cabana-features">
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fa fa-user-tie"></i></div>
                        <div class="why-feature-body">
                            <h4><?php _e('Personalised Service', 'cabana-real-estate'); ?></h4>
                            <p><?php _e('Every client receives dedicated, one-on-one attention tailored to their unique goals.', 'cabana-real-estate'); ?></p>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fa fa-medal"></i></div>
                        <div class="why-feature-body">
                            <h4><?php _e('Premium Experience', 'cabana-real-estate'); ?></h4>
                            <p><?php _e('We offer a seamless, stress-free journey whether buying, selling or renting.', 'cabana-real-estate'); ?></p>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fa fa-circle-info"></i></div>
                        <div class="why-feature-body">
                            <h4><?php _e('Right Information, Right Time', 'cabana-real-estate'); ?></h4>
                            <p><?php _e('We keep you informed at every step so you can make confident decisions.', 'cabana-real-estate'); ?></p>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fa fa-shield-halved"></i></div>
                        <div class="why-feature-body">
                            <h4><?php _e('Trusted & Regulated', 'cabana-real-estate'); ?></h4>
                            <p><?php _e('RERA-registered and committed to full transparency and integrity.', 'cabana-real-estate'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="about-cta-section">
        <div class="container">
            <div class="about-cta-inner">
                <h2><?php _e('Ready to Find Your Perfect Property?', 'cabana-real-estate'); ?></h2>
                <p><?php _e('Our team is here to guide you every step of the way.', 'cabana-real-estate'); ?></p>
                <div class="about-cta-buttons">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary btn-lg">
                        <?php _e('Contact Us', 'cabana-real-estate'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-outline btn-lg">
                        <?php _e('View Properties', 'cabana-real-estate'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
