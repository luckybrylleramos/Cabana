# Cabana Real Estate - Premium WordPress Theme

A modern, professional WordPress theme designed specifically for real estate companies. Built with performance, SEO, and user experience in mind.

## Features

### 🎨 Design
- Clean, modern, and professional design
- Premium look suitable for luxury real estate
- Fully responsive and mobile-friendly
- Smooth animations and transitions
- Custom color scheme with CSS variables

### 🏠 Real Estate Features
- **Custom Post Type**: Properties
- **Custom Taxonomy**: Developer (to organize properties)
- **Featured Properties**: Highlight your premium listings
- **Property Gallery**: Image slider with navigation
- **Property Filters**: Filter by developer and property type
- **Property Details**: Price, location, bedrooms, area, description
- **Inquiry Forms**: Easy property inquiries
- **Developer Management**: Organize properties by developer

### 📄 Pages
- **Home Page**: Hero section, featured properties, about preview, CTA
- **Properties Archive**: Browse all properties with filters
- **Single Property**: Detailed view with gallery and inquiry form
- **About Page**: Company info, mission/vision, team section
- **Contact Page**: Contact form, business info, Google Map embed

### 🚀 Performance & SEO
- Lightweight and fast-loading
- SEO-friendly HTML5 structure
- Optimized image sizes
- Clean CSS with no bloat
- Mobile-first responsive design
- Accessibility-friendly markup

### 💻 Technical
- No page builders required
- Custom meta boxes for properties
- AJAX contact forms
- Email notifications
- Sticky header navigation
- Mobile menu toggle
- Breadcrumb navigation
- Pagination support

## Installation

1. **Download the Theme**
   - Place the `Cabana` folder in `/wp-content/themes/`

2. **Activate the Theme**
   - Go to WordPress Dashboard → Appearance → Themes
   - Activate "Cabana Real Estate"

3. **Set Up Menu**
   - Go to Appearance → Menus
   - Create a new menu (e.g., "Main Menu")
   - Add pages: Home, Properties, About, Contact
   - Set as Primary Menu

4. **Configure Pages**
   - Create a page titled "Properties" and use template `page-properties.php`
   - Create a page titled "About" and use template `page-about.php`
   - Create a page titled "Contact" and use template `page-contact.php`
   - Set Home page to display as static front page

5. **Set Home Page**
   - Go to Settings → Reading
   - Set "Front page displays" to "A static page"
   - Select your home page

## Usage

### Adding Properties

1. Go to Properties in admin menu
2. Click "Add New Property"
3. Fill in property details:
   - Title
   - Description
   - Featured Image (main property photo)
   - Property Details (price, location, type, bedrooms, area)
   - Property Gallery (additional images)
   - Developer (select from dropdown)
4. Publish

### Adding Developers

1. Go to Properties → Developers
2. Click "Add New Developer"
3. Enter developer name and description
4. Properties will be grouped by developer

### Customizing Content

#### Footer Information
Edit `footer.php` to update:
- Company address
- Phone numbers
- Email addresses
- Social media links
- Business hours

#### Contact Page
Edit `page-contact.php` to update:
- Contact form fields
- Business address
- Phone/email
- Map embed
- Hours of operation

#### Hero Images
Replace placeholder images in theme directory:
- `images/hero-bg.jpg`
- `images/about-hero-bg.jpg`
- `images/properties-hero-bg.jpg`
- `images/contact-hero-bg.jpg`
- `images/about-preview.jpg`

### Theme Customization

#### Colors
Edit CSS variables in `style.css` (line 1-13):
```css
:root {
    --primary-color: #1a73e8;
    --secondary-color: #34a853;
    --accent-color: #fbbc04;
    --dark-color: #202124;
    --light-color: #ffffff;
    --gray-color: #f8f9fa;
    --text-color: #3c4043;
    --border-color: #dadce0;
}
```

#### Logo
- Go to Appearance → Customize → Site Identity
- Upload your company logo (recommended: 40x40px)

#### Custom Logo Text
Edit `header.php` to change the site title display

## Page Templates

### front-page.php
Home page template with hero section, featured properties, about preview, and CTA

### page-properties.php
Properties listing page with filtering by developer and property type

### single.php
Single property page with gallery slider, details, and inquiry form

