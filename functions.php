<?php
/**
 * Cabana Real Estate Theme - Functions
 *
 * @package Cabana_Real_Estate
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('CABANA_THEME_VERSION', '1.0.0');
define('CABANA_THEME_DIR', get_template_directory());
define('CABANA_THEME_URI', get_template_directory_uri());

/**
 * Setup theme support
 */
function cabana_theme_setup() {
    // Text domain for translations
    load_theme_textdomain('cabana-real-estate', CABANA_THEME_DIR . '/languages');

    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));

    // Register menus
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'cabana-real-estate'),
        'footer-menu' => __('Footer Menu', 'cabana-real-estate'),
    ));

    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height' => 40,
        'width' => 40,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Set featured image sizes
    set_post_thumbnail_size(400, 300, true);
    add_image_size('property-gallery', 1200, 800, true);
    add_image_size('property-featured', 600, 400, true);
    add_image_size('property-thumbnail', 150, 150, true);
}
add_action('after_setup_theme', 'cabana_theme_setup');

/**
 * Enqueue theme scripts and styles
 */
function cabana_enqueue_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('cabana-theme-style', CABANA_THEME_URI . '/style.css', array(), CABANA_THEME_VERSION);

    // Enqueue FontAwesome for icons (via CDN)
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

    // Enqueue main JavaScript
    wp_enqueue_script('cabana-theme-script', CABANA_THEME_URI . '/js/main.js', array('jquery'), CABANA_THEME_VERSION, true);

    // Localize script for AJAX
    wp_localize_script('cabana-theme-script', 'cabanaMeta', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('cabana-nonce')
    ));

    // Dequeue unnecessary styles for performance
    wp_dequeue_style('wp-emoji-styles');
}
add_action('wp_enqueue_scripts', 'cabana_enqueue_scripts');

/**
 * Register Custom Post Type: Properties
 */
function cabana_register_post_types() {
    $labels = array(
        'name' => _x('Properties', 'Post Type General Name', 'cabana-real-estate'),
        'singular_name' => _x('Property', 'Post Type Singular Name', 'cabana-real-estate'),
        'menu_name' => __('Properties', 'cabana-real-estate'),
        'name_admin_bar' => __('Property', 'cabana-real-estate'),
        'archives' => __('Property Archives', 'cabana-real-estate'),
        'attributes' => __('Property Attributes', 'cabana-real-estate'),
        'parent_item_colon' => __('Parent Property:', 'cabana-real-estate'),
        'all_items' => __('All Properties', 'cabana-real-estate'),
        'add_new_item' => __('Add New Property', 'cabana-real-estate'),
        'add_new' => __('Add New', 'cabana-real-estate'),
        'new_item' => __('New Property', 'cabana-real-estate'),
        'edit_item' => __('Edit Property', 'cabana-real-estate'),
        'update_item' => __('Update Property', 'cabana-real-estate'),
        'view_item' => __('View Property', 'cabana-real-estate'),
        'view_items' => __('View Properties', 'cabana-real-estate'),
        'search_items' => __('Search Property', 'cabana-real-estate'),
        'not_found' => __('Not found', 'cabana-real-estate'),
        'not_found_in_trash' => __('Not found in Trash', 'cabana-real-estate'),
        'featured_image' => __('Featured Image', 'cabana-real-estate'),
        'set_featured_image' => __('Set featured image', 'cabana-real-estate'),
        'remove_featured_image' => __('Remove featured image', 'cabana-real-estate'),
        'use_featured_image' => __('Use as featured image', 'cabana-real-estate'),
        'insert_into_item' => __('Insert into property', 'cabana-real-estate'),
        'uploaded_to_this_item' => __('Uploaded to this property', 'cabana-real-estate'),
        'items_list' => __('Properties list', 'cabana-real-estate'),
        'items_list_navigation' => __('Properties list navigation', 'cabana-real-estate'),
        'filter_items_list' => __('Filter properties list', 'cabana-real-estate'),
    );

    $args = array(
        'label' => __('Properties', 'cabana-real-estate'),
        'description' => __('Real Estate Properties', 'cabana-real-estate'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'author', 'custom-fields', 'revisions'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-building',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => 'properties',
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'property', 'with_front' => false),
    );

    register_post_type('properties', $args);
}
add_action('init', 'cabana_register_post_types');

/**
 * Register Custom Taxonomy: Developer
 */
