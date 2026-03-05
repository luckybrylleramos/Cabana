# Cabana Real Estate Theme - Developer Documentation

## Table of Contents
1. [Theme Hooks & Filters](#theme-hooks--filters)
2. [Custom Functions](#custom-functions)
3. [Template Tags](#template-tags)
4. [Code Snippets](#code-snippets)
5. [AJAX Endpoints](#ajax-endpoints)
6. [Database Schema](#database-schema)
7. [Extending the Theme](#extending-the-theme)

---

## Theme Hooks & Filters

### Action Hooks

#### After Theme Setup
```php
do_action('after_setup_theme');
```
Fired in `cabana_theme_setup()` - Use to register custom functionality.

#### Script Enqueue
```php
do_action('wp_enqueue_scripts');
```
Use to add custom scripts/styles after the main theme files.

#### Admin Enqueue
```php
do_action('admin_enqueue_scripts');
```
Use to add admin-specific scripts/styles.

#### Add Meta Boxes
```php
do_action('add_meta_boxes');
```
Use to add custom meta boxes to property posts.

#### Save Property Meta
```php
do_action('save_post_properties');
```
Fired when a property is saved - Use to validate/process custom data.

### Filter Hooks

Extend theme functionality by adding filters to these locations:

```php
// Example: Add custom property type
add_filter('cabana_property_types', function($types) {
    $types['commercial'] = __('Commercial', 'cabana-real-estate');
    return $types;
});
```

---

## Custom Functions

### Property Data Functions

#### Get Property Price
```php
$price = cabana_get_property_price($property_id);
// Returns: "AED 500,000" or "Call for Price"
```

#### Get Property Location
```php
$location = cabana_get_property_location($property_id);
// Returns: "Downtown Dubai" or similar
```

#### Get Property Type
```php
$type = cabana_get_property_type($property_id);
// Returns: "apartment", "villa", "townhouse", etc.
```

#### Get Bedrooms
```php
$beds = cabana_get_property_bedrooms($property_id);
// Returns: 2, 3, 4, etc.
```

#### Get Property Area
```php
$area = cabana_get_property_area($property_id);
// Returns: 1200 (in Sq. Ft.)
```

#### Get Developer
```php
$developer = cabana_get_property_developer($property_id);
// Returns: WP_Term object
if ($developer) {
    echo $developer->name;
    echo get_term_link($developer, 'developer');
}
```

#### Get Property Gallery
```php
$gallery = cabana_get_property_gallery($property_id);
// Returns: Array of image IDs
foreach ($gallery as $image_id) {
    echo wp_get_attachment_image($image_id, 'property-featured');
}
```

#### Get Featured Properties
```php
$featured = cabana_get_featured_properties($limit = 3);
// Returns: WP_Query object
if ($featured->have_posts()) {
    while ($featured->have_posts()) {
        $featured->the_post();
        // Display property
    }
    wp_reset_postdata();
}
```

### Display Functions

#### Display Logo
```php
<?php cabana_display_logo(); ?>
```

#### Get Menu Items
```php
$items = cabana_get_menu_items('primary-menu');
// Returns: Array of menu items
```

---

## Template Tags

Use these in your templates to display theme elements:

### Display Featured Image
```php
<?php
if (has_post_thumbnail()) {
    the_post_thumbnail('property-featured');
}
?>
```

### Display Gallery Slider
```php
<?php
$gallery = cabana_get_property_gallery();
if (!empty($gallery)) {
    echo '<div class="gallery-slider">';
    echo '<div class="slider-container">';
    foreach ($gallery as $index => $image_id) {
        echo wp_get_attachment_image($image_id, 'property-gallery', false, array(
            'class' => 'slider-image ' . ($index === 0 ? 'active' : ''),
        ));
    }
    echo '</div>';
    echo '</div>';
}
?>
```

### Display Property Price
```php
<?php echo esc_html(cabana_get_property_price()); ?>
```

### Display Property Details
```php
<?php
$price = cabana_get_property_price();
$location = cabana_get_property_location();
$type = cabana_get_property_type();
$beds = cabana_get_property_bedrooms();
$area = cabana_get_property_area();
?>

<div class="property-details">
    <p><strong><?php _e('Price:', 'cabana-real-estate'); ?></strong> <?php echo esc_html($price); ?></p>
    <p><strong><?php _e('Location:', 'cabana-real-estate'); ?></strong> <?php echo esc_html($location); ?></p>
    <p><strong><?php _e('Type:', 'cabana-real-estate'); ?></strong> <?php echo esc_html(ucfirst($type)); ?></p>
    <p><strong><?php _e('Bedrooms:', 'cabana-real-estate'); ?></strong> <?php echo esc_html($beds ?? 'N/A'); ?></p>
    <p><strong><?php _e('Area:', 'cabana-real-estate'); ?></strong> <?php echo esc_html(number_format($area) . ' Sq. Ft.'); ?></p>
</div>
```

---

## Code Snippets

### Custom Property Query

```php
<?php
// Get properties by developer
$args = array(
    'post_type' => 'properties',
    'posts_per_page' => 12,
    'tax_query' => array(
        array(
            'taxonomy' => 'developer',
            'field' => 'slug',
            'terms' => 'emaar', // Developer slug
        ),
    ),
);

$query = new WP_Query($args);

if ($query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        // Display property
    }
    wp_reset_postdata();
}
?>
```

### Get Properties by Type

```php
<?php
// Get all villa properties
$args = array(
    'post_type' => 'properties',
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key' => '_property_type',
            'value' => 'villa',
        ),
    ),
);

$villas = new WP_Query($args);
?>
```

### Get Property by Price Range

```php
<?php
// Get properties between AED 500K and 2M
$args = array(
    'post_type' => 'properties',
    'meta_query' => array(
        array(
            'key' => '_property_price',
            'value' => array(500000, 2000000),
            'compare' => 'BETWEEN',
            'type' => 'NUMERIC',
        ),
    ),
);

$properties = new WP_Query($args);
?>
```

### Add Property Meta

```php
<?php
// In your custom code, add property meta
$property_id = get_the_ID();

update_post_meta($property_id, '_property_price', 1500000);
update_post_meta($property_id, '_property_location', 'Marina');
update_post_meta($property_id, '_property_type', 'apartment');
update_post_meta($property_id, '_property_bedrooms', 3);
update_post_meta($property_id, '_property_area', 1500);
update_post_meta($property_id, '_property_featured', 1);

// Add gallery images
$gallery_ids = array(123, 124, 125); // Attachment IDs
update_post_meta($property_id, '_property_gallery', $gallery_ids);
?>
```

### Create a Property Programmatically

```php
<?php
$property_data = array(
    'post_title' => 'Luxury Apartment in Marina',
    'post_content' => 'Beautiful 3-bedroom apartment with sea view...',
    'post_type' => 'properties',
    'post_status' => 'publish',
);

$property_id = wp_insert_post($property_data);

if ($property_id) {
    // Set featured image
    set_post_thumbnail($property_id, 123); // Attachment ID
    
    // Add meta data
    update_post_meta($property_id, '_property_price', 1500000);
    update_post_meta($property_id, '_property_location', 'Marina');
    update_post_meta($property_id, '_property_type', 'apartment');
    update_post_meta($property_id, '_property_bedrooms', 3);
    update_post_meta($property_id, '_property_area', 1500);
    
    // Assign developer
    wp_set_post_terms($property_id, array(5), 'developer'); // Term ID
}
?>
```

---

## AJAX Endpoints

### Contact Form Submission

**Endpoint**: `/wp-admin/admin-ajax.php`
**Action**: `send_contact_email`
**Method**: POST

**JavaScript**:
```javascript
jQuery.ajax({
    type: 'POST',
    url: cabanaMeta.ajaxurl,
    data: {
        action: 'send_contact_email',
        security: cabanaMeta.nonce,
        contact_name: 'John Doe',
        contact_email: 'john@example.com',
        contact_phone: '+971501234567',
        contact_subject: 'Property Inquiry',
        contact_message: 'I am interested in learning more...',
    },
    success: function(response) {
        console.log('Message sent!');
    },
    error: function(error) {
        console.log('Error sending message');
    }
});
```

### Property Inquiry Submission

**Endpoint**: `/wp-admin/admin-ajax.php`
**Action**: `send_property_inquiry`
**Method**: POST

**JavaScript**:
```javascript
jQuery.ajax({
    type: 'POST',
    url: cabanaMeta.ajaxurl,
    data: {
        action: 'send_property_inquiry',
        security: cabanaMeta.nonce,
        property_id: 123,
        property_title: 'Luxury Villa',
        inquiry_name: 'Jane Smith',
        inquiry_email: 'jane@example.com',
        inquiry_phone: '+971509876543',
        inquiry_message: 'Interested in scheduling a viewing',
    },
    success: function(response) {
        console.log('Inquiry sent!');
    },
    error: function(error) {
        console.log('Error sending inquiry');
    }
});
```

---

## Database Schema

### Post Meta Fields for Properties

```
Post Meta Key              | Type      | Example
--------------------------|-----------|------------------
_property_price            | string    | "1500000"
_property_location         | string    | "Downtown Dubai"
_property_type             | string    | "apartment"
_property_bedrooms         | string    | "3"
_property_area             | string    | "1500"
_property_gallery          | array     | [123, 124, 125]
_property_featured         | boolean   | 1 or 0
```

### Taxonomies

```
Taxonomy: developer
- Associated Post Type: properties
- Hierarchical: No
- RESTful: Yes
```

---

## Extending the Theme

### Adding a Custom Property Field

**Step 1**: Add field to meta box (functions.php)
```php
// In cabana_property_details_callback()
<p>
    <label for="_property_custom_field"><?php _e('Custom Field', 'cabana-real-estate'); ?></label>
    <input type="text" id="_property_custom_field" name="_property_custom_field" value="<?php echo esc_attr(get_post_meta($post->ID, '_property_custom_field', true)); ?>" />
</p>
```

**Step 2**: Save the field (functions.php)
```php
// In cabana_save_property_meta()
if (isset($_POST['_property_custom_field'])) {
    update_post_meta($post_id, '_property_custom_field', sanitize_text_field($_POST['_property_custom_field']));
}
```

**Step 3**: Create getter function (functions.php)
```php
function cabana_get_property_custom_field($property_id = null) {
    if (!$property_id) {
        $property_id = get_the_ID();
    }
    return get_post_meta($property_id, '_property_custom_field', true);
}
```

**Step 4**: Use in template
```php
<?php echo esc_html(cabana_get_property_custom_field()); ?>
```

### Adding a Custom Page Template

**Step 1**: Create template file (page-custom.php)
```php
<?php
/**
 * Template Name: Custom Page
 * @package Cabana_Real_Estate
 */
get_header();
?>

<main id="main-content" class="main-content">
    <!-- Your content -->
</main>

<?php get_footer(); ?>
```

**Step 2**: Use in WordPress
- Create page in admin
- Select "Custom Page" from template dropdown
- Publish

### Creating a Custom Widget

```php
<?php
class Cabana_Properties_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct('cabana_properties', 'Cabana Properties');
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        echo $args['before_title'] . 'Recent Properties' . $args['after_title'];

        $properties = new WP_Query(array(
            'post_type' => 'properties',
            'posts_per_page' => 5,
        ));

        if ($properties->have_posts()) {
            echo '<ul>';
            while ($properties->have_posts()) {
                $properties->the_post();
                echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        // Widget options form
    }

    public function update($new_instance, $old_instance) {
        return $new_instance;
    }
}

// Register widget
function cabana_register_widgets() {
    register_widget('Cabana_Properties_Widget');
}
add_action('widgets_init', 'cabana_register_widgets');
?>
```

---

## Performance Optimization Tips

### Optimize Images
```php
// Use appropriate image sizes
the_post_thumbnail('property-featured'); // 600x400
wp_get_attachment_image($id, 'property-gallery'); // 1200x800
```

### Use Caching
```php
// Cache expensive queries
$cache_key = 'featured_properties';
$featured = wp_cache_get($cache_key);

if (false === $featured) {
    $featured = cabana_get_featured_properties(3);
    wp_cache_set($cache_key, $featured, '', 3600); // Cache for 1 hour
}
```

### Lazy Load Images
```html
<img src="placeholder.jpg" data-src="real-image.jpg" alt="Property">
```

JavaScript will be handled by the main theme file.

---

## Troubleshooting

### Properties Not Showing
1. Check post type is registered: `Settings > Permalinks > Save`
2. Verify meta fields are saved
3. Check taxonomy is assigned

### Forms Not Working
1. Verify nonce is present
2. Check AJAX action name
3. Test with console errors
4. Verify email configuration

### Styles Not Loading
1. Clear browser cache
2. Check CSS file exists
3. Verify enqueue is correct
4. Check for CSS errors in console

---

## Resources

- [WordPress Plugin Development](https://developer.wordpress.org/)
- [WordPress Theme Development](https://developer.wordpress.org/themes/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WP_Query Documentation](https://developer.wordpress.org/reference/classes/wp_query/)
- [Meta Fields Documentation](https://developer.wordpress.org/reference/functions/get_post_meta/)

---

**Happy coding! 🚀**

