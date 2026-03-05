<?php
/**
 * The template for displaying all pages
 *
 * Handles slug-based routing so pages with slugs matching
 * "properties", "about", or "contact" load their dedicated
 * templates automatically — no manual template assignment needed.
 *
 * @package Cabana_Real_Estate
 */

// Route by page slug to the correct dedicated template
$slug = get_post_field( 'post_name', get_the_ID() );

$slug_map = array(
    'properties' => 'page-templates/template-properties.php',
    'about'      => 'page-templates/template-about.php',
    'contact'    => 'page-templates/template-contact.php',
);

if ( isset( $slug_map[ $slug ] ) ) {
    $template_file = get_template_directory() . '/' . $slug_map[ $slug ];
    if ( file_exists( $template_file ) ) {
        include $template_file;
        exit;
    }
}

// ── Default page layout (for all other pages) ─────────────────────────────

get_header();
?>

<main id="main-content" class="main-content">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <!-- Page Hero -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h1><?php the_title(); ?></h1>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'cabana-real-estate' ); ?></a>
        <span>/</span>
        <span><?php the_title(); ?></span>
    </div>

    <div class="container" style="padding: 3rem 0;">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="entry-content">
                <?php
                the_content();
                wp_link_pages( array(
                    'before' => '<div class="page-links">' . __( 'Pages:', 'cabana-real-estate' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </article>
    </div>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>