function cabana_register_taxonomies() {
    $labels = array(
        'name' => _x('Developers', 'Taxonomy General Name', 'cabana-real-estate'),
        'singular_name' => _x('Developer', 'Taxonomy Singular Name', 'cabana-real-estate'),
        'menu_name' => __('Developers', 'cabana-real-estate'),
        'all_items' => __('All Developers', 'cabana-real-estate'),
        'parent_item' => __('Parent Developer', 'cabana-real-estate'),
        'parent_item_colon' => __('Parent Developer:', 'cabana-real-estate'),
        'new_item_name' => __('New Developer', 'cabana-real-estate'),
        'add_new_item' => __('Add New Developer', 'cabana-real-estate'),
        'edit_item' => __('Edit Developer', 'cabana-real-estate'),
        'update_item' => __('Update Developer', 'cabana-real-estate'),
        'view_item' => __('View Developer', 'cabana-real-estate'),
        'separate_items_with_commas' => __('Separate developers with commas', 'cabana-real-estate'),
        'add_or_remove_items' => __('Add or remove developers', 'cabana-real-estate'),
        'choose_from_most_used' => __('Choose from the most used developers', 'cabana-real-estate'),
        'popular_items' => __('Popular Developers', 'cabana-real-estate'),
        'search_items' => __('Search Developers', 'cabana-real-estate'),
        'not_found' => __('Not Found', 'cabana-real-estate'),
        'items_list' => __('Developers list', 'cabana-real-estate'),
        'items_list_navigation' => __('Developers list navigation', 'cabana-real-estate'),
    );

    $args = array(
        'labels' => $labels,
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => false,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'developer', 'with_front' => false, 'hierarchical' => false),
    );

    register_taxonomy('developer', array('properties'), $args);
}
add_action('init', 'cabana_register_taxonomies');

/**
 * Get property featured image with fallback
 */
function cabana_get_property_image($property_id = null, $size = 'property-featured') {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    if (has_post_thumbnail($property_id)) {
        return get_the_post_thumbnail($property_id, $size);
    }

    // Fallback to placeholder
    $placeholder = '<img src="' . CABANA_THEME_URI . '/images/placeholder.jpg" alt="' . __('Property Image', 'cabana-real-estate') . '" />';
    return $placeholder;
}

/**
 * Get property gallery images (excludes the featured image).
 * Used for the gallery grid section.
 */
function cabana_get_property_gallery($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    $gallery_ids = get_post_meta($property_id, '_property_gallery', true);
    if ($gallery_ids && is_array($gallery_ids)) {
        return array_values(array_unique(array_map('intval', $gallery_ids)));
    }

    return array();
}

/**
 * Get all images for the property slider (featured image first, then gallery).
 * Used for the top slider on single.php.
 */
function cabana_get_property_slider_images($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    $images = array();

    if (has_post_thumbnail($property_id)) {
        $images[] = get_post_thumbnail_id($property_id);
    }

    $gallery_ids = cabana_get_property_gallery($property_id);
    foreach ($gallery_ids as $id) {
        if (!in_array($id, $images)) {
            $images[] = $id;
        }
    }

    return $images;
}

/**
 * Get property price
 */
function cabana_get_property_price($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    $price = get_post_meta($property_id, '_property_price', true);
    if ($price) {
        $num = floatval($price);
        if ($num >= 1000000) {
            $formatted = rtrim(rtrim(number_format($num / 1000000, 2), '0'), '.') . 'M';
        } elseif ($num >= 1000) {
            $formatted = rtrim(rtrim(number_format($num / 1000, 2), '0'), '.') . 'K';
        } else {
            $formatted = number_format($num);
        }
        return 'Starting at AED ' . $formatted;
    }

    return __('Call for Price', 'cabana-real-estate');
}

/**
 * Get property location
 */
function cabana_get_property_location($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    return get_post_meta($property_id, '_property_location', true);
}

/**
 * Get property type
 */
function cabana_get_property_type($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    return get_post_meta($property_id, '_property_type', true);
}

/**
 * Get property bedrooms
 */
function cabana_get_property_bedrooms($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    $bedrooms = get_post_meta($property_id, '_property_bedrooms', true);
    if ($bedrooms !== '' && $bedrooms !== false) {
        return $bedrooms . ' Bedrooms';
    }
    return '';
}

/**
 * Get property area/sqft
 */
function cabana_get_property_area($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    return get_post_meta($property_id, '_property_area', true);
}

/**
 * Get property developer
 */
function cabana_get_property_developer($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }

    $terms = get_the_terms($property_id, 'developer');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0];
    }

    return false;
}

/**
 * Get featured properties ordered by their front-page position (1, then 2).
 * Returns a WP_Query with up to $limit results.
 */
function cabana_get_featured_properties($limit = 2) {
    $args = array(
        'post_type'      => 'properties',
        'posts_per_page' => $limit,
        'meta_query'     => array(
            'relation' => 'AND',
            array(
                'key'     => '_property_featured',
                'value'   => 1,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ),
            array(
                'key'     => '_property_featured_order',
                'compare' => 'EXISTS',
            ),
        ),
        'meta_key'  => '_property_featured_order',
        'orderby'   => 'meta_value_num',
        'order'     => 'ASC',
    );

    $query = new WP_Query($args);

    // Fallback: if fewer than $limit have a position set, pad with other featured properties
    if ($query->post_count < $limit) {
        $found_ids = wp_list_pluck($query->posts, 'ID');
        $fallback_args = array(
            'post_type'      => 'properties',
            'posts_per_page' => $limit - $query->post_count,
            'meta_key'       => '_property_featured',
            'meta_value'     => 1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'post__not_in'   => !empty($found_ids) ? $found_ids : array(0),
        );
        $fallback = new WP_Query($fallback_args);
        if ($fallback->have_posts()) {
            $query->posts      = array_merge($query->posts, $fallback->posts);
            $query->post_count = count($query->posts);
            $query->found_posts = $query->post_count;
        }
    }

    return $query;
}

/**
 * Display logo or site title
 */
function cabana_display_logo() {
    if (has_custom_logo()) {
        the_custom_logo();
    }
}

