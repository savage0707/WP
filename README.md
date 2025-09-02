# Demo WordPress Theme

A modern, responsive WordPress theme designed for demonstration purposes. This theme showcases clean design principles, mobile-first approach, and customizable options.

## Features

- **Responsive Design**: Mobile-first approach with clean, modern styling
- **Customizer Integration**: Easy customization through WordPress Customizer
- **SEO Optimized**: Clean code structure and semantic HTML
- **Accessibility Ready**: Follows WordPress accessibility guidelines
- **Translation Ready**: Fully internationalized with text domain
- **Widget Areas**: Multiple widget areas for flexibility
- **Custom Post Types Support**: Ready for custom post types
- **Modern CSS**: Uses CSS Grid and Flexbox for layouts
- **Performance Optimized**: Minimal dependencies and optimized code

## Installation

### Method 1: Upload via WordPress Admin

1. Download the theme files
2. Go to **Appearance > Themes** in your WordPress admin
3. Click **Add New** and then **Upload Theme**
4. Choose the theme zip file and click **Install Now**
5. Activate the theme

### Method 2: Manual Installation

1. Download and extract the theme files
2. Upload the theme folder to `/wp-content/themes/` directory
3. Go to **Appearance > Themes** in your WordPress admin
4. Find "Demo WordPress Theme" and click **Activate**

### Method 3: Using Git

```bash
# Clone the repository
git clone https://github.com/yourusername/demo-wordpress-theme.git

# Copy to WordPress themes directory
cp -r demo-wordpress-theme /path/to/wordpress/wp-content/themes/

# Activate through WordPress admin
```

## Theme Structure

```
demo-wordpress-theme/
├── style.css              # Main stylesheet with theme information
├── index.php              # Main template file
├── functions.php          # Theme functions and features
├── header.php             # Header template
├── footer.php             # Footer template
├── sidebar.php            # Sidebar template
├── single.php             # Single post template
├── page.php               # Page template
├── search.php             # Search results template
├── 404.php                # 404 error template
├── comments.php           # Comments template
├── inc/                   # Include files
│   ├── template-tags.php  # Custom template tags
│   ├── template-functions.php # Template functions
│   └── customizer.php     # Customizer options
├── js/                    # JavaScript files
│   ├── navigation.js      # Navigation functionality
│   └── customizer.js      # Customizer preview
└── README.md              # This file
```

## Customization

### WordPress Customizer

The theme includes several customization options available through the WordPress Customizer:

1. Go to **Appearance > Customize**
2. Navigate to **Demo Theme Options**
3. Customize:
   - **Color Scheme**: Primary and secondary colors
   - **Layout Options**: Container width, sidebar visibility
   - **Footer Options**: Footer text customization

### Menu Setup

1. Go to **Appearance > Menus**
2. Create a new menu or edit existing
3. Assign to "Primary" location for main navigation
4. Assign to "Footer Menu" location for footer navigation

### Widget Areas

The theme includes several widget areas:

- **Sidebar**: Main sidebar widget area
- **Footer Widget 1, 2, 3**: Footer widget areas

To add widgets:
1. Go to **Appearance > Widgets**
2. Drag widgets to desired widget areas
3. Configure widget settings

## Development

### Prerequisites

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Modern web browser

### Local Development

1. Set up a local WordPress installation
2. Clone this repository into your themes directory
3. Activate the theme
4. Start customizing!

### Building for Production

The theme is ready to use as-is. For production deployment:

1. Ensure all files are properly uploaded
2. Test all functionality
3. Optimize images and assets
4. Consider minifying CSS/JS for better performance

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This theme is licensed under the GPL v2 or later.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

## Support

For support, please open an issue on GitHub or contact the theme developer.

## Changelog

### Version 1.0.0
- Initial release
- Responsive design
- Customizer integration
- Widget areas
- SEO optimization
- Accessibility features

## Credits

- WordPress.org for the amazing platform
- Theme development community for inspiration and best practices
- Contributors and testers

---

**Note**: This is a demo theme created for educational and demonstration purposes. Feel free to use it as a starting point for your own WordPress themes.
