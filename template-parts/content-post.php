<?php
/**
 * Post Content Template Part
 *
 * @package Cabana_Real_Estate
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="post-header">
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="post-meta">
            <span class="post-author">
                <i class="fas fa-user"></i>
                <?php _e('By', 'cabana-real-estate'); ?> <?php the_author_posts_link(); ?>
            </span>
            <span class="post-date">
                <i class="fas fa-calendar"></i>
                <?php echo esc_html(get_the_date()); ?>
            </span>
            <?php
            $categories = get_the_category();
            if ($categories) {
                echo '<span class="post-category"><i class="fas fa-folder"></i>';
                foreach ($categories as $category) {
                    echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a> ';
                }
                echo '</span>';
            }
            ?>
        </div>
    </header>

    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <?php the_post_thumbnail('large'); ?>
        </div>
    <?php endif; ?>

    <div class="post-content">
        <div class="entry-content">
            <?php
            the_excerpt();
            ?>
        </div>
        <a href="<?php the_permalink(); ?>" class="btn btn-primary">
            <?php _e('Read More', 'cabana-real-estate'); ?>
        </a>
    </div>
</article>