/**
 * Get navigation menu items
 */
function cabana_get_menu_items($location) {
    $items = wp_get_nav_menu_items($location);
    return $items ? $items : array();
}

/**
 * Add theme option page (optional - for future use with theme customizer)
 */
function cabana_customize_register($wp_customize) {
    // Add theme options here if needed
}
add_action('customize_register', 'cabana_customize_register');

/**
 * Add custom meta boxes for properties
 */
function cabana_add_property_metaboxes() {
    add_meta_box(
        'property_details',
        __('Property Details', 'cabana-real-estate'),
        'cabana_property_details_callback',
        'properties',
        'normal',
        'high'
    );

    add_meta_box(
        'property_gallery',
        __('Property Gallery', 'cabana-real-estate'),
        'cabana_property_gallery_callback',
        'properties',
        'normal',
        'high'
    );

    add_meta_box(
        'property_settings',
        __('Property Settings', 'cabana-real-estate'),
        'cabana_property_settings_callback',
        'properties',
        'side',
        'default'
    );

    add_meta_box(
        'property_developer',
        __('Developer', 'cabana-real-estate'),
        'cabana_property_developer_callback',
        'properties',
        'side',
        'default'
    );

    add_meta_box(
        'property_qr_code',
        __('Permit QR Code', 'cabana-real-estate'),
        'cabana_property_qr_code_callback',
        'properties',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'cabana_add_property_metaboxes');

/**
 * Property details meta box callback
 */
function cabana_property_details_callback($post) {
    wp_nonce_field('cabana_property_details_nonce', 'cabana_property_details_nonce');

    $price = get_post_meta($post->ID, '_property_price', true);
    $location = get_post_meta($post->ID, '_property_location', true);
    $type = get_post_meta($post->ID, '_property_type', true);
    $bedrooms = get_post_meta($post->ID, '_property_bedrooms', true);
    $area = get_post_meta($post->ID, '_property_area', true);

    ?>
    <div class="cabana-meta-box">
        <p>
            <label for="_property_price"><?php _e('Starting Price (AED)', 'cabana-real-estate'); ?></label>
            <input type="number" id="_property_price" name="_property_price" value="<?php echo esc_attr($price); ?>" step="0.01" />
        </p>
        <p>
            <label for="_property_location"><?php _e('Location', 'cabana-real-estate'); ?></label>
            <input type="text" id="_property_location" name="_property_location" value="<?php echo esc_attr($location); ?>" />
        </p>
        <p>
            <label for="_property_type"><?php _e('Property Type', 'cabana-real-estate'); ?></label>
            <select id="_property_type" name="_property_type">
                <option value=""><?php _e('Select Type', 'cabana-real-estate'); ?></option>
                <option value="apartment" <?php selected($type, 'apartment'); ?>><?php _e('Apartment', 'cabana-real-estate'); ?></option>
                <option value="villa" <?php selected($type, 'villa'); ?>><?php _e('Villa', 'cabana-real-estate'); ?></option>
                <option value="townhouse" <?php selected($type, 'townhouse'); ?>><?php _e('Townhouse', 'cabana-real-estate'); ?></option>
                <option value="penthouse" <?php selected($type, 'penthouse'); ?>><?php _e('Penthouse', 'cabana-real-estate'); ?></option>
                <option value="studio" <?php selected($type, 'studio'); ?>><?php _e('Studio', 'cabana-real-estate'); ?></option>
                <option value="land" <?php selected($type, 'land'); ?>><?php _e('Land', 'cabana-real-estate'); ?></option>
            </select>
        </p>
        <p>
            <label for="_property_bedrooms"><?php _e('Bedrooms', 'cabana-real-estate'); ?></label>
            <input type="text" id="_property_bedrooms" name="_property_bedrooms" value="<?php echo esc_attr($bedrooms); ?>" placeholder="e.g. 1-4 or 3" />
        </p>
        <p>
            <label for="_property_area"><?php _e('Area (Sq. Ft.)', 'cabana-real-estate'); ?></label>
            <input type="number" id="_property_area" name="_property_area" value="<?php echo esc_attr($area); ?>" step="0.01" min="0" />
        </p>
    </div>
    <?php
}

/**
 * Property gallery meta box callback
 */
function cabana_property_gallery_callback($post) {
    wp_nonce_field('cabana_property_gallery_nonce', 'cabana_property_gallery_nonce');

    $gallery_ids = get_post_meta($post->ID, '_property_gallery', true);
    $gallery_ids = $gallery_ids ? $gallery_ids : array();

    ?>
    <div class="cabana-gallery-box">
        <p>
            <button class="button button-primary" id="cabana-add-gallery-images"><?php _e('Add Gallery Images', 'cabana-real-estate'); ?></button>
        </p>
        <div id="cabana-gallery-preview">
            <?php
            if (!empty($gallery_ids)) {
                foreach ($gallery_ids as $image_id) {
                    $thumb_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                    echo '<div class="gallery-thumb-wrap" style="display:inline-block;position:relative;margin:5px;">'
                        . '<img src="' . esc_url($thumb_url) . '" style="max-width:80px;height:80px;object-fit:cover;display:block;" class="gallery-thumb" data-id="' . esc_attr($image_id) . '">'
                        . '<span class="gallery-thumb-remove" data-id="' . esc_attr($image_id) . '" style="position:absolute;top:0;right:0;background:#cc0000;color:#fff;cursor:pointer;font-size:12px;line-height:16px;padding:0 4px;">&times;</span>'
                        . '</div>';
                }
            }
            ?>
        </div>
        <input type="hidden" id="_property_gallery" name="_property_gallery" value="<?php echo esc_attr(implode(',', $gallery_ids)); ?>" />
    </div>
    <?php
}

/**
 * Property settings meta box callback
 */
function cabana_property_settings_callback($post) {
    wp_nonce_field('cabana_property_settings_nonce', 'cabana_property_settings_nonce');

    $featured = get_post_meta($post->ID, '_property_featured', true);
    $featured_order = get_post_meta($post->ID, '_property_featured_order', true);

    ?>
    <div class="cabana-settings-box">
        <p>
            <label>
                <input type="checkbox" name="_property_featured" value="1" id="cabana_featured_checkbox" <?php checked($featured, 1); ?> />
                <?php _e('Show on Front Page', 'cabana-real-estate'); ?>
            </label>
        </p>
        <p id="cabana_featured_order_row" style="<?php echo $featured ? '' : 'display:none;'; ?>margin-top:8px;">
            <label for="_property_featured_order" style="display:block;margin-bottom:4px;font-weight:600;">
                <?php _e('Front Page Position (1 or 2)', 'cabana-real-estate'); ?>
            </label>
            <select name="_property_featured_order" id="_property_featured_order" style="width:100%;">
                <option value=""><?php _e('— Select Position —', 'cabana-real-estate'); ?></option>
                <option value="1" <?php selected($featured_order, '1'); ?>><?php _e('Position 1 (Left)', 'cabana-real-estate'); ?></option>
                <option value="2" <?php selected($featured_order, '2'); ?>><?php _e('Position 2 (Right)', 'cabana-real-estate'); ?></option>
            </select>
            <span style="display:block;margin-top:4px;font-size:11px;color:#888;">
                <?php _e('Only 2 properties will show. If multiple share the same position, the most recent wins.', 'cabana-real-estate'); ?>
            </span>
        </p>
    </div>
    <script>
    (function(){
        var cb = document.getElementById('cabana_featured_checkbox');
        var row = document.getElementById('cabana_featured_order_row');
        if (cb && row) {
            cb.addEventListener('change', function() {
                row.style.display = this.checked ? '' : 'none';
            });
        }
    })();
    </script>
    <?php
}

/**
 * Property developer meta box callback
 */
function cabana_property_developer_callback($post) {
    wp_nonce_field('cabana_property_developer_nonce', 'cabana_property_developer_nonce');

    $terms = get_terms(array(
        'taxonomy'   => 'developer',
        'hide_empty' => false,
    ));

    $current_terms = wp_get_post_terms($post->ID, 'developer', array('fields' => 'ids'));
    $current_id    = !empty($current_terms) ? $current_terms[0] : '';
    ?>
    <select name="cabana_developer_term" id="cabana_developer_term" style="width:100%;">
        <option value=""><?php _e('— Select Developer —', 'cabana-real-estate'); ?></option>
        <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
            <?php foreach ($terms as $term) : ?>
                <option value="<?php echo esc_attr($term->term_id); ?>" <?php selected($current_id, $term->term_id); ?>>
                    <?php echo esc_html($term->name); ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
    <p style="margin-top:8px;">
        <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=developer&post_type=properties')); ?>" target="_blank">
            <?php _e('+ Add New Developer', 'cabana-real-estate'); ?>
        </a>
    </p>
    <?php
}

/**
 * Property QR Code meta box callback
 */
function cabana_property_qr_code_callback($post) {
    wp_nonce_field('cabana_property_qr_code_nonce', 'cabana_property_qr_code_nonce');

    $qr_id  = get_post_meta($post->ID, '_property_qr_code', true);
    $qr_url = $qr_id ? wp_get_attachment_image_url($qr_id, 'full') : '';
    ?>
    <div class="cabana-qr-box">
        <div id="cabana-qr-preview" style="margin-bottom:8px;">
            <?php if ($qr_url) : ?>
                <img src="<?php echo esc_url($qr_url); ?>" style="max-width:80px;height:80px;object-fit:contain;display:block;" id="cabana-qr-img">
            <?php else : ?>
                <img src="" style="max-width:80px;height:80px;object-fit:contain;display:<?php echo $qr_url ? 'block' : 'none'; ?>;" id="cabana-qr-img">
            <?php endif; ?>
        </div>
        <input type="hidden" id="_property_qr_code" name="_property_qr_code" value="<?php echo esc_attr($qr_id); ?>">
        <button type="button" class="button" id="cabana-upload-qr"><?php _e('Upload / Change Permit QR Code', 'cabana-real-estate'); ?></button>
        <?php if ($qr_id) : ?>
            <button type="button" class="button" id="cabana-remove-qr" style="margin-top:4px;"><?php _e('Remove Permit QR Code', 'cabana-real-estate'); ?></button>
        <?php else : ?>
            <button type="button" class="button" id="cabana-remove-qr" style="margin-top:4px;display:none;"><?php _e('Remove Permit QR Code', 'cabana-real-estate'); ?></button>
        <?php endif; ?>
    </div>
    <script>
    (function($){
        var frame;
        $('#cabana-upload-qr').on('click', function(e){
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({ title: '<?php esc_js(_e('Select QR Code Image', 'cabana-real-estate')); ?>', button: { text: '<?php esc_js(_e('Use this image', 'cabana-real-estate')); ?>' }, multiple: false });
            frame.on('select', function(){
                var attachment = frame.state().get('selection').first().toJSON();
                $('#_property_qr_code').val(attachment.id);
                $('#cabana-qr-img').attr('src', attachment.url).show();
                $('#cabana-remove-qr').show();
            });
            frame.open();
        });
        $('#cabana-remove-qr').on('click', function(e){
            e.preventDefault();
            $('#_property_qr_code').val('');
            $('#cabana-qr-img').attr('src','').hide();
            $(this).hide();
        });
    })(jQuery);
    </script>
    <?php
}

/**
 * Save property meta data
 */
function cabana_save_property_meta($post_id) {
    // Prevent autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save property details
    if (isset($_POST['cabana_property_details_nonce']) && wp_verify_nonce($_POST['cabana_property_details_nonce'], 'cabana_property_details_nonce')) {
        $meta_fields = array('_property_price', '_property_location', '_property_type', '_property_bedrooms', '_property_area');
        foreach ($meta_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }

    // Save gallery (own nonce)
    if (isset($_POST['cabana_property_gallery_nonce']) && wp_verify_nonce($_POST['cabana_property_gallery_nonce'], 'cabana_property_gallery_nonce')) {
        if (isset($_POST['_property_gallery']) && $_POST['_property_gallery'] !== '') {
            $gallery_ids = array_values(array_unique(array_map('intval', array_filter(explode(',', $_POST['_property_gallery'])))));
            update_post_meta($post_id, '_property_gallery', $gallery_ids);
        } else {
            // Empty string means all images were removed
            update_post_meta($post_id, '_property_gallery', array());
        }
    }

    // Save settings
    if (isset($_POST['cabana_property_settings_nonce']) && wp_verify_nonce($_POST['cabana_property_settings_nonce'], 'cabana_property_settings_nonce')) {
        $featured = isset($_POST['_property_featured']) ? 1 : 0;
        update_post_meta($post_id, '_property_featured', $featured);

        $order = isset($_POST['_property_featured_order']) ? absint($_POST['_property_featured_order']) : '';
        // Only store 1 or 2; clear if unchecked or out of range
        if ($featured && in_array($order, array(1, 2))) {
            update_post_meta($post_id, '_property_featured_order', $order);
        } else {
            delete_post_meta($post_id, '_property_featured_order');
        }
    }

    // Save developer taxonomy
    if (isset($_POST['cabana_property_developer_nonce']) && wp_verify_nonce($_POST['cabana_property_developer_nonce'], 'cabana_property_developer_nonce')) {
        $term_id = isset($_POST['cabana_developer_term']) ? absint($_POST['cabana_developer_term']) : 0;
        if ($term_id) {
            wp_set_post_terms($post_id, array($term_id), 'developer');
        } else {
            wp_set_post_terms($post_id, array(), 'developer');
        }
    }

    // Save QR code
    if (isset($_POST['cabana_property_qr_code_nonce']) && wp_verify_nonce($_POST['cabana_property_qr_code_nonce'], 'cabana_property_qr_code_nonce')) {
        $qr_id = isset($_POST['_property_qr_code']) ? absint($_POST['_property_qr_code']) : 0;
        if ($qr_id) {
            update_post_meta($post_id, '_property_qr_code', $qr_id);
        } else {
            delete_post_meta($post_id, '_property_qr_code');
        }
    }
}
add_action('save_post_properties', 'cabana_save_property_meta');

/**
 * Enqueue admin scripts
 */
function cabana_enqueue_admin_scripts($hook) {
    global $post_type;

    if ($post_type === 'properties' && in_array($hook, array('post.php', 'post-new.php'))) {
        wp_enqueue_media();
        wp_enqueue_script('cabana-admin', CABANA_THEME_URI . '/js/admin.js', array('jquery'), CABANA_THEME_VERSION, true);
    }
}
add_action('admin_enqueue_scripts', 'cabana_enqueue_admin_scripts');

/**
 * Remove unnecessary admin elements for better dashboard
 */
function cabana_remove_dashboard_widgets() {
    remove_meta_box('dashboard_incoming_links', 'dashboard', 'normal');
    remove_meta_box('dashboard_plugins', 'dashboard', 'normal');
    remove_meta_box('dashboard_primary', 'dashboard', 'side');
    remove_meta_box('dashboard_secondary', 'dashboard', 'side');
}
add_action('wp_dashboard_setup', 'cabana_remove_dashboard_widgets');

/**
 * Flush rewrite rules on theme activation
 */
function cabana_theme_activation() {
    cabana_register_post_types();
    cabana_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'cabana_theme_activation');

/**
 * Log function for debugging (remove in production)
 */
if (!function_exists('cabana_log')) {
    function cabana_log($message) {
        if (WP_DEBUG === true) {
            if (is_array($message) || is_object($message)) {
                error_log(print_r($message, true));
            } else {
                error_log($message);
            }
        }
    }
}

/**
 * Default Menu Fallback
 */
function cabana_default_menu() {
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Home', 'cabana-real-estate') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/properties')) . '">' . __('Properties', 'cabana-real-estate') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about')) . '">' . __('About', 'cabana-real-estate') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact')) . '">' . __('Contact', 'cabana-real-estate') . '</a></li>';
}

