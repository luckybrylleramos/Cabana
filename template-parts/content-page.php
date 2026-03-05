<?php
/**
 * Page Content Template Part
 *
 * @package Cabana_Real_Estate
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="page-header">
        <h1><?php the_title(); ?></h1>
    </header>

    <div class="page-content">
        <div class="entry-content">
            <?php
            the_content(
                sprintf(
                    wp_kses(
                        __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'cabana-real-estate'),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post(get_the_title())
                )
            );
            ?>
        </div>

        <footer class="page-meta">
            <?php
            $categories = get_the_category();
            if ($categories) {
                echo '<span class="page-category">';
                foreach ($categories as $category) {
                    echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a> ';
                }
                echo '</span>';
            }
            ?>
            <span class="page-date">
                <i class="fas fa-calendar"></i>
                <?php echo esc_html(get_the_date()); ?>
            </span>
        </footer>
    </div>
</article>

