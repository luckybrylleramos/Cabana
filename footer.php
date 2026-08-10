<?php
/**
 * Footer template file
 *
 * @package Cabana_Real_Estate
 */
?>
    </div><!-- #main-content -->
    </div><!-- #page -->

    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">

                <!-- Logo + About -->
                <div class="footer-section footer-brand">
                    <div class="footer-logo">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <img src="/wp-content/uploads/2026/03/logo.png" alt="<?php bloginfo('name'); ?>" class="footer-logo-img">
                            </a>
                        <?php endif; ?>
                    </div>
                    <p class="footer-brand-desc"><?php _e('Cabana Real Estate is a Dubai based property advisory and development company registered under Real Estate Regulatory Agency Dubai UAE.', 'cabana-real-estate'); ?></p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/cabanarealestate" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/cabanarealestates" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/cabana-real-estate-broker-dubai" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3><?php _e('Quick Links', 'cabana-real-estate'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/properties')); ?>"><?php _e('Properties', 'cabana-real-estate'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php _e('About Us', 'cabana-real-estate'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php _e('Contact', 'cabana-real-estate'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3><?php _e('Contact Info', 'cabana-real-estate'); ?></h3>
                    <ul>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php _e('Office No. 33 - Penthouse, Latifa Tower,
Sheikh Zayed Road, Trade Center First,
Dubai, United Arab Emirates', 'cabana-real-estate'); ?></span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+97143812024">(04) 381 2024</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+971585507715">+971 58 550 7715</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:info@cabanarealestates.com">info@cabanarealestates.com</a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'cabana-real-estate'); ?></p>
            </div>
        </div>
    </footer>

    <!-- Floating Call Button -->
    <a href="tel:+971585507715" class="floating-call-btn" aria-label="<?php esc_attr_e('Talk to an Agent', 'cabana-real-estate'); ?>">
        <i class="fas fa-phone"></i>
        <span><?php _e('Talk to an Agent', 'cabana-real-estate'); ?></span>
    </a>

<!-- ===================== Cookie Consent Banner ===================== -->
    <div id="cabana-cookie-banner" role="dialog" aria-live="polite" aria-label="<?php esc_attr_e('Cookie preferences', 'cabana-real-estate'); ?>">
        <div class="cookie-banner-inner">

            <div class="cookie-banner-top">
                <div class="cookie-banner-icon">
                    <i class="fas fa-cookie-bite"></i>
                </div>
                <div class="cookie-banner-text">
                    <h3 class="cookie-banner-title"><?php _e('We value your privacy', 'cabana-real-estate'); ?></h3>
                    <p class="cookie-banner-desc"><?php _e('We use cookies to enhance your browsing experience, analyse site traffic, and deliver personalised property recommendations. You can accept all, reject non-essential cookies, or customise your preferences below.', 'cabana-real-estate'); ?></p>
                </div>
            </div>

            <div class="cookie-banner-options">
                <label class="cookie-toggle">
                    <input type="checkbox" id="consent-essential" checked disabled>
                    <span class="cookie-toggle-slider"></span>
                    <span class="cookie-toggle-label">
                        <?php _e('Essential', 'cabana-real-estate'); ?>
                        <small><?php _e('Always on', 'cabana-real-estate'); ?></small>
                    </span>
                </label>
                <label class="cookie-toggle">
                    <input type="checkbox" id="consent-analytics" checked>
                    <span class="cookie-toggle-slider"></span>
                    <span class="cookie-toggle-label">
                        <?php _e('Analytics', 'cabana-real-estate'); ?>
                        <small><?php _e('Performance & insights', 'cabana-real-estate'); ?></small>
                    </span>
                </label>
                <label class="cookie-toggle">
                    <input type="checkbox" id="consent-ads" checked>
                    <span class="cookie-toggle-slider"></span>
                    <span class="cookie-toggle-label">
                        <?php _e('Marketing', 'cabana-real-estate'); ?>
                        <small><?php _e('Personalised ads', 'cabana-real-estate'); ?></small>
                    </span>
                </label>
            </div>

            <div class="cookie-banner-actions">
                <button id="cookie-reject-all" class="cookie-btn cookie-btn-outline"><?php _e('Reject Non-Essential', 'cabana-real-estate'); ?></button>
                <button id="cookie-save-prefs" class="cookie-btn cookie-btn-secondary"><?php _e('Save Preferences', 'cabana-real-estate'); ?></button>
                <button id="cookie-accept-all" class="cookie-btn cookie-btn-primary"><?php _e('Accept All', 'cabana-real-estate'); ?></button>
            </div>

        </div>
    </div>
    <!-- =================== End Cookie Consent Banner =================== -->

    <?php wp_footer(); ?>
</body>
</html>