/**
 * AJAX Handler for Contact Form
 */
function cabana_send_contact_email() {
    // Verify nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'cabana-nonce')) {
        wp_send_json_error('Invalid security token');
    }

    // Sanitize inputs
    $name = sanitize_text_field($_POST['contact_name'] ?? '');
    $email = sanitize_email($_POST['contact_email'] ?? '');
    $phone = sanitize_text_field($_POST['contact_phone'] ?? '');
    $subject = sanitize_text_field($_POST['contact_subject'] ?? '');
    $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

    // Validate required fields
    if (!$name || !$email || !$subject || !$message) {
        wp_send_json_error('Please fill in all required fields');
    }

    // Email to admin
    $admin_email = get_option('admin_email');
    $email_subject = 'New Contact Form Submission: ' . $subject;
    $email_body = sprintf(
        __('You have received a new message from %s (%s).%sPhone: %s%sMessage:%s%s', 'cabana-real-estate'),
        $name,
        $email,
        PHP_EOL . PHP_EOL,
        $phone,
        PHP_EOL . PHP_EOL,
        PHP_EOL,
        $message
    );

    $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: ' . $email);
    wp_mail($admin_email, $email_subject, $email_body, $headers);

    // Send confirmation email to user
    $user_email_subject = __('We received your message', 'cabana-real-estate');
    $user_email_body = sprintf(
        __('Dear %s,%s%sThank you for contacting Cabana Real Estate. We have received your message and will get back to you as soon as possible.%s%sBest regards,%sCabana Real Estate Team', 'cabana-real-estate'),
        $name,
        PHP_EOL . PHP_EOL,
        PHP_EOL,
        PHP_EOL . PHP_EOL,
        PHP_EOL
    );

    wp_mail($email, $user_email_subject, $user_email_body, $headers);

    wp_send_json_success('Message sent successfully');
}
add_action('wp_ajax_send_contact_email', 'cabana_send_contact_email');
add_action('wp_ajax_nopriv_send_contact_email', 'cabana_send_contact_email');

