# Cabana Real Estate Theme - Quick Setup Guide

## Step-by-Step Installation

### 1. Upload Theme Files
- Copy the `Cabana` folder to `/wp-content/themes/`

### 2. Activate Theme
1. Log in to WordPress Admin
2. Go to **Appearance → Themes**
3. Find "Cabana Real Estate"
4. Click **Activate**

### 3. Set Home Page
1. Go to **Settings → Reading**
2. Set "Your homepage displays" to "A static page"
3. Create and select a Home page
4. Click **Save Changes**

### 4. Create Navigation Menu
1. Go to **Appearance → Menus**
2. Click "Create a new menu"
3. Name it "Main Menu"
4. Add these pages as menu items:
   - Home
   - Properties
   - About
   - Contact
5. Set "Display location" to "Primary Menu"
6. Click **Save Menu**

### 5. Create Required Pages
Create these pages with these exact settings:

**Page: Properties**
- Title: Properties
- Slug: properties
- Template: Page Properties (if page-properties.php is used)
- Content: [Leave default or add intro text]
- Publish

**Page: About**
- Title: About
- Slug: about
- Template: Page About (if page-about.php is used)
- Content: Add your company information
- Publish

**Page: Contact**
- Title: Contact
- Slug: contact
- Template: Page Contact (if page-contact.php is used)
- Content: [Default]
- Publish

### 6. Set Up Logo (Optional)
1. Go to **Appearance → Customize**
2. Click "Site Identity"
3. Upload your logo (Recommended: 40x40px or larger)
4. Click **Publish**

### 7. Add Your First Developer
1. Go to **Properties → Developers**
2. Click "Add New Developer"
3. Enter developer name (e.g., "Emaar", "Damac", "Azizi")
4. Add description (optional)
5. Click **Publish**

### 8. Add Your First Property
1. Go to **Properties → Add New**
2. Fill in the form:
   - **Title**: Property name/location
   - **Description**: Detailed property description
   - **Featured Image**: Main property photo
   - **Property Details** (in meta box):
     - Price (in AED)
     - Location
     - Type (Apartment, Villa, etc.)
     - Bedrooms
     - Area (Sq. Ft.)
   - **Property Gallery**: Additional images
   - **Developer**: Select from dropdown
   - **Featured Property**: Check to show on home page
3. Click **Publish**

## Customization

### Change Company Information
Edit these files to update contact info:

**File: footer.php**
- Update phone numbers (line ~30-32)
- Update email address (line ~33)
- Update address (line ~27)
- Update social links (line ~37-44)

**File: page-contact.php**
- Update business address (line ~65)
- Update phone numbers (line ~70-71)
- Update email addresses (line ~76-77)
- Update business hours (line ~82-84)
- Update Google Map embed (line ~110)

### Change Color Scheme
Edit CSS variables in **style.css** (lines 8-18):

```css
:root {
    --primary-color: #1a73e8;      /* Main brand color */
    --secondary-color: #34a853;     /* Secondary color */
    --accent-color: #fbbc04;        /* Accent/highlight */
    --dark-color: #202124;          /* Dark text */
    --light-color: #ffffff;         /* Background/text */
    --gray-color: #f8f9fa;          /* Light gray sections */
    --text-color: #3c4043;          /* Body text */
    --border-color: #dadce0;        /* Borders */
}
```

### Replace Placeholder Images
Create or find these images and upload to theme:

**Required images** (place in `/images/` folder):
- `hero-bg.jpg` - Home page hero background (1920x600px)
- `about-hero-bg.jpg` - About page hero (1920x400px)
- `properties-hero-bg.jpg` - Properties page hero (1920x400px)
- `contact-hero-bg.jpg` - Contact page hero (1920x400px)
- `about-preview.jpg` - Home page about section (600x400px)
- `placeholder.jpg` - Fallback image (400x300px)

### Update Footer Menu (Optional)
1. Go to **Appearance → Menus**
2. Create a new menu called "Footer Menu"
3. Add pages/links
4. Set "Display location" to "Footer Menu"

## Configuration

### Email Settings
The theme sends automated emails via WordPress. Ensure your hosting has:
- SMTP configured, OR
- PHP mail() function enabled

For reliability, use a plugin like:
- WP Mail SMTP
- SendGrid
- Mailgun

### SEO Settings
Install Yoast SEO or Rank Math for:
- Meta descriptions
- Sitemaps
- Schema markup

### Performance
Install these plugins:
- **WP Super Cache** - Caching
- **Imagify** - Image optimization
- **Autoptimize** - CSS/JS optimization

## Adding Property Features

### Add Bedrooms/Bathrooms/Area
When adding a property, fill in:
- Bedrooms: 3, 4, 5, etc.
- Area: Property size in Sq. Ft.
- Type: Apartment, Villa, Townhouse, etc.

### Featured Properties
Check "Featured Property" in the meta box to show on home page

### Property Filters
Properties are filterable by:
- **Developer**: Assign to a developer
- **Type**: Select property type

## SEO Best Practices

1. **Page Titles**: Use keywords naturally
2. **Meta Descriptions**: Write compelling descriptions
3. **Images**: Use alt text and compress
4. **URLs**: Keep them clean and descriptive
5. **Content**: Write quality descriptions
6. **Mobile**: Site is fully responsive
7. **Speed**: Use caching and CDN

## Performance Tips

1. Enable WordPress caching
2. Compress images before uploading
3. Use CDN for images
4. Install WP Super Cache
5. Disable unused plugins
6. Optimize database monthly

## Common Issues

### Properties Not Showing
- Check page slug is "properties"
- Ensure Properties post type is active
- Flush permalinks: Settings → Permalinks → Save

### Menus Not Working
- Ensure menu is assigned to "Primary Menu"
- Check menu items are published
- Refresh page/cache

### Forms Not Sending
- Check WordPress email configuration
- Install WP Mail SMTP plugin
- Test with a simple contact

### Mobile Menu Issues
- Check jQuery is loaded
- Clear browser cache
- Test in incognito window

## Next Steps

1. **Add Content**: Create properties and pages
2. **Customize Design**: Update colors and images
3. **Set Up Analytics**: Add Google Analytics
4. **Test Forms**: Ensure contact works
5. **Mobile Test**: Test on various devices
6. **SEO Setup**: Install SEO plugin
7. **Performance**: Set up caching

## Support Resources

- WordPress.org Theme Documentation
- Plugin Documentation (Yoast, WP Mail SMTP, etc.)
- WordPress Support Forums

---

**Happy selling! 🏠**

For technical support or customizations, contact WordPress developers in your area.

