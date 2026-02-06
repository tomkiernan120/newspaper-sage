# Newspaper Sage Theme

A modern, Art Deco-inspired newspaper theme built on the Sage roots framework. This theme features a two-tone color scheme (Deep Navy & Art Deco Gold), fully customizable Gutenberg blocks, and multiple archive page layouts.

## Features

- 🎨 **Art Deco Design**: Modern newspaper aesthetic with Art Deco-inspired typography and styling
- 🎨 **Two-Tone Color Scheme**: Deep Navy (#1a1a2e) and Art Deco Gold (#d4af37)
- 📝 **Gutenberg Ready**: Fully compatible with the WordPress block editor
- 🎨 **Customizable**: All colors, fonts, and typography can be edited via WordPress admin
- 📰 **Multiple Templates**: 
  - Static front page with featured posts
  - Category archives with hero sections
  - Standard archives (tags, authors, dates)
  - Single post layout with related posts
- 📱 **Responsive Design**: Mobile-first approach with Tailwind CSS v4
- ⚡ **Modern Build System**: Vite for fast development and optimized production builds

## Typography

- **Heading Font**: Playfair Display (serif)
- **Body Font**: Lato (sans-serif)
- **Accent Font**: Cinzel (serif, for decorative elements)

## Color Palette

- **Deep Navy** (#1a1a2e) - Primary color
- **Art Deco Gold** (#d4af37) - Secondary/accent color
- **Charcoal** (#2c2c2c) - Text color
- **Cream** (#f5f5dc) - Background accents
- **Light Gold** (#e8d5a8) - Subtle highlights
- **White** (#ffffff) - Main background

## Requirements

- PHP >= 8.2
- WordPress >= 6.6
- Node.js >= 20.0
- Composer

## Installation

### 1. Install Theme Dependencies

```bash
cd web/app/themes/newspaper-sage
composer install
npm install
```

### 2. Build Theme Assets

For development:
```bash
npm run dev
```

For production:
```bash
npm run build
```

### 3. Activate the Theme

1. Go to **Appearance** > **Themes** in WordPress admin
2. Activate **Newspaper Sage**

## Generating Demo Content

This theme includes a powerful WP-CLI command to generate demo content including:

- 5 Categories (Politics, Business, Technology, Sports, Culture)
- 10 Authors with biographies
- 20+ posts per category (100+ total posts)
- 5 Static pages (Home, About, Contact, Terms, Privacy Policy)

### Usage

Generate content with default settings (20 posts per category):
```bash
wp newspaper generate
```

Generate content with custom post count:
```bash
wp newspaper generate --posts=25
```

### After Generating Content

1. **Set Static Front Page**:
   - Go to **Settings** > **Reading**
   - Select "A static page" for homepage
   - Choose "Home" as the front page

2. **Create Navigation Menus**:
   - Go to **Appearance** > **Menus**
   - Create menus for:
     - Primary Navigation (main header menu)
     - Social Navigation (social links in top bar)
     - Footer Navigation (footer links)

3. **Add Widgets** (optional):
   - Go to **Appearance** > **Widgets**
   - Add widgets to Footer 1, Footer 2, and Footer 3 areas

## Theme Structure

```
newspaper-sage/
├── app/
│   ├── Commands/           # WP-CLI commands
│   │   └── GenerateContent.php
│   ├── Providers/          # Service providers
│   ├── View/              # View composers
│   ├── filters.php        # WordPress filters
│   └── setup.php          # Theme setup & configuration
├── resources/
│   ├── css/
│   │   └── app.css        # Main stylesheet with Art Deco styles
│   ├── js/
│   │   └── app.js         # Main JavaScript
│   ├── views/
│   │   ├── layouts/       # Layout templates
│   │   ├── sections/      # Header, footer, sidebar
│   │   ├── partials/      # Reusable components
│   │   ├── front-page.blade.php    # Homepage template
│   │   ├── archive.blade.php       # General archive template
│   │   ├── category.blade.php      # Category archive template
│   │   ├── single.blade.php        # Single post template
│   │   └── page.blade.php          # Page template
├── public/                # Compiled assets (generated)
├── theme.json            # WordPress theme.json configuration
├── style.css             # Theme metadata
├── composer.json         # PHP dependencies
├── package.json          # JavaScript dependencies
└── vite.config.js        # Vite configuration
```

## Customization

### Colors

All colors can be customized via:
1. **WordPress Site Editor**: Appearance > Editor > Styles
2. **theme.json**: Edit the color palette in `theme.json`

### Typography

Fonts can be customized via:
1. **WordPress Site Editor**: Appearance > Editor > Styles > Typography
2. **theme.json**: Edit the fontFamilies in `theme.json`

### Templates

Templates use Blade syntax and can be found in `resources/views/`:
- Edit `front-page.blade.php` for the homepage
- Edit `archive.blade.php` for general archives
- Edit `category.blade.php` for category-specific layouts
- Edit `single.blade.php` for single post layout

### Styling

Custom styles are in `resources/css/app.css`:
- Art Deco decorative elements
- Navigation styling
- Typography enhancements
- Post card hover effects
- And more...

## Navigation Menus

The theme supports three navigation menus:

1. **Primary Navigation**: Main menu in the header
2. **Social Navigation**: Social media links in the top bar
3. **Footer Navigation**: Links in the footer

Create and assign menus at **Appearance** > **Menus**.

## Widget Areas

The theme includes four widget-ready areas:

1. **Primary Sidebar**: Main sidebar for posts/pages
2. **Footer 1**: First footer column
3. **Footer 2**: Second footer column
4. **Footer 3**: Third footer column

## Development

### File Watching

For automatic recompilation during development:
```bash
npm run dev
```

This will watch for changes in:
- `resources/css/`
- `resources/js/`
- `resources/views/`

### Code Style

This theme uses Laravel Pint for PHP code styling:
```bash
vendor/bin/pint
```

### Translation

Generate translation files:
```bash
npm run translate
```

## Support

For issues, questions, or contributions, please visit:
- [Sage Documentation](https://roots.io/sage/docs/)
- [Discourse Forum](https://discourse.roots.io/)

## License

This theme is open-sourced software licensed under the [MIT license](LICENSE.md).

## Credits

- Built with [Sage](https://roots.io/sage/) by Roots
- Styled with [Tailwind CSS](https://tailwindcss.com/)
- Powered by [WordPress](https://wordpress.org/)