/**
 * AJAX Handler for Property Inquiry
 */
function cabana_send_property_inquiry() {
    // Verify nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'cabana-nonce')) {
        wp_send_json_error('Invalid security token');
    }

    // Sanitize inputs
    $name = sanitize_text_field($_POST['inquiry_name'] ?? '');
    $email = sanitize_email($_POST['inquiry_email'] ?? '');
    $phone = sanitize_text_field($_POST['inquiry_phone'] ?? '');
    $message = sanitize_textarea_field($_POST['inquiry_message'] ?? '');
    $property_id = absint($_POST['property_id'] ?? 0);
    $property_title = sanitize_text_field($_POST['property_title'] ?? '');

    // Validate required fields
    if (!$name || !$email || !$phone) {
        wp_send_json_error('Please fill in all required fields');
    }

    // Email to admin
    $admin_email = get_option('admin_email');
    $email_subject = sprintf(__('New Property Inquiry: %s', 'cabana-real-estate'), $property_title);
    $email_body = sprintf(
        __('Property: %s%sClient Name: %s%sEmail: %s%sPhone: %s%sMessage:%s%s', 'cabana-real-estate'),
        $property_title,
        PHP_EOL,
        $name,
        PHP_EOL,
        $email,
        PHP_EOL,
        $phone,
        PHP_EOL,
        PHP_EOL,
        $message
    );

    $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: ' . $email);
    wp_mail($admin_email, $email_subject, $email_body, $headers);

    // Send confirmation email to user
    $user_email_subject = sprintf(__('Thank you for your interest in %s', 'cabana-real-estate'), $property_title);
    $user_email_body = sprintf(
        __('Dear %s,%s%sThank you for your interest in %s. Our team will contact you shortly with more details.%s%sBest regards,%sCabana Real Estate Team', 'cabana-real-estate'),
        $name,
        PHP_EOL . PHP_EOL,
        PHP_EOL,
        $property_title,
        PHP_EOL . PHP_EOL,
        PHP_EOL
    );

    wp_mail($email, $user_email_subject, $user_email_body, $headers);

    wp_send_json_success('Inquiry sent successfully');
}
add_action('wp_ajax_send_property_inquiry', 'cabana_send_property_inquiry');
add_action('wp_ajax_nopriv_send_property_inquiry', 'cabana_send_property_inquiry');

