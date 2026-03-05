<?php
/**
 * No Content Found Template Part
 *
 * @package Cabana_Real_Estate
 */
?>

<section class="no-content" style="padding: 4rem 2rem; text-align: center;">
    <div class="container">
        <h2><?php _e('No Content Found', 'cabana-real-estate'); ?></h2>
        <p><?php _e('Sorry, we couldn\'t find what you were looking for. Please try searching again or explore our site.', 'cabana-real-estate'); ?></p>

        <div style="margin-top: 2rem;">
            <a href="<?php echo esc_url(home_url('/properties')); ?>" class="btn btn-primary">
                <?php _e('View Properties', 'cabana-real-estate'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-secondary" style="margin-left: 1rem;">
                <?php _e('Back Home', 'cabana-real-estate'); ?>
            </a>
        </div>
    </div>
</section>

