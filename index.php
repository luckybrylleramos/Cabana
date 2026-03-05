<?php
/**
 * The main template file
 *
 * @package Cabana_Real_Estate
 */

// This file should only be accessed through WordPress
if (!function_exists('get_header')) {
    die(
        '<h1>WordPress Not Installed</h1>' .
        '<p>This theme requires WordPress to be properly installed and configured.</p>' .
        '<p>This file should not be accessed directly.</p>' .
        '<p>Please ensure:</p>' .
        '<ul>' .
        '<li>WordPress core files are in the parent directory</li>' .
        '<li>This theme is activated through the WordPress admin panel</li>' .
        '<li>You are accessing the site through the proper domain/URL</li>' .
        '</ul>'
    );
}

get_header();
?>

<main class="main-content">
    <!-- Page Hero -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <?php if (is_home() && !is_front_page()) : ?>
                <h1><?php single_post_title(); ?></h1>
            <?php elseif (is_archive()) : ?>
                <h1><?php the_archive_title(); ?></h1>
                <?php the_archive_description('<p>', '</p>'); ?>
            <?php elseif (is_search()) : ?>
                <h1><?php printf(__('Search Results for: %s', 'cabana-real-estate'), '<span>' . get_search_query() . '</span>'); ?></h1>
            <?php else : ?>
                <h1><?php _e('Latest News', 'cabana-real-estate'); ?></h1>
                <p><?php _e('Stay up to date with Cabana Real Estate', 'cabana-real-estate'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();

            if (is_page()) {
                get_template_part('template-parts/content', 'page');
            } else {
                get_template_part('template-parts/content', 'post');
            }

        endwhile;

        // Display pagination
        echo '<div class="pagination">';
        echo paginate_links();
        echo '</div>';
    else :
        get_template_part('template-parts/content', 'none');
    endif;
    ?>
</main>

<?php get_footer(); ?>

