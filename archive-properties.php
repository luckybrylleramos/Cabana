<?php
/**
 * Archive Template: Properties CPT
 *
 * Handles the /properties/ URL which is the CPT archive.
 *
 * @package Cabana_Real_Estate
 */

get_header();
?>

<main id="main-content" class="main-content page-properties">

    <!-- Page Hero -->
    <section class="hero" style="background-image: url('<?php echo esc_url( CABANA_THEME_URI ); ?>/images/properties-hero-bg.jpg');">
        <div class="hero-content">
            <h1><?php _e( 'Our Properties', 'cabana-real-estate' ); ?></h1>
            <p><?php _e( 'Explore our premium collection of real estate listings', 'cabana-real-estate' ); ?></p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'cabana-real-estate' ); ?></a>
        <span>/</span>
        <span><?php _e( 'Properties', 'cabana-real-estate' ); ?></span>
    </div>

    <div class="container">

        <!-- Filters -->
        <div class="filter-section">
            <form method="GET" class="filter-group" id="property-filters">

                <label for="developer-filter"><?php _e( 'Filter by Developer:', 'cabana-real-estate' ); ?></label>
                <select name="developer" id="developer-filter">
                    <option value=""><?php _e( 'All Developers', 'cabana-real-estate' ); ?></option>
                    <?php
                    $developers = get_terms( array(
                        'taxonomy'   => 'developer',
                        'hide_empty' => true,
                    ) );
                    if ( ! is_wp_error( $developers ) ) {
                        foreach ( $developers as $dev ) {
                            printf(
                                '<option value="%s" %s>%s</option>',
                                esc_attr( $dev->slug ),
                                selected( $_GET['developer'] ?? '', $dev->slug, false ),
                                esc_html( $dev->name )
                            );
                        }
                    }
                    ?>
                </select>

                <label for="property-type-filter"><?php _e( 'Property Type:', 'cabana-real-estate' ); ?></label>
                <select name="property_type" id="property-type-filter">
                    <option value=""><?php _e( 'All Types', 'cabana-real-estate' ); ?></option>
                    <?php
                    $types = array(
                        'apartment'  => __( 'Apartment',  'cabana-real-estate' ),
                        'villa'      => __( 'Villa',      'cabana-real-estate' ),
                        'townhouse'  => __( 'Townhouse',  'cabana-real-estate' ),
                        'penthouse'  => __( 'Penthouse',  'cabana-real-estate' ),
                        'studio'     => __( 'Studio',     'cabana-real-estate' ),
                        'land'       => __( 'Land',       'cabana-real-estate' ),
                    );
                    foreach ( $types as $value => $label ) {
                        printf(
                            '<option value="%s" %s>%s</option>',
                            esc_attr( $value ),
                            selected( $_GET['property_type'] ?? '', $value, false ),
                            esc_html( $label )
                        );
                    }
                    ?>
                </select>

                <button type="submit" class="btn btn-primary"><?php _e( 'Filter', 'cabana-real-estate' ); ?></button>

            </form>
        </div>

        <!-- Properties Grid -->
        <?php
        // Build a fresh query so filters (developer / property_type) work on the archive.
        $paged = max( 1, get_query_var( 'paged' ) );

        $query_args = array(
            'post_type'      => 'properties',
            'posts_per_page' => 12,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'paged'          => $paged,
        );

        if ( ! empty( $_GET['developer'] ) ) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'developer',
                    'field'    => 'slug',
                    'terms'    => sanitize_text_field( $_GET['developer'] ),
                ),
            );
        }

        if ( ! empty( $_GET['property_type'] ) ) {
            $query_args['meta_query'] = array(
                array(
                    'key'   => '_property_type',
                    'value' => sanitize_text_field( $_GET['property_type'] ),
                ),
            );
        }

        $properties = new WP_Query( $query_args );
        ?>

        <div class="grid grid-3">
            <?php if ( $properties->have_posts() ) : ?>

                <?php while ( $properties->have_posts() ) : $properties->the_post(); ?>
                    <?php get_template_part( 'template-parts/content', 'property-card' ); ?>
                <?php endwhile; ?>

                <!-- Pagination -->
                <div class="pagination" style="grid-column: 1 / -1;">
                    <?php
                    echo paginate_links( array(
                        'total'   => $properties->max_num_pages,
                        'current' => $paged,
                    ) );
                    ?>
                </div>

                <?php wp_reset_postdata(); ?>

            <?php else : ?>
                <p class="no-results-msg">
                    <?php _e( 'No properties found matching your criteria. Please try different filters.', 'cabana-real-estate' ); ?>
                </p>
            <?php endif; ?>
        </div>

    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <h2><?php _e( "Can't Find What You're Looking For?", 'cabana-real-estate' ); ?></h2>
        <p><?php _e( 'Let our expert team help you find the perfect property. Contact us today!', 'cabana-real-estate' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary">
            <?php _e( 'Get in Touch', 'cabana-real-estate' ); ?>
        </a>
    </div>

</main>

<?php get_footer(); ?>