// Ensure proper rewrite rules
if (!get_option('cabana_rewrite_rules_set')) {
    cabana_register_post_types();
    cabana_register_taxonomies();
    flush_rewrite_rules();
    update_option('cabana_rewrite_rules_set', true);
}

/* ==========================================================================
   SEO META TAGS
   Outputs <title>, meta description, Open Graph, and Twitter Card tags
   for every page type.  Hooked into wp_head (priority 1) so it fires
   before the theme's own wp_head() call outputs anything.
   ========================================================================== */

/**
 * Build and return the SEO data array for the current page.
 *
 * @return array {
 *   string $title        Page title (≤ 60 chars)
 *   string $description  Meta description (≤ 160 chars)
 *   string $og_type      Open Graph type
 *   string $og_url       Canonical URL
 *   string $og_image     Absolute URL of representative image
 * }
 */
function cabana_get_seo_data() {
    $site_name    = 'Cabana Real Estate';
    $default_img  = get_template_directory_uri() . '/images/og-default.jpg';
    $home_url     = home_url('/');

    /* ---------- Single Property ---------- */
    if (is_singular('properties')) {
        $id        = get_the_ID();
        $raw_title = get_the_title($id);
        $location  = get_post_meta($id, '_property_location', true);
        $prop_type = get_post_meta($id, '_property_type', true);
        $price_raw = get_post_meta($id, '_property_price', true);
        $dev_term  = cabana_get_property_developer($id);
        $dev_name  = ($dev_term && !is_wp_error($dev_term)) ? $dev_term->name : '';

        // Format price
        $price_str = '';
        if ($price_raw) {
            $num = floatval($price_raw);
            if ($num >= 1000000) {
                $price_str = 'AED ' . rtrim(rtrim(number_format($num / 1000000, 2), '0'), '.') . 'M';
            } elseif ($num >= 1000) {
                $price_str = 'AED ' . rtrim(rtrim(number_format($num / 1000, 2), '0'), '.') . 'K';
            } else {
                $price_str = 'AED ' . number_format($num);
            }
        }

        // Build title: "Property Name in Location | Cabana Real Estate" (≤60)
        $type_label = $prop_type ? ucfirst($prop_type) : 'Property';
        if ($location) {
            $title_candidate = $raw_title . ' in ' . $location . ' | ' . $site_name;
        } else {
            $title_candidate = $raw_title . ' | ' . $site_name;
        }
        if (mb_strlen($title_candidate) > 60) {
            // Shorter version
            $title_candidate = $type_label . ' in ' . ($location ?: 'Dubai') . ' | ' . $site_name;
        }
        if (mb_strlen($title_candidate) > 60) {
            $title_candidate = mb_substr($title_candidate, 0, 57) . '...';
        }

        // Build description (≤160)
        $desc_parts = array();
        $desc_parts[] = 'Discover ' . ($prop_type ? 'this ' . $prop_type : 'this property');
        if ($location) {
            $desc_parts[] = 'in ' . $location . ', Dubai';
        }
        if ($price_str) {
            $desc_parts[] = 'from ' . $price_str;
        }
        if ($dev_name) {
            $desc_parts[] = 'by ' . $dev_name;
        }
        $desc_parts[] = 'Expert guidance from Cabana Real Estate – RERA ID 28539.';
        $description  = implode(' ', $desc_parts);
        if (mb_strlen($description) > 160) {
            $description = mb_substr($description, 0, 157) . '...';
        }

        // OG image
        $og_image = has_post_thumbnail($id)
            ? get_the_post_thumbnail_url($id, 'large')
            : $default_img;

        return array(
            'title'       => $title_candidate,
            'description' => $description,
            'og_type'     => 'article',
            'og_url'      => get_permalink($id),
            'og_image'    => $og_image,
        );
    }

    /* ---------- Properties Archive / Properties Page ---------- */
    if (is_post_type_archive('properties') || is_page_template('page-templates/template-properties.php')) {
        return array(
            'title'       => 'Properties for Sale in Dubai | Cabana Real Estate',
            'description' => 'Browse our full collection of Dubai properties for sale. Apartments, villas, townhouses & off-plan investments. Find your perfect home with Cabana Real Estate.',
            'og_type'     => 'website',
            'og_url'      => get_post_type_archive_link('properties') ?: $home_url . 'properties/',
            'og_image'    => $default_img,
        );
    }

    /* ---------- Front Page / Home ---------- */
    if (is_front_page() || is_home()) {
        return array(
            'title'       => 'Dubai Real Estate | Cabana Real Estate',
            'description' => 'Cabana Real Estate – RERA-registered Dubai property advisors. Buy, sell & rent apartments, villas & off-plan properties across Dubai, UAE. ID: 28539.',
            'og_type'     => 'website',
            'og_url'      => $home_url,
            'og_image'    => $default_img,
        );
    }

    /* ---------- About Page ---------- */
    if (is_page_template('page-templates/template-about.php') || (is_page() && 'about' === get_post_field('post_name', get_the_ID()))) {
        return array(
            'title'       => 'About Us | Cabana Real Estate Dubai',
            'description' => 'Learn about Cabana Real Estate – a RERA-registered Dubai property advisory firm (ID: 28539) specialising in buying, selling & renting properties across UAE.',
            'og_type'     => 'website',
            'og_url'      => get_permalink(),
            'og_image'    => $default_img,
        );
    }

    /* ---------- Contact Page ---------- */
    if (is_page_template('page-templates/template-contact.php') || (is_page() && 'contact' === get_post_field('post_name', get_the_ID()))) {
        return array(
            'title'       => 'Contact Us | Cabana Real Estate Dubai',
            'description' => 'Get in touch with Cabana Real Estate. Visit us at Latifa Tower, Sheikh Zayed Road, Dubai, or send us a message. We\'re here to help you invest in Dubai property.',
            'og_type'     => 'website',
            'og_url'      => get_permalink(),
            'og_image'    => $default_img,
        );
    }

    /* ---------- Generic Page ---------- */
    if (is_page()) {
        $page_title = get_the_title();
        $title      = mb_strlen($page_title . ' | ' . $site_name) <= 60
            ? $page_title . ' | ' . $site_name
            : mb_substr($page_title, 0, 60 - mb_strlen(' | ' . $site_name)) . ' | ' . $site_name;

        $raw_desc = wp_strip_all_tags(get_the_excerpt() ?: get_post_field('post_content', get_the_ID()));
        $raw_desc = wp_trim_words($raw_desc, 30, '');
        $description = $raw_desc ?: 'Cabana Real Estate – your trusted Dubai property advisors. Explore properties for sale & rent across the UAE.';
        if (mb_strlen($description) > 160) {
            $description = mb_substr($description, 0, 157) . '...';
        }

        $og_image = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : $default_img;

        return array(
            'title'       => $title,
            'description' => $description,
            'og_type'     => 'website',
            'og_url'      => get_permalink(),
            'og_image'    => $og_image,
        );
    }

    /* ---------- Fallback ---------- */
    return array(
        'title'       => get_bloginfo('name') . ' | Dubai Real Estate',
        'description' => 'Cabana Real Estate – RERA-registered property advisors in Dubai, UAE. Find premium apartments, villas & off-plan investments.',
        'og_type'     => 'website',
        'og_url'      => $home_url,
        'og_image'    => $default_img,
    );
}

