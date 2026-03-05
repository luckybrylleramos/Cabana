<?php
/**
 * Property Card Template Part
 *
 * @package Cabana_Real_Estate
 */

$property_id = get_the_ID();
$price = cabana_get_property_price($property_id);
$location = cabana_get_property_location($property_id);
$type = cabana_get_property_type($property_id);
$bedrooms = cabana_get_property_bedrooms($property_id);
$area = cabana_get_property_area($property_id);
$developer = cabana_get_property_developer($property_id);
?>

<article class="property-card">
    <div class="property-image">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('property-featured'); ?>
        <?php else : ?>
            <img src="<?php echo esc_url(CABANA_THEME_URI); ?>/images/placeholder.jpg" alt="<?php the_title(); ?>">
        <?php endif; ?>
        <span class="property-badge"><?php echo esc_html($type ?? 'Property'); ?></span>
        <span class="property-price"><?php echo esc_html($price); ?></span>
    </div>

    <div class="property-content">
        <h3 class="property-title"><?php the_title(); ?></h3>

        <div class="property-location">
            <i class="fas fa-map-marker-alt"></i>
            <span><?php echo esc_html($location ?? __('Location not specified', 'cabana-real-estate')); ?></span>
        </div>

        <div class="property-details">
            <div class="property-detail">
                <div class="property-detail-label"><?php _e('Beds', 'cabana-real-estate'); ?></div>
                <div class="property-detail-value"><?php echo esc_html($bedrooms ?? 'N/A'); ?></div>
            </div>
            <div class="property-detail">
                <div class="property-detail-label"><?php _e('Area', 'cabana-real-estate'); ?></div>
                <div class="property-detail-value"><?php echo esc_html($area ? number_format($area) . ' Sq.Ft' : 'N/A'); ?></div>
            </div>
            <div class="property-detail">
                <div class="property-detail-label"><?php _e('Type', 'cabana-real-estate'); ?></div>
                <div class="property-detail-value"><?php echo esc_html(ucfirst($type ?? 'N/A')); ?></div>
            </div>
        </div>

        <?php if ($developer) : ?>
            <div class="property-developer">
                <i class="fas fa-building"></i>
                <span><strong>Developer: <?php echo esc_html($developer->name); ?></strong></span>
                <!--<a href="<?php /*echo esc_url(get_term_link($developer, 'developer')); */?>">
                    <?php /*echo esc_html($developer->name); */?>
                </a>-->
            </div>
        <?php endif; ?>

        <a href="<?php the_permalink(); ?>" class="btn btn-primary property-button">
            <?php _e('View Details', 'cabana-real-estate'); ?>
        </a>
    </div>
</article>

