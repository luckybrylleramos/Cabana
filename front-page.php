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
<section class="fp-hero">
    <div class="fp-hero__overlay"></div>
    <div class="fp-hero__particles" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>
    <div class="fp-hero__content">
        <p class="fp-hero__eyebrow">
            <span class="fp-hero__eyebrow-dot"></span>
            <?php _e('Dubai-Based &bull; RERA Registered &bull; ID: 28539', 'cabana-real-estate'); ?>
        </p>
        <h1 class="fp-hero__title">
            <?php _e('Welcome to', 'cabana-real-estate'); ?>
            <span class="fp-hero__title-brand"><?php _e('Cabana Real Estate', 'cabana-real-estate'); ?></span>
        </h1>
        <p class="fp-hero__tagline"><?php _e('We Offer the Best Property Prices', 'cabana-real-estate'); ?></p>
        <p class="fp-hero__desc"><?php _e('Your trusted property advisory &amp; development company in Dubai. We specialise in buying, selling, renting, and leasing — helping you find the perfect property at the right price.', 'cabana-real-estate'); ?></p>
        <div class="fp-hero__actions">
            <a href="#contact-form" class="fp-hero__btn fp-hero__btn--primary">
                <?php _e("Let's talk", 'cabana-real-estate'); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="<?php echo esc_url(home_url('/properties')); ?>" class="fp-hero__btn fp-hero__btn--ghost">
                <?php _e('View Properties', 'cabana-real-estate'); ?>
            </a>
        </div>
        <div class="fp-hero__badges">
            <div class="fp-hero__badge">
                <span class="fp-hero__badge-num">500+</span>
                <span class="fp-hero__badge-label"><?php _e('Properties', 'cabana-real-estate'); ?></span>
            </div>
            <div class="fp-hero__badge-divider"></div>
            <div class="fp-hero__badge">
                <span class="fp-hero__badge-num">10+</span>
                <span class="fp-hero__badge-label"><?php _e('Years Experience', 'cabana-real-estate'); ?></span>
            </div>
            <div class="fp-hero__badge-divider"></div>
            <div class="fp-hero__badge">
                <span class="fp-hero__badge-num">RERA</span>
                <span class="fp-hero__badge-label"><?php _e('Registered', 'cabana-real-estate'); ?></span>
            </div>
        </div>
    </div>
    <div class="fp-hero__scroll-indicator" aria-hidden="true">
        <span></span>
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
                    echo '<p>' . __('Your Next Property Is Coming Soon', 'cabana-real-estate') . '</p>';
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

    <!-- Capabilities Section -->
    <section class="fp-capabilities section">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow"><?php _e('Our Capabilities', 'cabana-real-estate'); ?></span>
                <h2><?php _e('What We Do', 'cabana-real-estate'); ?></h2>
                <p><?php _e('Comprehensive real estate services tailored to meet your every need in the Dubai property market.', 'cabana-real-estate'); ?></p>
            </div>
            <div class="fp-capabilities__grid">

                <div class="fp-cap-card">
                    <div class="fp-cap-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M6 7h12M6 11h8"/></svg>
                    </div>
                    <h3 class="fp-cap-card__title"><?php _e('Installment Booking', 'cabana-real-estate'); ?></h3>
                    <p class="fp-cap-card__desc"><?php _e('Under the possession-linked plan, buyers pay a booking amount — typically 10–20% of the purchase price — upfront, with the remainder structured in comfortable installments.', 'cabana-real-estate'); ?></p>
                </div>

                <div class="fp-cap-card fp-cap-card--featured">
                    <div class="fp-cap-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <h3 class="fp-cap-card__title"><?php _e('Property Management', 'cabana-real-estate'); ?></h3>
                    <p class="fp-cap-card__desc"><?php _e('Talk to our excellent team about how we can help you with your real estate investment. We provide high-quality property investment and management services.', 'cabana-real-estate'); ?></p>
                </div>

                <div class="fp-cap-card">
                    <div class="fp-cap-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </div>
                    <h3 class="fp-cap-card__title"><?php _e('Handover', 'cabana-real-estate'); ?></h3>
                    <p class="fp-cap-card__desc"><?php _e('The final stage for landlords when the tenancy agreement has been completed and the property is ready to be handed over to tenants.', 'cabana-real-estate'); ?></p>
                </div>

            </div>
        </div>
    </section>

    <!-- Goals Section -->
    <section class="fp-goals">
        <div class="fp-goals__bg-overlay"></div>
        <div class="container fp-goals__inner">
            <div class="fp-goals__header">
                <span class="section-eyebrow section-eyebrow--light"><?php _e('Our Goals', 'cabana-real-estate'); ?></span>
                <h2 class="fp-goals__title"><?php _e('Driven by Purpose, Guided by Values', 'cabana-real-estate'); ?></h2>
            </div>
            <div class="fp-goals__list">
                <div class="fp-goal-item">
                    <div class="fp-goal-item__num">01</div>
                    <p class="fp-goal-item__text"><?php _e('We strive to understand our markets and our clients\' needs.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="fp-goal-item">
                    <div class="fp-goal-item__num">02</div>
                    <p class="fp-goal-item__text"><?php _e('Relationships are everything to us; we connect people to their homes and communities.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="fp-goal-item">
                    <div class="fp-goal-item__num">03</div>
                    <p class="fp-goal-item__text"><?php _e('We believe that working with all our heart can help change the world.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="fp-goal-item">
                    <div class="fp-goal-item__num">04</div>
                    <p class="fp-goal-item__text"><?php _e('We love what we do, and it shows.', 'cabana-real-estate'); ?></p>
                </div>
                <div class="fp-goal-item">
                    <div class="fp-goal-item__num">05</div>
                    <p class="fp-goal-item__text"><?php _e('Our clients\' needs and best interests are at the heart of everything we do.', 'cabana-real-estate'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Buy With Cabana Section -->
    <section class="fp-why section">
        <div class="container">
            <div class="fp-why__grid">
                <div class="fp-why__media">
                    <div class="fp-why__media-inner">
                        <img src="/wp-content/uploads/2026/03/about-img.jpg" alt="<?php esc_attr_e('Why Buy With Cabana Real Estate', 'cabana-real-estate'); ?>" loading="lazy">
                        <div class="fp-why__media-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span><?php _e('RERA Certified', 'cabana-real-estate'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="fp-why__content">
                    <span class="section-eyebrow"><?php _e('Why Choose Us', 'cabana-real-estate'); ?></span>
                    <h2><?php _e('Why Buy With Cabana Real Estate?', 'cabana-real-estate'); ?></h2>
                    <p class="fp-why__lead"><?php _e('We love helping our buyers find their dream homes. That\'s why we work with each client individually, taking the time to understand their unique lifestyle, needs, and preferences.', 'cabana-real-estate'); ?></p>
                    <p class="fp-why__body"><?php _e('We offer a premium experience whether you want to buy, sell, or rent. Our team is dedicated to helping every client achieve their goals without stress, providing the right information at the right time.', 'cabana-real-estate'); ?></p>
                    <div class="fp-why__features">
                        <div class="fp-why__feature">
                            <div class="fp-why__feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <span><?php _e('Personalised property consultations', 'cabana-real-estate'); ?></span>
                        </div>
                        <div class="fp-why__feature">
                            <div class="fp-why__feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <span><?php _e('Transparent pricing with no hidden fees', 'cabana-real-estate'); ?></span>
                        </div>
                        <div class="fp-why__feature">
                            <div class="fp-why__feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <span><?php _e('End-to-end support from search to handover', 'cabana-real-estate'); ?></span>
                        </div>
                        <div class="fp-why__feature">
                            <div class="fp-why__feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <span><?php _e('RERA-registered and fully compliant', 'cabana-real-estate'); ?></span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary" style="margin-top:2rem;">
                        <?php _e('Get in Touch', 'cabana-real-estate'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Let's Talk Section -->
    <section id="contact-form" class="section lets-talk-section section-enhanced--deep" style="background-color: #f8f9fa;">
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
                                <p><a href="mailto:info@cabana-realestates.com">info@cabanarealestates.com</a></p>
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
                                <p><a href="tel:+971585507715">+971 58 550 7715</a></p>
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
                                <p><?php _e('Office No. 33 - Penthouse, Latifa Tower, Sheikh Zayed Road, Trade Center First, Dubai, United Arab Emirates'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Contact Form -->
                <div class="contact-form-section">
                    <?php echo do_shortcode('[contact-form-7 id="716db24" title="Home Page"]'); ?>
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

