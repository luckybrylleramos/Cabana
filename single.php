<?php
/**
 * Single Property Template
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

<main id="main-content" class="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            $property_id = get_the_ID();
            $gallery      = cabana_get_property_gallery($property_id);       // gallery-only images
            $slider_images = cabana_get_property_slider_images($property_id); // featured + gallery for slider
            ?>

            <!-- Page Hero -->
            <section class="hero" style="<?php echo has_post_thumbnail() ? 'background-image: url(' . esc_url(get_the_post_thumbnail_url(null, 'full')) . ');' : ''; ?> min-height: 350px;">
                <div class="hero-content">
                    <h1><?php the_title(); ?></h1>
                    <?php
                    $location = get_post_meta($property_id, '_property_location', true);
                    if ($location) : ?>
                        <p><?php echo esc_html($location); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Breadcrumb -->
            <div class="breadcrumb" style="margin: 2rem; margin-bottom: 0;">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'cabana-real-estate'); ?></a>
                <span>/</span>
                <a href="<?php echo esc_url(home_url('/properties')); ?>"><?php _e('Properties', 'cabana-real-estate'); ?></a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>

            <div class="container" style="padding: 2rem;">
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <!-- Property Gallery Slider -->
                    <?php if (!empty($slider_images)) : ?>
                        <div class="gallery-slider">
                            <div class="slider-container">
                                <?php
                                foreach ($slider_images as $index => $image_id) {
                                    echo wp_get_attachment_image($image_id, 'property-gallery', false, array(
                                        'class' => 'slider-image ' . ($index === 0 ? 'active' : ''),
                                        'data-index' => $index,
                                    ));
                                }
                                ?>
                            </div>

                            <?php if (count($slider_images) > 1) : ?>
                                <button class="slider-nav slider-prev" id="slider-prev">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="slider-nav slider-next" id="slider-next">
                                    <i class="fas fa-chevron-right"></i>
                                </button>

                                <div class="slider-dots">
                                    <?php
                                    foreach ($slider_images as $index => $image_id) {
                                        echo '<button class="slider-dot ' . ($index === 0 ? 'active' : '') . '" data-index="' . $index . '"></button>';
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else : ?>
                        <div style="background-color: #f0f0f0; height: 400px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <p><?php _e('No images available', 'cabana-real-estate'); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Property Details Grid -->
                    <div class="grid grid-2" style="margin-top: 2rem; gap: 3rem;">
                        <!-- Property Information -->
                        <div>
                            <h1><?php the_title(); ?></h1>

                            <!-- Location -->
                            <div class="property-location" style="margin-top: 1rem; font-size: 1.1rem;">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo esc_html(cabana_get_property_location($property_id)); ?></span>
                            </div>

                            <!-- Price -->
                            <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 1.5rem; border-radius: 8px; margin: 1.5rem 0; text-align: center;">
                                <p style="font-size: 0.9rem; margin-bottom: 0.5rem; color: rgba(255,255,255,0.9);"><?php _e('Price', 'cabana-real-estate'); ?></p>
                                <h2 style="color: white; margin-bottom: 0;"><?php echo esc_html(cabana_get_property_price($property_id)); ?></h2>
                            </div>

                            <!-- Key Details -->
                            <div style="background-color: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin: 1.5rem 0;">
                                <h3 style="margin-bottom: 1rem; text-align:center;"><?php _e('Property Details', 'cabana-real-estate'); ?></h3>
                                <div class="property-details" style="margin-bottom: 0; border-bottom: none;">
                                    <div class="property-detail">
                                        <div class="property-detail-label"><?php _e('Type', 'cabana-real-estate'); ?></div>
                                        <div class="property-detail-value"><?php echo esc_html(cabana_get_property_type($property_id)); ?></div>
                                    </div>
                                    <div class="property-detail">
                                        <div class="property-detail-label"><?php _e('Bedrooms', 'cabana-real-estate'); ?></div>
                                        <div class="property-detail-value"><?php echo esc_html(cabana_get_property_bedrooms($property_id) ?? 'N/A'); ?></div>
                                    </div>
                                    <div class="property-detail">
                                        <div class="property-detail-label"><?php _e('Area', 'cabana-real-estate'); ?></div>
                                        <div class="property-detail-value"><?php echo esc_html(cabana_get_property_area($property_id) ?? 'N/A'); ?> Sq. Ft.</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Developer -->
                            <?php
                            $developer = cabana_get_property_developer($property_id);
                            if ($developer) :
                                $developer_url = get_term_link($developer, 'developer');
                                $qr_id         = get_post_meta($property_id, '_property_qr_code', true);
                                $qr_url        = $qr_id ? wp_get_attachment_image_url((int) $qr_id, 'full') : '';
                                ?>
                                <div style="margin: 1.5rem 0; display: flex; align-items: center; gap: 0.75rem; justify-content: space-between;">
                                    <div>
                                        <p style="font-size: 0.9rem; color: var(--text-color); margin-bottom: 0.5rem;"><?php _e('Developer', 'cabana-real-estate'); ?></p>
                                        <p href="<?php echo esc_url($developer_url); ?>" style="font-size: 1.1rem; font-weight: 600; color: var(--primary-color);">
                                            <?php echo esc_html($developer->name); ?>
                                        </p>
                                    </div>
                                    <?php if ($qr_url) : ?>
                                        <img src="<?php echo esc_url($qr_url); ?>"
                                             alt="<?php echo esc_attr(sprintf(__('Permit QR code for %s', 'cabana-real-estate'), $developer->name)); ?>"
                                             width="38" height="38"
                                             style="width:100px;height:100px;flex-shrink:0;border-radius:4px;">
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Description -->
                            <div style="margin: 2rem 0;">
                                <h3><?php _e('Description', 'cabana-real-estate'); ?></h3>
                                <div class="entry-content">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar: Contact Form 7 -->
                        <div>
                            <div class="sidebar" style="position: sticky; top: 100px;">
                                <h3 style="margin-bottom: 1.5rem;"><?php _e('Interested in This Property?', 'cabana-real-estate'); ?></h3>
                                <?php echo do_shortcode('[contact-form-7 id="0aa6cd2" title="Property Form"]'); ?>

                                <!-- Contact Information -->
                                <div style="margin-top: 2rem; padding-top: 2rem; border: none; border-top: 1px solid var(--border-color);">
                                    <h4><?php _e('Contact Us', 'cabana-real-estate'); ?></h4>
                                    <ul style="list-style: none; margin-top: 1rem;">
                                        <li style="margin-bottom: 0.75rem;">
                                            <i class="fas fa-phone" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                                            <a href="tel:+971585507715">+971 58 550 7715</a>
                                        </li>
                                        <li style="margin-bottom: 0.75rem;">
                                            <i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                                            <a href="mailto:info@cabana.ae">info@cabanarealestates.com</a>
                                        </li>
                                        <li>
                                            <i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                                            <span><?php _e('Office No. 33 - Penthouse, Latifa Tower,
Sheikh Zayed Road, Trade Center First,
Dubai, United Arab Emirates', 'cabana-real-estate'); ?></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Property Gallery -->
                    <?php if (!empty($gallery)) : ?>
                        <section style="margin-top: 4rem; padding-top: 2rem; border: none; border-top: 2px solid var(--border-color);">
                            <h2><?php _e('Property Gallery', 'cabana-real-estate'); ?></h2>
                            <div class="property-gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-top: 2rem;">
                                <?php foreach ($gallery as $image_id) : ?>
                                    <?php $full_url = wp_get_attachment_image_url($image_id, 'full'); ?>
                                    <a href="<?php echo esc_url($full_url); ?>" class="gallery-item" target="_blank" rel="noopener"
                                       style="display: block; overflow: hidden; border-radius: 8px; aspect-ratio: 4/3;">
                                        <?php echo wp_get_attachment_image($image_id, 'property-gallery', false, array(
                                            'style'        => 'width:100%; height:100%; object-fit:cover; transition: transform 0.3s ease;',
                                            'onmouseover'  => "this.style.transform='scale(1.05)'",
                                            'onmouseout'   => "this.style.transform='scale(1)'",
                                        )); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- Related Properties -->
                    <section style="margin-top: 4rem; padding-top: 2rem; border: none; border-top: 2px solid var(--border-color);">
                        <h2><?php _e('Related Properties', 'cabana-real-estate'); ?></h2>
                        <div class="grid grid-3" style="margin-top: 2rem;">
                            <?php
                            $related_args = array(
                                'post_type' => 'properties',
                                'posts_per_page' => 3,
                                'exclude' => $property_id,
                                'orderby' => 'rand',
                            );

                            // Get related by developer
                            $developer_obj = cabana_get_property_developer($property_id);
                            if ($developer_obj) {
                                $related_args['tax_query'] = array(
                                    array(
                                        'taxonomy' => 'developer',
                                        'field' => 'term_id',
                                        'terms' => $developer_obj->term_id,
                                    ),
                                );
                            }

                            $related = new WP_Query($related_args);

                            if ($related->have_posts()) :
                                while ($related->have_posts()) :
                                    $related->the_post();
                                    get_template_part('template-parts/content', 'property-card');
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </section>
                </article>
            </div>

            <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>