### page-about.php
About page with company info, mission/vision, why choose us, and team section

### page-contact.php
Contact page with form, business info, and Google Map embed

### index.php
Default template for posts and archives

## Hook & Filter Reference

### Custom Functions

#### Get Property Data
```php
cabana_get_property_price($property_id)
cabana_get_property_location($property_id)
cabana_get_property_type($property_id)
cabana_get_property_bedrooms($property_id)
cabana_get_property_area($property_id)
cabana_get_property_developer($property_id)
cabana_get_property_gallery($property_id)
cabana_get_featured_properties($limit)
```

#### Display Logo
```php
cabana_display_logo()
```

### Available Actions

- `cabana_theme_setup` - After theme setup
- `cabana_enqueue_scripts` - Script/style enqueuing
- `wp_ajax_send_contact_email` - Contact form submission
- `wp_ajax_send_property_inquiry` - Property inquiry submission

## AJAX Endpoints

### Contact Form
- **Action**: `send_contact_email`
- **URL**: `/wp-admin/admin-ajax.php`
- **Method**: POST
- **Parameters**: 
  - `action`: 'send_contact_email'
  - `security`: nonce token
  - `contact_name`
  - `contact_email`
  - `contact_phone`
  - `contact_subject`
  - `contact_message`

### Property Inquiry
- **Action**: `send_property_inquiry`
- **URL**: `/wp-admin/admin-ajax.php`
- **Method**: POST
- **Parameters**:
  - `action`: 'send_property_inquiry'
  - `security`: nonce token
  - `property_id`
  - `property_title`
  - `inquiry_name`
  - `inquiry_email`
  - `inquiry_phone`
  - `inquiry_message`

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## File Structure

```
Cabana/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── front-page.php
├── page-about.php
├── page-properties.php
├── page-contact.php
├── single.php
├── js/
│   ├── main.js
│   └── admin.js
├── template-parts/
│   ├── content-property-card.php
│   ├── content-page.php
│   ├── content-post.php
│   └── content-none.php
├── images/
│   ├── hero-bg.jpg
│   ├── about-hero-bg.jpg
│   ├── properties-hero-bg.jpg
│   ├── contact-hero-bg.jpg
│   ├── about-preview.jpg
│   └── placeholder.jpg
└── languages/
    └── cabana-real-estate.pot
```

## Meta Fields (Properties)

Properties use custom meta fields to store information:

- `_property_price` - Property price in AED
- `_property_location` - Property location/address
- `_property_type` - Type (apartment, villa, townhouse, etc.)
- `_property_bedrooms` - Number of bedrooms
- `_property_area` - Property area in square feet
- `_property_gallery` - Array of gallery image IDs
- `_property_featured` - Boolean for featured property status

## Performance Tips

1. **Optimize Images**
   - Use proper image sizes
   - Compress images before uploading
   - Use WebP format where possible

2. **Caching**
   - Install a caching plugin like WP Super Cache
   - Enable browser caching
   - Use CDN for static assets

3. **Database**
   - Regularly clean up unused posts/revisions
   - Optimize database tables
   - Use a database optimization plugin

4. **Monitoring**
   - Monitor site speed with Google PageSpeed Insights
   - Use Query Monitor plugin for debugging
   - Check server response times

## Troubleshooting

### Properties Not Showing
1. Ensure Properties post type is registered
2. Check permalinks: Settings → Permalinks → Save Changes
3. Verify page template is set correctly

### Images Not Displaying
1. Check file permissions on `/wp-content/uploads/`
2. Ensure image files exist
3. Verify correct image paths in CSS/HTML

### Filters Not Working
1. Ensure Developer taxonomy has terms assigned
2. Check that property meta fields are saved correctly
3. Verify query parameters in page-properties.php

### Forms Not Sending
1. Enable WordPress SMTP or configure mail server
2. Check wp-config.php for proper settings
3. Verify nonce tokens are correct
4. Check browser console for JavaScript errors

## Support & Updates

For support or to report issues, please visit the theme documentation.

## License

GNU General Public License v2.0 or later
See LICENSE file for details

## Credits

Developed for Cabana Real Estate
Theme Version: 1.0.0
Last Updated: 2026

---

**Note**: This is a professional real estate theme designed for WordPress 5.0+. Ensure your hosting meets WordPress requirements for optimal performance.

