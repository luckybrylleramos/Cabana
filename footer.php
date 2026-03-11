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
                                <img src="/wp-content/uploads/2026/02/logo.png" alt="<?php bloginfo('name'); ?>" class="footer-logo-img">
                            </a>
                        <?php endif; ?>
                    </div>
                    <p class="footer-brand-desc"><?php _e('Cabana Real Estate is a Dubai based property advisory and development company registered under Real Estate Regulatory Agency Dubai UAE.', 'cabana-real-estate'); ?></p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/cabanarealestatebrokerdubai" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/cabanarealestates" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/cabana-real-estate-dubai-7b0349236" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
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
                            <span><?php _e('Office #14, Floor 39, The One Tower,
Sheikh Zayed Road, Dubai, UAE', 'cabana-real-estate'); ?></span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+97143812024">(04) 381 2024</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+971585818404">+971 58 581 8404</a>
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

    <?php wp_footer(); ?>
</body>
</html>