/**
 * Output all SEO <meta> tags into <head>.
 * Hooked at priority 1 so our tags appear before wp_head() dumps other scripts.
 */
function cabana_output_seo_meta() {
    // Skip if Yoast SEO, RankMath, or All-in-One SEO is active (they handle this themselves)
    if (
        defined('WPSEO_VERSION') ||
        class_exists('RankMath') ||
        class_exists('AIOSEO\Plugin\Common\Core\RuntimeEnvironment')
    ) {
        return;
    }

    $seo       = cabana_get_seo_data();
    $site_name = 'Cabana Real Estate';
    $title     = esc_attr($seo['title']);
    $desc      = esc_attr($seo['description']);
    $og_type   = esc_attr($seo['og_type']);
    $og_url    = esc_url($seo['og_url']);
    $og_image  = esc_url($seo['og_image']);

    // Remove the default <meta name="description"> added by WordPress / other hooks
    remove_action('wp_head', 'wp_generator');

    echo "\n<!-- Cabana SEO Meta Tags -->\n";

    // ── Title tag (wp_head handles this via add_theme_support('title-tag'),
    //    but we add a canonical <title> fallback for safety) ──
    // Note: WordPress already outputs <title> via wp_title / title-tag support,
    // so we use a filter to set it correctly instead of echoing a second tag.

    // ── Meta Description ──
    echo '<meta name="description" content="' . $desc . '">' . "\n";

    // ── Canonical URL ──
    echo '<link rel="canonical" href="' . $og_url . '">' . "\n";

    // ── Open Graph ──
    echo '<meta property="og:type"        content="' . $og_type   . '">' . "\n";
    echo '<meta property="og:title"       content="' . $title      . '">' . "\n";
    echo '<meta property="og:description" content="' . $desc       . '">' . "\n";
    echo '<meta property="og:url"         content="' . $og_url     . '">' . "\n";
    echo '<meta property="og:image"       content="' . $og_image   . '">' . "\n";
    echo '<meta property="og:site_name"   content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:locale"      content="en_US">' . "\n";

    // ── Twitter Card ──
    echo '<meta name="twitter:card"        content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title"       content="' . $title    . '">' . "\n";
    echo '<meta name="twitter:description" content="' . $desc     . '">' . "\n";
    echo '<meta name="twitter:image"       content="' . $og_image . '">' . "\n";

    echo "<!-- /Cabana SEO Meta Tags -->\n\n";
}
add_action('wp_head', 'cabana_output_seo_meta', 1);

/**
 * Filter the document <title> tag so it uses our SEO-optimised title.
 * This overrides the default "Site Title – Page Name" format.
 */
function cabana_filter_document_title($title_parts) {
    // Skip if a known SEO plugin is active
    if (
        defined('WPSEO_VERSION') ||
        class_exists('RankMath') ||
        class_exists('AIOSEO\Plugin\Common\Core\RuntimeEnvironment')
    ) {
        return $title_parts;
    }

    $seo = cabana_get_seo_data();

    // Replace the entire title with our optimised version
    $title_parts['title'] = $seo['title'];

    // Remove tagline / site parts so WordPress doesn't duplicate them
    unset($title_parts['tagline'], $title_parts['site']);

    return $title_parts;
}
add_filter('document_title_parts', 'cabana_filter_document_title', 10, 1);

/**
 * Redirect all 404 (page not found) requests to the homepage.
 */
function cabana_redirect_404_to_homepage() {
    if ( is_404() ) {
        wp_redirect( home_url( '/' ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'cabana_redirect_404_to_homepage' );



