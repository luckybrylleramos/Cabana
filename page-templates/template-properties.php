<?php
/**
 * Template Name: Properties Page
 * Template Post Type: page
 *
 * @package Cabana_Real_Estate
 */

get_header();
?>

<main id="main-content" class="main-content page-properties">
    <!-- Page Hero -->
    <section class="hero" style="background-image: url('<?php echo esc_url(CABANA_THEME_URI); ?>/images/properties-hero-bg.jpg');">
        <div class="hero-content">
            <h1><?php the_title(); ?></h1>
            <p><?php _e('Explore our premium collection of real estate listings', 'cabana-real-estate'); ?></p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'cabana-real-estate'); ?></a>
        <span>/</span>
        <span><?php the_title(); ?></span>
    </div>

    <div class="container">
        <!-- Filters Section -->
        <div class="filter-section">
            <form method="GET" class="filter-group" id="property-filters">
                <label for="developer-filter"><?php _e('Filter by Developer:', 'cabana-real-estate'); ?></label>
                <select name="developer" id="developer-filter">
                    <option value=""><?php _e('All Developers', 'cabana-real-estate'); ?></option>
                    <?php
                    $developers = get_terms(array(
                        'taxonomy' => 'developer',
                        'hide_empty' => true,
                    ));

                    if (!is_wp_error($developers)) {
                        foreach ($developers as $developer) {
                            echo '<option value="' . esc_attr($developer->slug) . '" ' . selected(isset($_GET['developer']) ? $_GET['developer'] : '', $developer->slug, false) . '>' . esc_html($developer->name) . '</option>';
                        }
                    }
                    ?>
                </select>

                <label for="property-type-filter"><?php _e('Property Type:', 'cabana-real-estate'); ?></label>
                <select name="property_type" id="property-type-filter">
                    <option value=""><?php _e('All Types', 'cabana-real-estate'); ?></option>
                    <option value="apartment" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'apartment'); ?>><?php _e('Apartment', 'cabana-real-estate'); ?></option>
                    <option value="villa" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'villa'); ?>><?php _e('Villa', 'cabana-real-estate'); ?></option>
                    <option value="townhouse" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'townhouse'); ?>><?php _e('Townhouse', 'cabana-real-estate'); ?></option>
                    <option value="penthouse" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'penthouse'); ?>><?php _e('Penthouse', 'cabana-real-estate'); ?></option>
                    <option value="studio" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'studio'); ?>><?php _e('Studio', 'cabana-real-estate'); ?></option>
                    <option value="land" <?php selected(isset($_GET['property_type']) ? $_GET['property_type'] : '', 'land'); ?>><?php _e('Land', 'cabana-real-estate'); ?></option>
                </select>

                <button type="submit" class="btn btn-primary"><?php _e('Filter', 'cabana-real-estate'); ?></button>
            </form>
        </div>

        <!-- Properties Grid -->
        <div class="grid grid-3">
            <?php
            $args = array(
                'post_type' => 'properties',
                'posts_per_page' => 12,
                'orderby' => 'date',
                'order' => 'DESC',
                'paged' => max(1, get_query_var('paged')),
            );

            // Add developer filter
            if (isset($_GET['developer']) && !empty($_GET['developer'])) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'developer',
                        'field' => 'slug',
                        'terms' => sanitize_text_field($_GET['developer']),
                    ),
                );
            }

            // Add property type filter
            if (isset($_GET['property_type']) && !empty($_GET['property_type'])) {
                $args['meta_query'] = array(
                    array(
                        'key' => '_property_type',
                        'value' => sanitize_text_field($_GET['property_type']),
                    ),
                );
            }

            $properties = new WP_Query($args);

            if ($properties->have_posts()) :
                while ($properties->have_posts()) :
                    $properties->the_post();
                    get_template_part('template-parts/content', 'property-card');
                endwhile;

                // Pagination
                echo '<div class="pagination" style="grid-column: 1 / -1;">';
                echo paginate_links(array(
                    'total' => $properties->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                ));
                echo '</div>';

                wp_reset_postdata();
            else :
                echo '<p class="no-results-msg">' . __('No properties found matching your criteria. Please try different filters.', 'cabana-real-estate') . '</p>';
            endif;
            ?>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <h2><?php _e('Can\'t Find What You\'re Looking For?', 'cabana-real-estate'); ?></h2>
        <p><?php _e('Let our expert team help you find the perfect property. Contact us today!', 'cabana-real-estate'); ?></p>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-secondary">
            <?php _e('Get in Touch', 'cabana-real-estate'); ?>
        </a>
    </div>
</main>

<?php get_footer(); ?>

