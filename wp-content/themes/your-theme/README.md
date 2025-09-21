# Golmee Store WordPress Theme

A modern WordPress theme that integrates with your React-based thermal bottle store.

## Setup Instructions

1. **Build your React app** first:
   ```bash
   npm run build
   ```

2. **Copy build files** to the theme:
   ```bash
   cp dist/assets/* wp-content/themes/your-theme/assets/
   ```

3. **Activate the theme** in WordPress admin

4. **Configure the theme**:
   - Go to Appearance > Customize
   - Set up your logo and menus
   - Configure widgets

## Theme Features

- **React Integration**: Homepage uses React app, other pages use WordPress
- **REST API Ready**: Includes CORS headers and custom fields
- **Product Post Type**: Custom post type for products
- **Responsive Design**: Built with Tailwind CSS classes
- **SEO Friendly**: Proper semantic HTML and meta tags

## File Structure

- `index.php` - Main template (React app for homepage, WordPress for others)
- `header.php` - Site header (hidden on homepage)
- `footer.php` - Site footer (hidden on homepage) 
- `single.php` - Single post template
- `page.php` - Page template
- `functions.php` - Theme functions and WordPress hooks
- `style.css` - Theme stylesheet with WordPress requirements

## Customization

- Update `functions.php` to modify React asset paths
- Customize templates for different post types
- Add custom fields via the REST API functions
- Modify CSS classes to match your design system

## WordPress Integration Points

- Custom orders API plugin already included
- WordPress REST API enabled with CORS
- Custom fields available in REST responses
- Navigation menus registered for header/footer